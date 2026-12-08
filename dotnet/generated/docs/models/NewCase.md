# Formyl.Model.NewCase

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. | 
**Input** | **Object** | What the agent is given: any JSON value. | 
**Expected** | **Object** | What it should answer, when known: any JSON value. Null or left out when not. | [optional] 
**Metadata** | **Dictionary&lt;string, Object&gt;** |  | [optional] 
**Source** | **string** | &#x60;written&#x60; for a case a person or a coding agent wrote; &#x60;upload&#x60; for one sent from elsewhere. | [optional] [default to SourceEnum.Upload]

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

