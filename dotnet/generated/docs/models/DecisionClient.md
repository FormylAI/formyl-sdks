# Formyl.Model.DecisionClient
1.64.0. The client that decided, so a later client can tell whether it decides the same way.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** | The CLI, the GitHub Action, the TypeScript SDK or the Python SDK. | 
**VarVersion** | **string** | The client&#39;s own version. | 
**RulesHash** | **string** | The SHA-256 of the decision rules the client was built with, lowercase hex: two clients with the same hash decide alike. Null from the Python SDK, whose version says it, and from a client run unbundled. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

