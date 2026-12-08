

# OverviewTotals

1.29.0. The whole window's: its traces, those with at least one span in error (searchTraces' `status=error`), and the p50 and p95 of their durations, null with no traces. Every 1.29.0 api answers it; absent from an older api, which a client reads as not known.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**traces** | **Long** |  |  |
|**errorTraces** | **Long** |  |  |
|**p50DurationMs** | **BigDecimal** |  |  |
|**p95DurationMs** | **BigDecimal** |  |  |



