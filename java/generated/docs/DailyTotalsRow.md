

# DailyTotalsRow

One day's (with `groupBy=day`) or one model's (with `groupBy=model`) totals. Cost is in micros (millionths of a dollar) of the priced model calls. `model` is \"\" for the spans that name no model.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**day** | **LocalDate** |  |  [optional] |
|**model** | **String** |  |  [optional] |
|**provider** | **String** |  |  [optional] |
|**spans** | **Long** |  |  |
|**modelSpans** | **Long** | Model calls. |  |
|**inputTokens** | **Long** |  |  |
|**outputTokens** | **Long** |  |  |
|**costMicros** | **Long** |  |  |
|**unpricedSpans** | **Long** | Model calls with no known price. |  |
|**errors** | **Long** |  |  |
|**latencyP50Us** | **Long** |  |  |
|**latencyP95Us** | **Long** |  |  |
|**latencyP99Us** | **Long** |  |  |



