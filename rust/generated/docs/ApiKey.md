# ApiKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**prefix** | **String** | `fml_<public id>_<first 4 of the secret>`, to tell keys apart. | 
**scopes** | [**Vec<models::Scope>**](Scope.md) |  | 
**project_id** | Option<**uuid::Uuid**> |  | 
**created_by** | Option<**String**> |  | 
**created_by_role** | Option<**CreatedByRole**> | 1.12.0. The role of whoever made the key, when it was made (for a key made by a key, that key's). An `admin` key an owner made may change prices. Null for keys made before 1.12.0. (enum: owner, member, ) | [optional]
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**last_used_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**revoked_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**created_by_sign_in** | Option<[**models::ApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md)> |  | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


