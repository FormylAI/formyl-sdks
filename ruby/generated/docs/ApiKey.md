# Formyl::ApiKey

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **name** | **String** |  |  |
| **prefix** | **String** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. |  |
| **scopes** | [**Array&lt;Scope&gt;**](Scope.md) |  |  |
| **project_id** | **String** |  |  |
| **created_by** | **String** |  |  |
| **created_by_role** | [**ApiKeyCreatedByRole**](ApiKeyCreatedByRole.md) |  | [optional] |
| **created_at** | **Time** |  |  |
| **last_used_at** | **Time** |  |  |
| **revoked_at** | **Time** |  |  |
| **created_by_sign_in** | [**ApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md) |  | [optional] |

