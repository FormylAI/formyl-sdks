# DecisionClient

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **Name** | The CLI, the GitHub Action, the TypeScript SDK or the Python SDK. (enum: cli, action, sdk-ts, sdk-py) | 
**version** | **String** | The client's own version. | 
**rules_hash** | Option<**String**> | The SHA-256 of the decision rules the client was built with, lowercase hex: two clients with the same hash decide alike. Null from the Python SDK, whose version says it, and from a client run unbundled. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


