# Overview

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**bucket** | **Bucket** |  (enum: hour, day) | 
**totals** | Option<[**models::OverviewTotals**](OverviewTotals.md)> |  | [optional]
**buckets** | [**Vec<models::OverviewBucketsInner>**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. | 
**by_model** | [**Vec<models::OverviewByModelInner>**](OverviewByModelInner.md) |  | 
**by_tool** | [**Vec<models::OverviewByToolInner>**](OverviewByToolInner.md) |  | 
**ingest** | **std::collections::HashMap<String, i64>** | Ingest's refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


