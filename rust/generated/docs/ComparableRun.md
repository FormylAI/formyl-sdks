# ComparableRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**run** | [**models::Run**](Run.md) |  | 
**case_count** | **i64** | The cases of the run's dataset version. | 
**comparable** | **bool** | Whether the run can be compared with the one asked about. | 
**reasons** | **Vec<String>** | Empty when `comparable`. Else `other_version` (another version of the dataset), `other_dataset`, `other_project` or `failed` (the run failed). Plain strings, not an enum: show one you don't know as it is. | 
**environment_differs** | Option<[**Vec<models::EnvironmentDifference>**](EnvironmentDifference.md)> | 1.59.0. The environment keys that differ from the listed run's (the baseline), as a comparison's candidate lists them: formyl's in their own order, then the team's by name, each with `warns`; an empty list when none differ; null when either run has no valid record, or when the run isn't `comparable`. Absent from an older api. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


