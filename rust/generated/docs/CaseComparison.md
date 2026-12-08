# CaseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**case_key** | **String** |  | 
**change** | Option<**f64**> | The candidate's score minus the baseline's; null unless both runs have one. | 
**baseline** | Option<[**models::CaseSide**](CaseSide.md)> | The case in the baseline run; null when the run has no completed output of it. | 
**candidate** | Option<[**models::CaseSide**](CaseSide.md)> | The case in the candidate run; null when the run has no completed output of it. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


