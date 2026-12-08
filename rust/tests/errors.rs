//! An error answer's typed entity is the variant of its HTTP status, read from its body (templates/reqwest/api.mustache),
//! and an operation's Params struct defaults the fields a call doesn't name when every required one is a string.
mod common;

use common::{Answer, FakeApi, TEST_KEY};
use formyl::Client;
use formyl::apis::default_api::{
    self, AddCasesParams, CreateRunError, CreateRunParams, GetDatasetError, GetDatasetParams, GetMeError, GetRunParams,
    SearchTracesParams,
};
use formyl::apis::{Error, ResponseContent};
use formyl::models::{self, run_limit};

async fn client_of(answer: Answer) -> (FakeApi, Client) {
    let api = FakeApi::answering(answer).await;
    let client = Client::builder().api_key(TEST_KEY).base_url(&api.url).build().unwrap();
    (api, client)
}

/// The answer's status and typed entity, from an operation that failed with an answer.
fn answered<T: std::fmt::Debug, E: std::fmt::Debug>(result: Result<T, Error<E>>) -> (u16, Option<E>) {
    match result {
        Err(Error::ResponseError(ResponseContent { status, entity, .. })) => (status.as_u16(), entity),
        other => panic!("expected an error answer, got {other:?}"),
    }
}

#[tokio::test]
async fn a_404_reads_as_status404() {
    let (_api, client) = client_of(Answer::Status(404, r#"{"error":"not_found"}"#)).await;
    let params = GetDatasetParams { dataset_id: "00000000-0000-4000-8000-000000000000".into() };
    let (status, entity) = answered(default_api::get_dataset(&client, params).await);
    assert_eq!(status, 404);
    match entity {
        Some(GetDatasetError::Status404(models::Error { error })) => assert_eq!(error, "not_found"),
        other => panic!("a 404 should read as Status404, got {other:?}"),
    }
}

#[tokio::test]
async fn a_401_reads_as_status401() {
    let (_api, client) = client_of(Answer::Status(401, r#"{"error":"unauthorized"}"#)).await;
    let (status, entity) = answered(default_api::get_me(&client).await);
    assert_eq!(status, 401);
    match entity {
        Some(GetMeError::Status401(models::Error { error })) => assert_eq!(error, "unauthorized"),
        other => panic!("a 401 should read as Status401, got {other:?}"),
    }
}

/// createRun's 413 is a RunLimit, which an untagged reading never reached (an Error fits its body first).
#[tokio::test]
async fn a_413_reads_as_status413_with_its_run_limit() {
    let (_api, client) = client_of(Answer::Status(413, r#"{"error":"metadata_too_large","limit":65536}"#)).await;
    let params = CreateRunParams {
        create_run_request: models::CreateRunRequest {
            dataset: "00000000-0000-4000-8000-000000000000".into(),
            version: 1,
            name: "r".into(),
            source: models::NewRunSource::Sdk,
            ..Default::default()
        },
    };
    let (status, entity) = answered(default_api::create_run(&client, params).await);
    assert_eq!(status, 413);
    match entity {
        Some(CreateRunError::Status413(limit)) => {
            assert_eq!((limit.error, limit.limit), (run_limit::Error::MetadataTooLarge, 65536))
        }
        other => panic!("a 413 should read as Status413(RunLimit), got {other:?}"),
    }
}

#[tokio::test]
async fn a_status_the_spec_does_not_list_or_a_body_that_does_not_fit_reads_as_unknown_value() {
    let (_api, client) = client_of(Answer::Status(500, r#"{"error":"internal"}"#)).await;
    let (status, entity) = answered(default_api::get_me(&client).await);
    assert_eq!(status, 500);
    assert!(matches!(entity, Some(GetMeError::UnknownValue(_))), "{entity:?}");

    let (_api, client) = client_of(Answer::Status(404, r#"{"unexpected":true}"#)).await;
    let params = GetDatasetParams { dataset_id: "00000000-0000-4000-8000-000000000000".into() };
    let (status, entity) = answered(default_api::get_dataset(&client, params).await);
    assert_eq!(status, 404);
    assert!(matches!(entity, Some(GetDatasetError::UnknownValue(_))), "{entity:?}");
}

/// searchTraces has 13 optional parameters: a call names the ones it sets, and the rest default to None.
#[tokio::test]
async fn params_default_the_fields_a_call_leaves_out() {
    let (api, client) = client_of(Answer::Status(400, r#"{"error":"project_required"}"#)).await;
    let params = SearchTracesParams { project: Some("support".into()), limit: Some(5), ..Default::default() };
    let (status, _) = answered(default_api::search_traces(&client, params).await);
    assert_eq!(status, 400);
    let r = api.last();
    assert_eq!(r.path, "/v1/traces?project=support&limit=5", "only the parameters set are sent");
}

/// Whether a type implements Default, asked of a concrete type (autoref specialization: the `&&` impl, which needs
/// Default, is tried before the `&` one).
struct Probe<T>(std::marker::PhantomData<T>);
trait ViaDefault {
    fn has_default(self) -> bool;
}
impl<T: Default> ViaDefault for &&Probe<T> {
    fn has_default(self) -> bool {
        true
    }
}
trait ViaNone {
    fn has_default(self) -> bool;
}
impl<T> ViaNone for &Probe<T> {
    fn has_default(self) -> bool {
        false
    }
}
macro_rules! has_default {
    ($t:ty) => {
        (&&Probe::<$t>(std::marker::PhantomData)).has_default()
    };
}

/// A Params struct derives Default only when every required field is a string (left out, it is empty, and the API
/// refuses it); one with a required enum, bool, number, list or body doesn't, so a field left out doesn't compile.
#[test]
fn params_default_only_when_every_required_field_is_a_string() {
    assert!(has_default!(SearchTracesParams), "searchTraces: no required field");
    assert!(has_default!(GetRunParams), "getRun: a required run ID, a string");
    assert!(has_default!(GetDatasetParams), "getDataset: a required dataset ID, a string");
    assert!(!has_default!(CreateRunParams), "createRun: a required body");
    assert!(!has_default!(AddCasesParams), "addCases: a required version, an integer, and a body");
}
