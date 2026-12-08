# Formyl::BreakdownCostPerCase

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **direction** | [**TraceMetricDirection**](TraceMetricDirection.md) |  |  |
| **verdict** | [**Verdict**](Verdict.md) |  |  |
| **baseline** | **Float** | The baseline&#39;s mean over the cases compared. |  |
| **candidate** | **Float** | The candidate&#39;s mean over the cases compared. |  |
| **missing** | **Integer** | Trials of the matched cases completed &#x60;ok&#x60; with no linked trace read, both runs together. |  |
| **unpriced** | **Integer** | Traced trials left out of the cost for an unpriced call, both runs together. |  |

