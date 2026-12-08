# Breakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cases** | **int** | Matched cases with a traced output in both runs. |
**traces** | [**\Formyl\Model\BreakdownTraces**](BreakdownTraces.md) |  |
**cost_per_case** | [**\Formyl\Model\BreakdownCostPerCase**](BreakdownCostPerCase.md) |  |
**duration_per_case** | [**\Formyl\Model\TraceMetric**](TraceMetric.md) | A case&#39;s traced trials&#39; mean duration (first start to last end), in µs. |
**models** | [**\Formyl\Model\ModelBreakdown[]**](ModelBreakdown.md) | The models either run called (the 20 with the most calls), in a fixed order (by provider, then model). |
**tools** | [**\Formyl\Model\ToolBreakdown[]**](ToolBreakdown.md) | The tools either run called (the 20 with the most calls), by name. |
**omitted** | [**\Formyl\Model\BreakdownOmitted**](BreakdownOmitted.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
