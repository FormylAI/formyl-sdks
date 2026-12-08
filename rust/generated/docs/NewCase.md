# NewCase

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **String** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. | 
**input** | Option<**serde_json::Value**> | What the agent is given: any JSON value. | 
**expected** | Option<**serde_json::Value**> | What it should answer, when known: any JSON value. Null or left out when not. | [optional]
**metadata** | Option<**std::collections::HashMap<String, serde_json::Value>**> |  | [optional]
**source** | Option<**Source**> | `written` for a case a person or a coding agent wrote; `upload` for one sent from elsewhere. (enum: upload, written) | [optional][default to Upload]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


