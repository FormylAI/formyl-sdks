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
**calls_pending** | Option<**i64**> | Calls to settle once their hour closes; null when not counted. | 
**calls_too_long** | **i64** |  | 
**calls_outside** | **i64** | Calls of its models outside every period of the pool, priced as before. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


