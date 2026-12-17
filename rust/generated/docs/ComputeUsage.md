# ComputeUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **chrono::NaiveDate** |  | 
**to** | **chrono::NaiveDate** |  | 
**settled_through** | Option<**chrono::DateTime<chrono::FixedOffset>**> | The end of the workspace's latest settled hour; null before any is. Hours before it a change queued to settle again (`resettles`) keep their earlier figures until they are. | 
**machines** | [**Vec<models::ComputeUsageMachinesInner>**](ComputeUsageMachinesInner.md) |  | 
**pools** | [**Vec<models::ComputeUsagePoolsInner>**](ComputeUsagePoolsInner.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


