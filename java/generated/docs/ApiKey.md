

# ApiKey


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**prefix** | **String** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. |  |
|**scopes** | **List&lt;Scope&gt;** |  |  |
|**projectId** | **UUID** |  |  |
|**createdBy** | **String** |  |  |
|**createdByRole** | [**CreatedByRoleEnum**](#CreatedByRoleEnum) | 1.12.0. The role of whoever made the key, when it was made (for a key made by a key, that key&#39;s). An &#x60;admin&#x60; key an owner made may change prices. Null for keys made before 1.12.0. |  [optional] |
|**createdAt** | **OffsetDateTime** |  |  |
|**lastUsedAt** | **OffsetDateTime** |  |  |
|**revokedAt** | **OffsetDateTime** |  |  |
|**createdBySignIn** | [**ApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md) |  |  [optional] |



## Enum: CreatedByRoleEnum

| Name | Value |
|---- | -----|
| OWNER | &quot;owner&quot; |
| MEMBER | &quot;member&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



