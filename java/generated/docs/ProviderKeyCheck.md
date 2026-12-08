

# ProviderKeyCheck


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**ok** | **Boolean** |  |  |
|**status** | **Long** | The provider&#39;s HTTP status, when it answered other than 200. |  [optional] |
|**reason** | [**ReasonEnum**](#ReasonEnum) | Why not, when &#x60;ok&#x60; is false. |  [optional] |



## Enum: ReasonEnum

| Name | Value |
|---- | -----|
| PROVIDER_REFUSED | &quot;provider_refused&quot; |
| PROVIDER_UNAVAILABLE | &quot;provider_unavailable&quot; |
| ENDPOINT_REFUSED | &quot;endpoint_refused&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



