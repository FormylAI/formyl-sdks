# ApiKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**name** | **string** |  |
**prefix** | **string** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. |
**scopes** | [**\Formyl\Model\Scope[]**](Scope.md) |  |
**project_id** | **string** |  |
**created_by** | **string** |  |
**created_by_role** | **string** | 1.12.0. The role of whoever made the key, when it was made (for a key made by a key, that key&#39;s). An &#x60;admin&#x60; key an owner made may change prices. Null for keys made before 1.12.0. | [optional]
**created_at** | **\DateTime** |  |
**last_used_at** | **\DateTime** |  |
**revoked_at** | **\DateTime** |  |
**created_by_sign_in** | [**\Formyl\Model\ApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
