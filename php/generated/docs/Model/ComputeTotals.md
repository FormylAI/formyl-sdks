# ComputeTotals

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**running_micros** | **int** | What the machine cost while it ran. |
**shared_micros** | **int** | Shared into the calls in flight, as their cost. |
**reported_micros** | **int** | The share of calls that reported their own cost, which stands. |
**too_long_micros** | **int** | The share of calls longer than an hour, which stay unpriced. |
**idle_micros** | **int** | While no call was in flight, start-up included. |
**calls_settled** | **int** |  |
**calls_pending** | **int** | The model calls this machine (or pool) will price once their hour is settled, counted from the traces (1.52.0; see getComputeUsage): each call on one machine, so a pool&#39;s is its machines&#39; sum. A machine&#39;s totals can be more than the sum of its days&#39;: a day with pending calls and no settled hour is not in &#x60;days&#x60;. Null when not counted, in every place of the answer; 0 means counted, and none. |
**calls_too_long** | **int** |  |
**calls_outside** | **int** | Calls of its models outside every period of the pool, priced as before. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
