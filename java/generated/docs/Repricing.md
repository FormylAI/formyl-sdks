

# Repricing


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**provider** | **String** |  |  |
|**model** | **String** | The model whose price changed; its aliases&#39; calls are repriced too. |  |
|**appliesFrom** | **OffsetDateTime** | The spans that start from then on (within the retention) are priced again. |  |
|**priceVersion** | **Long** | The version of the price that changed; null for a deleted price. |  |
|**cause** | [**CauseEnum**](#CauseEnum) | &#x60;set_price&#x60; and &#x60;delete_price&#x60; (the workspace&#39;s own price set or deleted), &#x60;builtin&#x60; (formyl&#39;s table changed), or &#x60;seed&#x60; (a price set before repricing existed, repriced once). |  |
|**status** | [**StatusEnum**](#StatusEnum) |  |  |
|**spansRepriced** | **Long** | The spans whose price changed, across the workspace&#39;s projects, once complete; null while pending, and always null for a key limited to a project. |  |
|**createdAt** | **OffsetDateTime** |  |  |
|**completedAt** | **OffsetDateTime** |  |  |
|**change** | [**RepricingChange**](RepricingChange.md) | 1.30.0. The price the model&#39;s calls were priced at before the repricing and after it; null when the version it names can&#39;t be read. Every 1.30.0 api answers it; absent from an older api, which a client reads as not known. |  [optional] |



## Enum: CauseEnum

| Name | Value |
|---- | -----|
| SET_PRICE | &quot;set_price&quot; |
| DELETE_PRICE | &quot;delete_price&quot; |
| BUILTIN | &quot;builtin&quot; |
| SEED | &quot;seed&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| PENDING | &quot;pending&quot; |
| COMPLETE | &quot;complete&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



