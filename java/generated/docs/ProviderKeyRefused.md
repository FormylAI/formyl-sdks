

# ProviderKeyRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**reason** | [**ReasonEnum**](#ReasonEnum) | Why the endpoint was refused (&#x60;endpoint_refused&#x60; only). |  [optional] |
|**limit** | **Long** | The most keys a workspace may have (&#x60;limit_provider_keys&#x60; only). |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| BASE_URL_REQUIRED | &quot;base_url_required&quot; |
| BASE_URL_NOT_ALLOWED | &quot;base_url_not_allowed&quot; |
| ENDPOINT_REFUSED | &quot;endpoint_refused&quot; |
| LIMIT_PROVIDER_KEYS | &quot;limit_provider_keys&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: ReasonEnum

| Name | Value |
|---- | -----|
| NOT_HTTPS | &quot;not_https&quot; |
| BLOCKED_ADDRESS | &quot;blocked_address&quot; |
| UNRESOLVABLE | &quot;unresolvable&quot; |
| INVALID_URL | &quot;invalid_url&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



