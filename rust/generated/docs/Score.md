# Score

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**output_id** | **uuid::Uuid** |  | 
**case_key** | **String** |  | 
**trial** | **i64** |  | 
**scorer_id** | **uuid::Uuid** |  | 
**scorer** | **String** | The scorer's name. | 
**judge_trial** | **i64** | Which of a judge's scores of the output this is, from 0; always 0 for the others. | 
**value** | Option<[**models::ScoreValue**](ScoreValue.md)> | The score's value; null for an error score (1.7.0). | 
**reason** | Option<**String**> |  | 
**error** | Option<**String**> | 1.7.0. Why a check could not score the output (RE2 refused its pattern, a pattern too slow, an outcome over 64 Ki characters for `regex`, a case with no expected value or a non-numeric one), or (1.17.0) why a judge could not: `provider_refused` (the provider refused the key or the model), `provider_unavailable` (the provider failed on every try), `provider_key_missing` (the key was deleted), `judge_unparseable` (no usable verdict, twice), `input_too_large` (a request over 400,000 characters), `endpoint_refused` (an OpenAI-compatible endpoint formyl won't call) or `invalid_judge` (a config createScorer would refuse); its `value` is then null, and comparisons leave the score out and count it as errored. Null for every other score. | 
**source** | **Source** | Where the score came from. `uploadScores` records `upload`. (enum: check, judge, human, upload) | 
**tokens** | Option<**std::collections::HashMap<String, f64>**> | A judge's tokens; null otherwise. | 
**cost_micros** | Option<**i64**> | A judge's cost in millionths of a dollar; null otherwise. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


