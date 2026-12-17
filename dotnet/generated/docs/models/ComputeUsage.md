# Formyl.Model.ComputeUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**From** | **DateOnly** |  | 
**To** | **DateOnly** |  | 
**Machines** | [**List&lt;ComputeUsageMachinesInner&gt;**](ComputeUsageMachinesInner.md) |  | 
**Pools** | [**List&lt;ComputeUsagePoolsInner&gt;**](ComputeUsagePoolsInner.md) |  | 
**SettledThrough** | **DateTimeOffset** | The end of the workspace&#39;s latest settled hour; null before any is. Hours before it a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

