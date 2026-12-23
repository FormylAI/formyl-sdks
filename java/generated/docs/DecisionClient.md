

# DecisionClient

1.64.0. The client that decided, so a later client can tell whether it decides the same way.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**name** | [**NameEnum**](#NameEnum) | The CLI, the GitHub Action, the TypeScript SDK or the Python SDK. |  |
|**version** | **String** | The client&#39;s own version. |  |
|**rulesHash** | **String** | The SHA-256 of the decision rules the client was built with, lowercase hex: two clients with the same hash decide alike. Null from the Python SDK, whose version says it, and from a client run unbundled. |  |



## Enum: NameEnum

| Name | Value |
|---- | -----|
| CLI | &quot;cli&quot; |
| ACTION | &quot;action&quot; |
| SDK_TS | &quot;sdk-ts&quot; |
| SDK_PY | &quot;sdk-py&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



