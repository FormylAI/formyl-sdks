# CreatePlaygroundEvaluationRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**project** | Option<**String**> | The project's slug or id. Required, except for a key limited to one project (then that one). | [optional]
**prompt_version** | **uuid::Uuid** | The prompt version's ID, one of the project's prompts' versions. | 
**provider_key_id** | **uuid::Uuid** | The workspace's provider key the outputs are generated with. | 
**dataset** | **String** | The dataset's name or id. | 
**version** | **i64** | The version's number. | 
**trials** | Option<**i64**> | How many times each case is generated. At most 5 (422 `too_many_trials`). | [optional][default to 1]
**scorers** | Option<**Vec<uuid::Uuid>**> | The project's scorers the run is scored by, as `createRun` takes them. | [optional]
**name** | Option<**String**> |  | [optional]
**user_message** | Option<**String**> | The test setup's user turn: a template filled from each case's input and sent after the prompt version, as streamPlayground's `userMessage`. Recorded in the run's `metadata`. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as `createRun` bounds a run's `metadata`) is 413 `user_message_too_large`, with `limit`. | [optional]
**parse_answer** | Option<**ParseAnswer**> | 1.28.0, \"Answer is JSON\": each `ok` output's answer is stored as its JSON value (the text trimmed and one surrounding code fence stripped), or as that text when it isn't JSON. Absent is text. Recorded in the run's `metadata`. (enum: json) | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


