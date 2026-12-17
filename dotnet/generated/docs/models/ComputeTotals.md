# Formyl.Model.ComputeTotals
Costs in micros (millionths of a dollar). `runningMicros` = `sharedMicros` + `reportedMicros` + `tooLongMicros` + `idleMicros`.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**RunningMicros** | **long** | What the machine cost while it ran. | 
**SharedMicros** | **long** | Shared into the calls in flight, as their cost. | 
**ReportedMicros** | **long** | The share of calls that reported their own cost, which stands. | 
**TooLongMicros** | **long** | The share of calls longer than an hour, which stay unpriced. | 
**IdleMicros** | **long** | While no call was in flight, start-up included. | 
**CallsSettled** | **long** |  | 
**CallsTooLong** | **long** |  | 
**CallsOutside** | **long** | Calls of its models outside every period of the pool, priced as before. | 
**CallsPending** | **long** | Calls to settle once their hour closes; null when not counted. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

