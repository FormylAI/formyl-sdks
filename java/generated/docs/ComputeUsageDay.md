

# ComputeUsageDay

One day's (UTC) settled hours of a machine, as ComputeTotals.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**day** | **LocalDate** |  |  |
|**runningMicros** | **Long** |  |  |
|**sharedMicros** | **Long** |  |  |
|**reportedMicros** | **Long** |  |  |
|**tooLongMicros** | **Long** |  |  |
|**idleMicros** | **Long** |  |  |
|**callsSettled** | **Long** |  |  |
|**callsPending** | **Long** | The day&#39;s model calls (by the UTC day of their start) that the machine will price once their hour is settled (1.52.0); null when not counted. |  |
|**callsTooLong** | **Long** |  |  |
|**callsOutside** | **Long** |  |  |



