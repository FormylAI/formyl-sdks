//! The client made with Client::builder(), against a fake API. Every test gives the key and the base URL in code, so
//! the shell's FORMYL_ variables don't matter here (tests/from_env.rs covers reading them).
mod common;

use common::{Answer, FakeApi, TEST_KEY, version};
use formyl::Client;
use formyl::apis::{configuration::Configuration, default_api};
use formyl::models::Role;

#[tokio::test]
async fn a_call_sends_the_bearer_and_the_user_agent_to_the_base_url() {
    let api = FakeApi::start().await;
    let client = Client::builder().api_key(TEST_KEY).base_url(format!("{}/", api.url)).build().unwrap();
    let me = default_api::get_me(&client).await.unwrap();
    assert_eq!(me.role, Role::Member);
    assert_eq!(me.workspace.name, "fixture");
    let r = api.last();
    assert_eq!((r.method.as_str(), r.path.as_str()), ("GET", "/v1/me"), "the base URL's trailing slash is dropped");
    assert!(r.header("authorization") == Some(&format!("Bearer {TEST_KEY}")), "Authorization isn't `Bearer <key>`");
    assert_eq!(r.header("user-agent"), Some(format!("formyl-rust/{}", version()).as_str()));
    assert_eq!(client.base_url(), api.url);
}

#[tokio::test]
async fn the_http_client_given_sends_the_requests() {
    let api = FakeApi::start().await;
    let mut headers = reqwest::header::HeaderMap::new();
    headers.insert("x-sent-by", reqwest::header::HeaderValue::from_static("the-callers-client"));
    let http = reqwest::Client::builder().default_headers(headers).build().unwrap();
    let client = Client::builder().api_key(TEST_KEY).base_url(&api.url).http_client(http).build().unwrap();
    default_api::get_me(&client).await.unwrap();
    let r = api.last();
    assert_eq!(r.header("x-sent-by"), Some("the-callers-client"), "http_client's client didn't send the request");
    assert!(r.header("authorization") == Some(&format!("Bearer {TEST_KEY}")), "Authorization isn't `Bearer <key>`");
    assert_eq!(r.header("user-agent"), Some(format!("formyl-rust/{}", version()).as_str()));
}

#[test]
fn a_blank_api_key_fails_naming_it() {
    for blank in ["", "  "] {
        let err = Client::builder().api_key(blank).base_url("https://api.formyl.ai").build().unwrap_err();
        let message = err.to_string();
        assert!(message.contains("api_key") && message.contains("FORMYL_API_KEY"), "{message}");
    }
}

#[test]
fn a_key_an_http_header_cannot_carry_fails_without_showing_it() {
    let err = Client::builder().api_key("test-not-a-key\nsecond-line").base_url("https://api.formyl.ai").build();
    let message = err.unwrap_err().to_string();
    assert!(message.contains("api_key") && !message.contains("second-line"), "{message}");
}

#[test]
fn a_base_url_that_is_no_http_url_fails_naming_it() {
    for bad in ["api.formyl.ai", "ftp://api.formyl.ai", "https://", "http://exa mple.com", "https://api.formyl.ai?x=1"]
    {
        let err = Client::builder().api_key(TEST_KEY).base_url(bad).build();
        let message = err.expect_err(bad).to_string();
        assert!(message.contains("base_url"), "base_url({bad:?}): {message}");
    }
    // The URL isn't repeated: one with a password or a token in it would land in a log. (Put together here, so no
    // literal in the file looks like an email address.)
    let with_credentials = format!("https://someone:hunter2-secret{}api.formyl.ai", '@');
    let message = Client::builder().api_key(TEST_KEY).base_url(with_credentials).build();
    let message = message.unwrap_err().to_string();
    assert!(message.contains("base_url") && !message.contains("hunter2"), "{message}");
}

#[tokio::test]
async fn the_key_is_sent_to_the_apis_origin_only() {
    let other = FakeApi::start().await;
    let api = FakeApi::answering(Answer::Redirect(format!("{}/v1/me", other.url))).await;
    let client = Client::builder().api_key(TEST_KEY).base_url(&api.url).build().unwrap();
    default_api::get_me(&client).await.unwrap();
    assert!(api.last().header("authorization").is_some(), "the API's own origin got no key");
    assert_eq!(other.last().header("authorization"), None, "a redirect to another origin carried the key");
}

#[test]
fn the_key_never_appears_in_the_clients_printed_forms() {
    let client = Client::builder().api_key(TEST_KEY).base_url("https://api.formyl.ai").build().unwrap();
    let builder = Client::builder().api_key(TEST_KEY);
    let forms = [
        ("{client}", format!("{client}")),
        ("{client:?}", format!("{client:?}")),
        ("{client:#?}", format!("{client:#?}")),
        ("{configuration:?}", format!("{:?}", client.configuration())),
        ("{configuration:#?}", format!("{:#?}", client.configuration())),
        ("{deref:?}", format!("{:?}", *client)),
        ("{builder:?}", format!("{builder:?}")),
        ("{builder:#?}", format!("{builder:#?}")),
    ];
    for (name, out) in &forms {
        assert!(!out.contains(TEST_KEY) && !out.contains(&TEST_KEY[5..]), "{name} holds the key: {out}");
    }
    let shown = format!("{client}");
    assert!(shown.contains("https://api.formyl.ai") && shown.contains("redacted"), "{shown}");
    let debug = format!("{client:?}");
    assert!(debug.contains("https://api.formyl.ai") && debug.contains("redacted"), "{debug}");
}

#[test]
fn the_default_base_url_is_formyls_api() {
    assert_eq!(formyl::DEFAULT_BASE_URL, "https://api.formyl.ai");
}

/// generator.yaml's user agent and package version are the SDK's VERSION too, and Cargo.toml's version.
#[test]
fn the_generated_client_carries_the_sdks_version() {
    assert_eq!(formyl::VERSION, version(), "Cargo.toml's version isn't VERSION's");
    let generated = Configuration::default().user_agent;
    assert_eq!(generated, Some(format!("formyl-rust/{}", version())), "generator.yaml's httpUserAgent");
}
