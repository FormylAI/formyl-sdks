# NewCase

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **string** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. |
**input** | **mixed** | What the agent is given: any JSON value. |
**expected** | **mixed** | What it should answer, when known: any JSON value. Null or left out when not. | [optional]
**metadata** | **array<string,mixed>** |  | [optional]
**source** | **string** | &#x60;written&#x60; for a case a person or a coding agent wrote; &#x60;upload&#x60; for one sent from elsewhere. | [optional] [default to 'upload']

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
