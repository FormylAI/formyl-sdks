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
**calls_pending** | **int** | Calls to settle once their hour closes; null when not counted. |
**calls_too_long** | **int** |  |
**calls_outside** | **int** | Calls of its models outside every period of the pool, priced as before. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
