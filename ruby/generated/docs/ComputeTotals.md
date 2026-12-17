# Formyl::ComputeTotals

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **running_micros** | **Integer** | What the machine cost while it ran. |  |
| **shared_micros** | **Integer** | Shared into the calls in flight, as their cost. |  |
| **reported_micros** | **Integer** | The share of calls that reported their own cost, which stands. |  |
| **too_long_micros** | **Integer** | The share of calls longer than an hour, which stay unpriced. |  |
| **idle_micros** | **Integer** | While no call was in flight, start-up included. |  |
| **calls_settled** | **Integer** |  |  |
| **calls_pending** | **Integer** | Calls to settle once their hour closes; null when not counted. |  |
| **calls_too_long** | **Integer** |  |  |
| **calls_outside** | **Integer** | Calls of its models outside every period of the pool, priced as before. |  |

