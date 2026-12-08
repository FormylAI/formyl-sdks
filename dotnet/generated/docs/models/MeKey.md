# Formyl.Model.MeKey
1.33.0. The caller's own key, when the caller is an API key; absent for a session. `formyl whoami` reads it.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Prefix** | **string** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. | 
**Scopes** | [**List&lt;Scope&gt;**](Scope.md) |  | 
**ProjectId** | **Guid** | The project the key is limited to; null for a key of the whole workspace. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

