# Formyl::Breakdown

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **cases** | **Integer** | Matched cases with a traced output in both runs. |  |
| **traces** | [**BreakdownTraces**](BreakdownTraces.md) |  |  |
| **cost_per_case** | [**BreakdownCostPerCase**](BreakdownCostPerCase.md) |  |  |
| **duration_per_case** | [**TraceMetric**](TraceMetric.md) | A case&#39;s traced trials&#39; mean duration (first start to last end), in µs. |  |
| **models** | [**Array&lt;ModelBreakdown&gt;**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). |  |
| **tools** | [**Array&lt;ToolBreakdown&gt;**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. |  |
| **omitted** | [**BreakdownOmitted**](BreakdownOmitted.md) |  |  |

