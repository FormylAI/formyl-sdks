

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
|**callsPending** | **Long** | Calls to settle once their hour closes; null when not counted. |  |
|**callsTooLong** | **Long** |  |  |
|**callsOutside** | **Long** | Calls of its models outside every period of the pool, priced as before. |  |



