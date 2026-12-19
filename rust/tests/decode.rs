//! The generated models read the API's answers as they are and as they will be: nulls in both of the 3.0 input's
//! nullable forms, integers past 32 bits, and fields and enum values added by later minor versions of the API.
use formyl::models::{
    CaseSideTrialsInnerScoresInner, GetComparison422Response, Me, ModelPrice, ModelTotals, PromptVersion, Rates, Run,
    RunSource, RunStatus, Score, ScoreValue,
};

const SCORE: &str = r#"{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",
    "caseKey":"c1","trial":1,"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length","judgeTrial":0,
    "value":VALUE,"reason":null,"error":null,"source":"upload","tokens":null,"costMicros":null,
    "createdAt":"2026-01-01T00:00:00Z"}"#;

const TRIAL_SCORE: &str = r#"{"judgeTrial":0,"value":VALUE,"reason":null,"error":null}"#;

/// ScoreValue is a scalar oneOf (number, boolean or label) that a score may hold as null; the 3.0 copy of the spec gives
/// it as allOf + nullable, at two sites. Each reads null as None, and each of the three kinds of value as itself.
#[test]
fn a_score_value_of_null_a_number_a_string_or_a_boolean_decodes_at_both_sites() {
    let cases: [(&str, Option<ScoreValue>); 6] = [
        ("null", None),
        ("0.5", Some(ScoreValue::Number(0.5))),
        ("1", Some(ScoreValue::Number(1.0))),
        (r#""good""#, Some(ScoreValue::String("good".into()))),
        ("true", Some(ScoreValue::Boolean(true))),
        ("false", Some(ScoreValue::Boolean(false))),
    ];
    for (json, want) in cases {
        let score: Score =
            serde_json::from_str(&SCORE.replace("VALUE", json)).unwrap_or_else(|e| panic!("{json}: {e}"));
        assert_eq!(score.value, want, "Score.value {json}");
        let trial: CaseSideTrialsInnerScoresInner =
            serde_json::from_str(&TRIAL_SCORE.replace("VALUE", json)).unwrap_or_else(|e| panic!("{json}: {e}"));
        assert_eq!(trial.value, want, "CaseSide's trial score value {json}");
    }
}

/// Microseconds and micro-dollars outgrow 32 bits: every integer the spec gives no format is an i64.
#[test]
fn integers_past_32_bits_decode() {
    let price: ModelPrice = serde_json::from_str(
        r#"{"provider":"anthropic","model":"m","calls":3,"unpricedCalls":0,"lastSeenUs":1765000000000000,
            "source":"builtin","price":null,"upcoming":[]}"#,
    )
    .unwrap();
    assert_eq!(price.last_seen_us, Some(1_765_000_000_000_000));
    // A 40-minute call, and 3,000 dollars, in micro-units.
    let totals: ModelTotals =
        serde_json::from_str(r#"{"calls":100,"costMicros":3000000000,"unpriced":0,"durationUs":2400000000}"#).unwrap();
    assert_eq!((totals.duration_us, totals.cost_micros), (2_400_000_000, 3_000_000_000));
}

/// The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
/// answers. A field this SDK doesn't know is ignored (serde's default: no model denies unknown fields), and an enum
/// value it doesn't list reads as the enum's `UnknownDefaultOpenApi` variant (generator.yaml: enumUnknownDefaultCase,
/// which the rust generator writes as `#[serde(other)]`).
#[test]
fn answers_from_a_later_minor_version_decode() {
    let run: Run = serde_json::from_str(
        r#"{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","projectId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",
            "name":"nightly","dataset":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","name":"d","version":2},"trials":1,
            "scorers":[],"metadata":{},"git":{"commit":null,"branch":null},"source":"from_a_later_minor",
            "status":"paused_in_a_later_minor","startedAt":"2026-01-01T00:00:00Z","finishedAt":null,
            "promptVersionId":null,"addedInALaterMinor":{"x":1}}"#,
    )
    .expect("a Run with a new field and new enum values");
    assert_eq!(run.id.to_string(), "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f");
    assert_eq!((run.name.as_str(), run.dataset.version, run.trials), ("nightly", 2, 1));
    assert_eq!((run.finished_at, run.prompt_version_id), (None, Some(None)));
    assert_eq!(run.status, RunStatus::UnknownDefaultOpenApi);
    assert_eq!(run.source, RunSource::UnknownDefaultOpenApi);
    let status: RunStatus = serde_json::from_str(r#""paused_in_a_later_minor""#).unwrap();
    assert_eq!(status, RunStatus::UnknownDefaultOpenApi);
    let status: RunStatus = serde_json::from_str(r#""finished""#).unwrap();
    assert_eq!(status, RunStatus::Finished, "a RunStatus it lists");

    let me: Me = serde_json::from_str(
        r#"{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1","name":"n","plan":"free",
            "addedInALaterMinor":true},"role":"member","userId":null}"#,
    )
    .expect("Me with a new field in its workspace");
    assert_eq!(me.workspace.name, "n");

    // Schemas the spec closes against unknown request fields are open in the SDK's input too (downlevel drops
    // additionalProperties: false): a prompt's model gaining a setting, a message a hint, a price's rates a kind.
    let version: PromptVersion = serde_json::from_str(
        r#"{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","promptId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",
            "name":"support","version":3,"kind":"chat","messages":[{"role":"user","content":"hi","cacheHint":"later"}],
            "variables":[],"model":{"provider":"anthropic","model":"m","temperature":0.2,"reasoningEffort":"high"},
            "note":null,"authorMemberId":null,"authorKeyId":null,"createdAt":"2026-01-01T00:00:00Z"}"#,
    )
    .expect("a PromptVersion whose model has a new setting");
    assert_eq!((version.model.model.as_str(), version.model.temperature, version.version), ("m", Some(0.2), 3));
    assert_eq!(version.messages.as_deref().map(|m| m[0].content.as_str()), Some("hi"));

    let rates: Rates = serde_json::from_str(r#"{"inputPerMTok":3,"outputPerMTok":15,"audioInputPerMTok":40}"#)
        .expect("Rates with a new kind of rate");
    assert_eq!((rates.input_per_m_tok, rates.output_per_m_tok), (3.0, 15.0));
}

/// getComparison's 422 is a ComparisonRefused or a GroupRefusal (1.56.0), which the Rust client reads as one struct of
/// both shapes' fields: each body keeps its code as sent, and its own fields.
#[test]
fn each_get_comparison_422_refusal_keeps_its_code_and_fields() {
    let differ: GetComparison422Response = serde_json::from_str(
        r#"{"error":"dataset_versions_differ","candidates":["019e0000-0000-7000-8000-000000000001"]}"#,
    )
    .expect("dataset_versions_differ");
    assert_eq!(differ.error, "dataset_versions_differ");
    assert_eq!(differ.candidates.map(|c| c.len()), Some(1));

    let unknown: GetComparison422Response =
        serde_json::from_str(r#"{"error":"unknown_group_key","groupBy":"lang"}"#).expect("unknown_group_key");
    assert_eq!((unknown.error.as_str(), unknown.group_by.as_deref()), ("unknown_group_key", Some("lang")));

    let many: GetComparison422Response =
        serde_json::from_str(r#"{"error":"too_many_groups","limit":8}"#).expect("too_many_groups");
    assert_eq!((many.error.as_str(), many.limit, many.group_by), ("too_many_groups", Some(8), None));
}
