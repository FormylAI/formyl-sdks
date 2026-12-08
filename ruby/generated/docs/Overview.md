# Formyl::Overview

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **bucket** | [**OverviewBucket**](OverviewBucket.md) |  |  |
| **totals** | [**OverviewTotals**](OverviewTotals.md) |  | [optional] |
| **buckets** | [**Array&lt;OverviewBucketsInner&gt;**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. |  |
| **by_model** | [**Array&lt;OverviewByModelInner&gt;**](OverviewByModelInner.md) |  |  |
| **by_tool** | [**Array&lt;OverviewByToolInner&gt;**](OverviewByToolInner.md) |  |  |
| **ingest** | **Hash&lt;String, Integer&gt;** | Ingest&#39;s refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). |  |

