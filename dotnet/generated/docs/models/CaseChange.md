# Formyl.Model.CaseChange
1.67.0. One case's change and side.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** | The case&#39;s key. | 
**Change** | **double** | The candidate&#39;s value minus the baseline&#39;s, as &#x60;getCaseComparison&#x60; or &#x60;getMetricCaseComparison&#x60; answers it; null unless both runs have one, and for a label scorer. | 
**Side** | **string** | &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; describes; null when the case has no change. A plain string, not an enum: show one you don&#39;t know as it is. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

