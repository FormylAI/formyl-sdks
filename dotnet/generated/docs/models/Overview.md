# Formyl.Model.Overview

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Bucket** | **string** |  | 
**Buckets** | [**List&lt;OverviewBucketsInner&gt;**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. | 
**ByModel** | [**List&lt;OverviewByModelInner&gt;**](OverviewByModelInner.md) |  | 
**ByTool** | [**List&lt;OverviewByToolInner&gt;**](OverviewByToolInner.md) |  | 
**Ingest** | **Dictionary&lt;string, long&gt;** | Ingest&#39;s refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). | 
**Totals** | [**OverviewTotals**](OverviewTotals.md) |  | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

