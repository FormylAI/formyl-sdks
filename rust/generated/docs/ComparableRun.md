# ComparableRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**run** | [**models::Run**](Run.md) |  | 
**case_count** | **i64** | The cases of the run's dataset version. | 
**comparable** | **bool** | Whether the run can be compared with the one asked about. | 
**reasons** | **Vec<String>** | Empty when `comparable`. Else `other_version` (another version of the dataset), `other_dataset`, `other_project` or `failed` (the run failed). Plain strings, not an enum: show one you don't know as it is. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


