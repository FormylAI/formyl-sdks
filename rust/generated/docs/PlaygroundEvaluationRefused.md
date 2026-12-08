# PlaygroundEvaluationRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: too_many_trials, too_many_scorers, unknown_scorer, scorer_archived, pairwise_scorer, duplicate_scorer_name, empty_version, unknown_prompt_version, provider_mismatch, settings_conflict, limit_playground_outputs) | 
**limit** | Option<**i64**> | For `too_many_trials`, `too_many_scorers` and `limit_playground_outputs`. | [optional]
**scorers** | Option<**Vec<String>**> | For `unknown_scorer`, `scorer_archived` and `pairwise_scorer`, the scorers refused, as sent. | [optional]
**names** | Option<**Vec<String>**> | For `duplicate_scorer_name`, the names more than one of the scorers sent has. | [optional]
**provider** | Option<**String**> | For `provider_mismatch`, the prompt version's provider. | [optional]
**fields** | Option<**Vec<String>**> | For `settings_conflict`, the settings that can't go together. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


