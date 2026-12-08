# RunRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: too_many_trials, too_many_scorers, unknown_scorer, scorer_archived, pairwise_scorer, duplicate_scorer_name, empty_version, unknown_prompt_version) | 
**limit** | Option<**i64**> |  | [optional]
**scorers** | Option<**Vec<String>**> | For `unknown_scorer`, the ids that are not the project's scorers; for `scorer_archived`, the archived ones; for `pairwise_scorer` (1.19.0), the pairwise ones; as sent. | [optional]
**names** | Option<**Vec<String>**> | For `duplicate_scorer_name`, the names more than one of the scorers sent has. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


