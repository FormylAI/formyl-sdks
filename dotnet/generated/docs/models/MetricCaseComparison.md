# Formyl.Model.MetricCaseComparison
1.65.0. One case behind a metric or a share.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Change** | **double** | The candidate&#39;s value minus the baseline&#39;s, as the verdict differences them; null unless both have one. | 
**Crossed** | **string** | For a share: &#x60;now_past&#x60; when none of the case&#39;s trials was past the threshold in the baseline and some is in the candidate, &#x60;no_longer_past&#x60; the other way; null otherwise, and for a metric. A plain string, not an enum. | 
**Baseline** | [**MetricCaseSide**](MetricCaseSide.md) | The case in the baseline run; null when the run has no completed output of it. | 
**Candidate** | [**MetricCaseSide**](MetricCaseSide.md) | The case in the candidate run; null when the run has no completed output of it. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

