# AddCasesFromTraces201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**added** | **i64** |  | 
**version** | [**models::DatasetVersion**](DatasetVersion.md) |  | 
**cases** | [**Vec<models::AddCasesFromTraces201ResponseCasesInner>**](AddCasesFromTraces201ResponseCasesInner.md) | The cases made, in the order their traces were sent. | 
**skipped** | [**Vec<models::AddCasesFromTraces201ResponseSkippedInner>**](AddCasesFromTraces201ResponseSkippedInner.md) | The traces no case was made of, in the order sent, and why. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


