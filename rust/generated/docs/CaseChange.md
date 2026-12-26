# CaseChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **String** | The case's key. | 
**change** | Option<**f64**> | The candidate's value minus the baseline's, as `getCaseComparison` or `getMetricCaseComparison` answers it; null unless both runs have one, and for a label scorer. | 
**side** | Option<**String**> | `worse`, `better` or `same`, as `listCaseChanges` describes; null when the case has no change. A plain string, not an enum: show one you don't know as it is. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


