

# ShareComparison

1.63.0. A share past a threshold: per matched case, the share of its `ok` trials with the metric whose values are past it (above for `over`, below for `under`; a value at it isn't), so a case's share lies in [0, 1]. Errored trials carry no metric: neither counted nor past it.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**metric** | **String** |  |  |
|**side** | [**SideEnum**](#SideEnum) |  |  |
|**threshold** | **BigDecimal** | The threshold, in the metric&#39;s own units. |  |
|**presentIn** | [**PresentInEnum**](#PresentInEnum) | Which runs&#39; outputs carry the metric (&#x60;agent_error_rate&#x60;, formyl&#39;s own, and a derived ratio are no output&#39;s: &#x60;neither&#x60;). Only &#x60;both&#x60; is compared. |  |
|**baseline** | **BigDecimal** | The baseline&#39;s share, the mean of its cases&#39; shares over the cases compared; null with none. |  |
|**candidate** | **BigDecimal** | The candidate&#39;s share, as &#x60;baseline&#x60;; null with none. |  |
|**verdict** | [**Verdict**](Verdict.md) | Lower is better (more cases past the threshold is &#x60;worse&#x60;), at &#x60;level&#x60;, with its &#x60;limitBound&#x60; as &#x60;agent_error_rate&#x60;&#39;s. Null unless &#x60;presentIn&#x60; is &#x60;both&#x60;. |  |
|**missing** | **Long** | Trials completed &#x60;ok&#x60; without the metric, in both runs. |  |



## Enum: SideEnum

| Name | Value |
|---- | -----|
| OVER | &quot;over&quot; |
| UNDER | &quot;under&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: PresentInEnum

| Name | Value |
|---- | -----|
| BOTH | &quot;both&quot; |
| BASELINE | &quot;baseline&quot; |
| CANDIDATE | &quot;candidate&quot; |
| NEITHER | &quot;neither&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



