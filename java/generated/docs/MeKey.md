

# MeKey

1.33.0. The caller's own key, when the caller is an API key; absent for a session. `formyl whoami` reads it.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**prefix** | **String** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. |  |
|**scopes** | **List&lt;Scope&gt;** |  |  |
|**projectId** | **UUID** | The project the key is limited to; null for a key of the whole workspace. |  |



