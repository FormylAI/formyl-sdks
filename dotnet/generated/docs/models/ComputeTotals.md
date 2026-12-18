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
**CallsPending** | **long** | The model calls this machine (or pool) will price once their hour is settled, counted from the traces (1.52.0; see getComputeUsage): each call on one machine, so a pool&#39;s is its machines&#39; sum. A machine&#39;s totals can be more than the sum of its days&#39;: a day with pending calls and no settled hour is not in &#x60;days&#x60;. Null when not counted, in every place of the answer; 0 means counted, and none. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

