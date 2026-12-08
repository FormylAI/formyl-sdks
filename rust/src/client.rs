//! Making a client: from `FORMYL_API_KEY` and `FORMYL_API_URL` ([`Client::from_env`]), or from values given in code
//! ([`Client::builder`]). The only hand-written part of the crate besides `lib.rs`; every operation is the generated
//! client's.

use std::fmt;
use std::ops::Deref;

use crate::apis::configuration::Configuration;

/// The SDK's version (Cargo.toml's, which VERSION holds too). Every request carries it as
/// `User-Agent: formyl-rust/<VERSION>`.
pub const VERSION: &str = env!("CARGO_PKG_VERSION");

/// formyl's API, used when neither [`ClientBuilder::base_url`] nor `FORMYL_API_URL` gives another.
pub const DEFAULT_BASE_URL: &str = "https://api.formyl.ai";

const API_KEY_VAR: &str = "FORMYL_API_KEY";
const API_URL_VAR: &str = "FORMYL_API_URL";

/// A client of formyl's public API. Pass `&client` to any operation of [`crate::apis::default_api`]: it dereferences
/// to the generated client's [`Configuration`], which holds the base URL, the user agent, the HTTP client and the key.
///
/// Every request carries the key as `Authorization: Bearer <key>`, to the API's address only (a redirect elsewhere
/// drops it), and the key appears in none of the client's printed forms (`{}`, `{:?}`).
#[derive(Clone)]
pub struct Client {
    configuration: Configuration,
}

impl Client {
    /// A client from the environment: the key is `FORMYL_API_KEY`'s (required: without one this fails, naming it),
    /// the API `FORMYL_API_URL`'s, or [`DEFAULT_BASE_URL`] when it isn't set. The same as `Client::builder().build()`.
    pub fn from_env() -> Result<Client> {
        Client::builder().build()
    }

    /// A builder, for a key, a base URL or an HTTP client given in code; what it isn't given comes from the
    /// environment, as [`Client::from_env`] reads it.
    pub fn builder() -> ClientBuilder {
        ClientBuilder::default()
    }

    /// The API's base URL the client calls, with no trailing slash.
    pub fn base_url(&self) -> &str {
        &self.configuration.base_path
    }

    /// The generated client's configuration, which every operation takes (as `&client` does, dereferenced).
    pub fn configuration(&self) -> &Configuration {
        &self.configuration
    }
}

impl Deref for Client {
    type Target = Configuration;

    fn deref(&self) -> &Configuration {
        &self.configuration
    }
}

impl AsRef<Configuration> for Client {
    fn as_ref(&self) -> &Configuration {
        &self.configuration
    }
}

impl fmt::Debug for Client {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        f.debug_struct("Client")
            .field("base_url", &self.base_url())
            .field("user_agent", &self.configuration.user_agent)
            .field("api_key", &"[redacted]")
            .finish()
    }
}

impl fmt::Display for Client {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        write!(f, "formyl::Client {{ base_url: {}, api_key: [redacted] }}", self.base_url())
    }
}

/// Makes a [`Client`] from values given in code; each one left out is read as [`Client::from_env`] reads it.
#[derive(Clone, Default)]
pub struct ClientBuilder {
    api_key: Option<String>,
    base_url: Option<String>,
    http_client: Option<reqwest::Client>,
}

impl ClientBuilder {
    /// The API key, in place of `FORMYL_API_KEY`.
    pub fn api_key(mut self, key: impl Into<String>) -> Self {
        self.api_key = Some(key.into());
        self
    }

    /// The API's base URL, in place of `FORMYL_API_URL` ([`DEFAULT_BASE_URL`] when neither is given).
    pub fn base_url(mut self, url: impl Into<String>) -> Self {
        self.base_url = Some(url.into());
        self
    }

    /// The HTTP client requests go through (its timeouts, proxy, TLS settings or default headers). The key and the
    /// user agent are added to each request, not to the client, so it is used as given.
    pub fn http_client(mut self, client: reqwest::Client) -> Self {
        self.http_client = Some(client);
        self
    }

    /// The client, or what is wrong with the key or the base URL.
    pub fn build(self) -> Result<Client> {
        self.build_with(|name| std::env::var(name).ok())
    }

