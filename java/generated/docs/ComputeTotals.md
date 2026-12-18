

# ComputeTotals

Costs in micros (millionths of a dollar). `runningMicros` = `sharedMicros` + `reportedMicros` + `tooLongMicros` + `idleMicros`.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**runningMicros** | **Long** | What the machine cost while it ran. |  |
|**sharedMicros** | **Long** | Shared into the calls in flight, as their cost. |  |
|**reportedMicros** | **Long** | The share of calls that reported their own cost, which stands. |  |
|**tooLongMicros** | **Long** | The share of calls longer than an hour, which stay unpriced. |  |
|**idleMicros** | **Long** | While no call was in flight, start-up included. |  |
|**callsSettled** | **Long** |  |  |
|**callsPending** | **Long** | The model calls this machine (or pool) will price once their hour is settled, counted from the traces (1.52.0; see getComputeUsage): each call on one machine, so a pool&#39;s is its machines&#39; sum. A machine&#39;s totals can be more than the sum of its days&#39;: a day with pending calls and no settled hour is not in &#x60;days&#x60;. Null when not counted, in every place of the answer; 0 means counted, and none. |  |
|**callsTooLong** | **Long** |  |  |
|**callsOutside** | **Long** | Calls of its models outside every period of the pool, priced as before. |  |



