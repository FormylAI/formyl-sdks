

# Breakdown

A candidate's breakdown against the baseline (1.9.0), over the matched cases both runs traced.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**cases** | **Long** | Matched cases with a traced output in both runs. |  |
|**traces** | [**BreakdownTraces**](BreakdownTraces.md) |  |  |
|**costPerCase** | [**BreakdownCostPerCase**](BreakdownCostPerCase.md) |  |  |
|**durationPerCase** | [**TraceMetric**](TraceMetric.md) | A case&#39;s traced trials&#39; mean duration (first start to last end), in µs. |  |
|**models** | [**List&lt;ModelBreakdown&gt;**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). |  |
|**tools** | [**List&lt;ToolBreakdown&gt;**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. |  |
|**omitted** | [**BreakdownOmitted**](BreakdownOmitted.md) |  |  |