    fn build_with(self, env: impl Fn(&str) -> Option<String>) -> Result<Client> {
        let (key, key_from) = match self.api_key {
            Some(key) => (key, Source::Builder),
            None => (env(API_KEY_VAR).unwrap_or_default(), Source::Env),
        };
        let key = key.trim();
        if key.is_empty() {
            return Err(match key_from {
                Source::Builder => Error::EmptyApiKey,
                Source::Env => Error::MissingApiKey,
            });
        }
        // A key is sent as a header: one with a line break or another control character can't be.
        if !key.bytes().all(|b| b.is_ascii_graphic() || b == b' ') {
            return Err(Error::InvalidApiKey { from: key_from.api_key() });
        }

        let (raw, url_from) = match self.base_url {
            Some(url) => (url, Source::Builder),
            None => (env(API_URL_VAR).unwrap_or_default(), Source::Env),
        };
        let raw = raw.trim();
        let base_url = if raw.is_empty() && url_from == Source::Env {
            DEFAULT_BASE_URL.to_owned()
        } else {
            parse_base_url(raw).ok_or(Error::InvalidBaseUrl { from: url_from.base_url() })?
        };

        let client = match self.http_client {
            Some(client) => client,
            None => reqwest::Client::builder().build().map_err(Error::HttpClient)?,
        };
        Ok(Client {
            configuration: Configuration {
                base_path: base_url,
                user_agent: Some(format!("formyl-rust/{VERSION}")),
                client,
                basic_auth: None,
                oauth_access_token: None,
                bearer_access_token: Some(key.to_owned()),
                api_key: None,
            },
        })
    }
}

impl fmt::Debug for ClientBuilder {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        f.debug_struct("ClientBuilder")
            .field("api_key", &self.api_key.as_ref().map(|_| "[redacted]"))
            .field("base_url", &self.base_url)
            .field("http_client", &self.http_client)
            .finish()
    }
}

/// Where a value came from, for an error to name.
#[derive(Clone, Copy, PartialEq, Eq)]
enum Source {
    Builder,
    Env,
}

impl Source {
    fn api_key(self) -> &'static str {
        match self {
            Source::Builder => "api_key",
            Source::Env => API_KEY_VAR,
        }
    }

    fn base_url(self) -> &'static str {
        match self {
            Source::Builder => "base_url",
            Source::Env => API_URL_VAR,
        }
    }
}

/// An http or https URL with a host, and no credentials, query or fragment: as the base URL, without a trailing slash.
fn parse_base_url(raw: &str) -> Option<String> {
    let url = url::Url::parse(raw).ok()?;
    let usable = matches!(url.scheme(), "http" | "https")
        && url.host_str().is_some_and(|host| !host.is_empty())
        && url.username().is_empty()
        && url.password().is_none()
        && url.query().is_none()
        && url.fragment().is_none();
    usable.then(|| url.as_str().trim_end_matches('/').to_owned())
}

/// Why a client couldn't be made. An operation's own errors are the generated client's ([`crate::apis::Error`]).
/// Its `Debug` form is its message, which names the variable or the builder's method to fix, so a
/// `fn main() -> Result<…>` that ends on it prints that.
#[non_exhaustive]
pub enum Error {
    /// `FORMYL_API_KEY` isn't set (or is blank), and no key was given to the builder.
    MissingApiKey,
    /// The key given to [`ClientBuilder::api_key`] is blank.
    EmptyApiKey,
    /// The key holds a character an HTTP header can't carry, such as a line break. `from` names where it came from.
    InvalidApiKey { from: &'static str },
    /// The base URL isn't an http or https URL with a host (or it holds credentials, a query or a fragment). `from`
    /// names where it came from; the URL itself isn't repeated, as it may hold a secret.
    InvalidBaseUrl { from: &'static str },
    /// The default HTTP client couldn't be made (its TLS backend failed to start).
    HttpClient(reqwest::Error),
}

impl fmt::Display for Error {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        match self {
            Error::MissingApiKey => write!(
                f,
                "formyl: {API_KEY_VAR} is not set; set it to a formyl API key, or give one with \
                 Client::builder().api_key(…)"
            ),
            Error::EmptyApiKey => write!(
                f,
                "formyl: the key given to api_key is empty; give a key, or leave api_key out to read {API_KEY_VAR}"
            ),
            Error::InvalidApiKey { from } => {
                write!(f, "formyl: {from} holds a character an HTTP header can't carry, such as a line break")
            }
            Error::InvalidBaseUrl { from } => {
                write!(f, "formyl: {from} is not an http or https URL with a host (such as {DEFAULT_BASE_URL})")
            }
            Error::HttpClient(e) => write!(f, "formyl: couldn't make the HTTP client: {e}"),
        }
    }
}

impl fmt::Debug for Error {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        fmt::Display::fmt(self, f)
    }
}

impl std::error::Error for Error {
    fn source(&self) -> Option<&(dyn std::error::Error + 'static)> {
        match self {
            Error::HttpClient(e) => Some(e),
            _ => None,
        }
    }
}

/// A result whose error is [`Error`].
pub type Result<T> = std::result::Result<T, Error>;
