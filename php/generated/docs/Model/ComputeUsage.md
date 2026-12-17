# ComputeUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **\DateTime** |  |
**to** | **\DateTime** |  |
**settled_through** | **\DateTime** | The end of the workspace&#39;s latest settled hour; null before any is. Hours before it a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. |
**machines** | [**\Formyl\Model\ComputeUsageMachinesInner[]**](ComputeUsageMachinesInner.md) |  |
**pools** | [**\Formyl\Model\ComputeUsagePoolsInner[]**](ComputeUsagePoolsInner.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
