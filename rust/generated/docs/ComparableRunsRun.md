# ComparableRunsRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**dataset** | [**models::RefusedRunDataset**](RefusedRunDataset.md) |  | 
**environment** | Option<[**models::RunEnvironment**](RunEnvironment.md)> | 1.59.0. The environment the run recorded, as `RunRef.environment` presents it, or null when it has none or the record isn't a valid version 1. Absent from an older api. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


