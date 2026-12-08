# Formyl::CreateApiKeyRequest

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **name** | **String** |  |  |
| **project_id** | **String** | Limits the key to one project. | [optional] |
| **scopes** | [**Array&lt;Scope&gt;**](Scope.md) | Defaults to ingest, read and write; never more than the caller has. | [optional] |

