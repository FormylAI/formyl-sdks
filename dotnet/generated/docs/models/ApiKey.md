# Formyl.Model.ApiKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Name** | **string** |  | 
**Prefix** | **string** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. | 
**Scopes** | [**List&lt;Scope&gt;**](Scope.md) |  | 
**CreatedAt** | **DateTimeOffset** |  | 
**ProjectId** | **Guid** |  | 
**CreatedBy** | **string** |  | 
**CreatedByRole** | **string** | 1.12.0. The role of whoever made the key, when it was made (for a key made by a key, that key&#39;s). An &#x60;admin&#x60; key an owner made may change prices. Null for keys made before 1.12.0. | [optional] 
**LastUsedAt** | **DateTimeOffset** |  | 
**RevokedAt** | **DateTimeOffset** |  | 
**CreatedBySignIn** | [**ApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md) |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

