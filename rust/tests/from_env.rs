//! Client::from_env(), reading FORMYL_API_KEY and FORMYL_API_URL from the process's environment. One test only: the
//! environment is the process's, so its steps run in order, in this binary alone (cargo runs each file of tests/ as its
//! own process), with no request in flight while a variable changes.
mod common;

use common::{FakeApi, TEST_KEY, version};
use formyl::{Client, apis::default_api};

fn set(name: &str, value: Option<&str>) {
    // SAFETY: this binary's one test is the only thread that reads or writes the environment (tokio::test runs on the
    // current thread, and no request is in flight while a variable changes).
    unsafe {
        match value {
            Some(v) => std::env::set_var(name, v),
            None => std::env::remove_var(name),
        }
    }
}

#[tokio::test]
async fn from_env_reads_formyl_api_key_and_formyl_api_url() {
    // Without a key it fails, naming the variable.
    set("FORMYL_API_KEY", None);
    set("FORMYL_API_URL", None);
    let err = Client::from_env().unwrap_err();
    let message = err.to_string();
    assert!(message.contains("FORMYL_API_KEY"), "the error should name FORMYL_API_KEY: {message}");
    // What `fn main() -> Result<…>` prints, as `Error: {err:?}`, names it too.
    let debug = format!("{err:?}");
    assert!(debug.contains("FORMYL_API_KEY"), "the error's Debug should name FORMYL_API_KEY: {debug}");
    set("FORMYL_API_KEY", Some("   "));
    let message = Client::from_env().unwrap_err().to_string();
    assert!(message.contains("FORMYL_API_KEY"), "a blank FORMYL_API_KEY: {message}");

    // With a key and no FORMYL_API_URL (or a blank one), the API is formyl's.
    set("FORMYL_API_KEY", Some(TEST_KEY));
    assert_eq!(Client::from_env().unwrap().base_url(), "https://api.formyl.ai");
    set("FORMYL_API_URL", Some(""));
    assert_eq!(Client::from_env().unwrap().base_url(), "https://api.formyl.ai");

    // A FORMYL_API_URL that is no http URL fails, naming it.
    for bad in ["api.formyl.ai", "ftp://api.formyl.ai", "https://", "http://exa mple.com"] {
        set("FORMYL_API_URL", Some(bad));
        let message = Client::from_env().expect_err(bad).to_string();
        assert!(message.contains("FORMYL_API_URL"), "FORMYL_API_URL={bad:?}: {message}");
    }

    // A call goes to FORMYL_API_URL, with the key and the SDK's user agent.
    let api = FakeApi::start().await;
    set("FORMYL_API_URL", Some(&format!("{}/", api.url)));
    let client = Client::from_env().unwrap();
    default_api::get_me(&client).await.unwrap();
    let r = api.last();
    assert_eq!(r.path, "/v1/me", "FORMYL_API_URL's trailing slash should be dropped");
    assert!(r.header("authorization") == Some(&format!("Bearer {TEST_KEY}")), "Authorization isn't the key's");
    assert_eq!(r.header("user-agent"), Some(format!("formyl-rust/{}", version()).as_str()));

    // The builder's values win over the environment's; what it leaves out comes from the environment.
    set("FORMYL_API_KEY", Some("test-not-a-key-from-the-environment"));
    set("FORMYL_API_URL", Some("http://127.0.0.1:1"));
    let client = Client::builder().api_key(TEST_KEY).base_url(&api.url).build().unwrap();
    default_api::get_me(&client).await.unwrap();
    assert!(api.last().header("authorization") == Some(&format!("Bearer {TEST_KEY}")), "api_key didn't win");
    set("FORMYL_API_URL", Some(&api.url));
    let client = Client::builder().build().unwrap();
    default_api::get_me(&client).await.unwrap();
    let from_env = "Bearer test-not-a-key-from-the-environment";
    assert!(api.last().header("authorization") == Some(from_env), "the builder didn't read FORMYL_API_KEY");

    set("FORMYL_API_KEY", None);
    set("FORMYL_API_URL", None);
}
