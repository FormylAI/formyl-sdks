# CreateApiKeyRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **String** |  | 
**project_id** | Option<**uuid::Uuid**> | Limits the key to one project. | [optional]
**scopes** | Option<[**Vec<models::Scope>**](Scope.md)> | Defaults to ingest, read and write; never more than the caller has. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


