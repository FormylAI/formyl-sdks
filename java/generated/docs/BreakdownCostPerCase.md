

# BreakdownCostPerCase

A case's traced trials' mean cost, in millionths of a dollar.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**direction** | [**DirectionEnum**](#DirectionEnum) |  |  |
|**verdict** | [**Verdict**](Verdict.md) |  |  |
|**baseline** | **BigDecimal** | The baseline&#39;s mean over the cases compared. |  |
|**candidate** | **BigDecimal** | The candidate&#39;s mean over the cases compared. |  |
|**missing** | **Long** | Trials of the matched cases completed &#x60;ok&#x60; with no linked trace read, both runs together. |  |
|**unpriced** | **Long** | Traced trials left out of the cost for an unpriced call, both runs together. |  |



## Enum: DirectionEnum

| Name | Value |
|---- | -----|
| LOWER_IS_BETTER | &quot;lower_is_better&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



