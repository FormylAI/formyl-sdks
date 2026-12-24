# MetricCaseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**case_key** | **String** |  | 
**change** | Option<**f64**> | The candidate's value minus the baseline's, as the verdict differences them; null unless both have one. | 
**crossed** | Option<**String**> | For a share: `now_past` when none of the case's trials was past the threshold in the baseline and some is in the candidate, `no_longer_past` the other way; null otherwise, and for a metric. A plain string, not an enum. | 
**baseline** | Option<[**models::MetricCaseSide**](MetricCaseSide.md)> | The case in the baseline run; null when the run has no completed output of it. | 
**candidate** | Option<[**models::MetricCaseSide**](MetricCaseSide.md)> | The case in the candidate run; null when the run has no completed output of it. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


