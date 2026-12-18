# Formyl.Model.ComputeUsageDay
One day's (UTC) settled hours of a machine, as ComputeTotals.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Day** | **DateOnly** |  | 
**RunningMicros** | **long** |  | 
**SharedMicros** | **long** |  | 
**ReportedMicros** | **long** |  | 
**TooLongMicros** | **long** |  | 
**IdleMicros** | **long** |  | 
**CallsSettled** | **long** |  | 
**CallsTooLong** | **long** |  | 
**CallsOutside** | **long** |  | 
**CallsPending** | **long** | The day&#39;s model calls (by the UTC day of their start) that the machine will price once their hour is settled (1.52.0); null when not counted. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

