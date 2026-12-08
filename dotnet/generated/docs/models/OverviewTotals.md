# Formyl.Model.OverviewTotals
1.29.0. The whole window's: its traces, those with at least one span in error (searchTraces' `status=error`), and the p50 and p95 of their durations, null with no traces. Every 1.29.0 api answers it; absent from an older api, which a client reads as not known.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Traces** | **long** |  | 
**ErrorTraces** | **long** |  | 
**P50DurationMs** | **double** |  | 
**P95DurationMs** | **double** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

