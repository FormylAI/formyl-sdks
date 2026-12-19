# RefusedRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**dataset** | [**models::RefusedRunDataset**](RefusedRunDataset.md) |  | 
**reasons** | **Vec<String>** | Empty for the baseline. Else `other_version`, `other_dataset` or `other_project`. Plain strings, not an enum: show one you don't know as it is. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


