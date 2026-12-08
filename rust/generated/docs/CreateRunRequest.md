# CreateRunRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**project** | Option<**String**> | The project's slug or id. Required, except for a key limited to one project (then that one). | [optional]
**dataset** | **String** | The dataset's name or id. | 
**version** | **i64** | The version's number. | 
**name** | **String** |  | 
**trials** | Option<**i64**> | How many times each case is run. At most 100 (422 `too_many_trials`). | [optional][default to 1]
**scorers** | Option<**Vec<uuid::Uuid>**> | The project's scorers the run is scored by, at most 100 (422 `too_many_scorers`), no two of one name (422 `duplicate_scorer_name`), so a scorer's name is never ambiguous within the run, none archived (422 `scorer_archived`; 1.14.0), and none pairwise (value type `preference`, 422 `pairwise_scorer`; 1.19.0: a pairwise scorer judges a pairing of two runs, `createPairing`). | [optional]
**metadata** | Option<**std::collections::HashMap<String, serde_json::Value>**> | The model and anything else the team sends. At most 64 KiB as JSON text (413 `metadata_too_large`). | [optional]
**git** | Option<[**models::CreateRunRequestGit**](CreateRunRequestGit.md)> |  | [optional]
**source** | [**models::NewRunSource**](NewRunSource.md) |  | 
**prompt_version** | Option<**String**> | 1.24.0. The ID of the prompt version the run's agent used (a fetch's `id`, getPrompt), one of the project's prompts' versions: another project's, another workspace's, a deleted prompt's, or anything that isn't a version's ID is 422 `unknown_prompt_version`. The run answers it as `promptVersionId`, and its prompt can't be deleted while the run names it (deletePrompt's 409). | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


