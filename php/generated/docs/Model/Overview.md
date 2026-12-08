# Overview

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**bucket** | **string** |  |
**totals** | [**\Formyl\Model\OverviewTotals**](OverviewTotals.md) |  | [optional]
**buckets** | [**\Formyl\Model\OverviewBucketsInner[]**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. |
**by_model** | [**\Formyl\Model\OverviewByModelInner[]**](OverviewByModelInner.md) |  |
**by_tool** | [**\Formyl\Model\OverviewByToolInner[]**](OverviewByToolInner.md) |  |
**ingest** | **array<string,int>** | Ingest&#39;s refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
