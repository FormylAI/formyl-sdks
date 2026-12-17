

# ComputeUsage


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**from** | **LocalDate** |  |  |
|**to** | **LocalDate** |  |  |
|**settledThrough** | **OffsetDateTime** | The end of the workspace&#39;s latest settled hour; null before any is. Hours before it a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. |  |
|**machines** | [**List&lt;ComputeUsageMachinesInner&gt;**](ComputeUsageMachinesInner.md) |  |  |
|**pools** | [**List&lt;ComputeUsagePoolsInner&gt;**](ComputeUsagePoolsInner.md) |  |  |



