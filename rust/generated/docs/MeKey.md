# MeKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**prefix** | **String** | `fml_<public id>_<first 4 of the secret>`, to tell keys apart. | 
**scopes** | [**Vec<models::Scope>**](Scope.md) |  | 
**project_id** | Option<**uuid::Uuid**> | The project the key is limited to; null for a key of the whole workspace. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


