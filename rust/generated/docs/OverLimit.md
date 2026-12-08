# OverLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** | `too_many_traces` (1.10.0) is addCasesFromTraces'. (enum: case_too_large, too_many_cases_in_request, too_many_cases_in_version, request_too_large, too_many_traces) | 
**limit** | **i64** | The limit: bytes for a case or a request, traces for `too_many_traces`, cases otherwise. | 
**keys** | Option<**Vec<String>**> | For `case_too_large`, the keys of the cases over it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


