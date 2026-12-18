# ComputeTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**running_micros** | **i64** | What the machine cost while it ran. | 
**shared_micros** | **i64** | Shared into the calls in flight, as their cost. | 
**reported_micros** | **i64** | The share of calls that reported their own cost, which stands. | 
**too_long_micros** | **i64** | The share of calls longer than an hour, which stay unpriced. | 
**idle_micros** | **i64** | While no call was in flight, start-up included. | 
**calls_settled** | **i64** |  | 
**calls_pending** | Option<**i64**> | The model calls this machine (or pool) will price once their hour is settled, counted from the traces (1.52.0; see getComputeUsage): each call on one machine, so a pool's is its machines' sum. A machine's totals can be more than the sum of its days': a day with pending calls and no settled hour is not in `days`. Null when not counted, in every place of the answer; 0 means counted, and none. | 
**calls_too_long** | **i64** |  | 
**calls_outside** | **i64** | Calls of its models outside every period of the pool, priced as before. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


