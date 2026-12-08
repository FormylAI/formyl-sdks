

# Overview


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**bucket** | [**BucketEnum**](#BucketEnum) |  |  |
|**totals** | [**OverviewTotals**](OverviewTotals.md) |  |  [optional] |
|**buckets** | [**List&lt;OverviewBucketsInner&gt;**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. |  |
|**byModel** | [**List&lt;OverviewByModelInner&gt;**](OverviewByModelInner.md) |  |  |
|**byTool** | [**List&lt;OverviewByToolInner&gt;**](OverviewByToolInner.md) |  |  |
|**ingest** | **Map&lt;String, Long&gt;** | Ingest&#39;s refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). |  |



## Enum: BucketEnum

| Name | Value |
|---- | -----|
| HOUR | &quot;hour&quot; |
| DAY | &quot;day&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



