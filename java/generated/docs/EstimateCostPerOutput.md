

# EstimateCostPerOutput

One planned output's cost (a case's one trial, each arm's summed); null with `mostly_unpriced`, or `unavailable` when an arm's judge cost can't be formed. With `arms=both` each end is the sum of the two runs' 80% ends, wider than an 80% interval of the sum, so it errs high.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**agentMicros** | [**EstimateCostPart**](EstimateCostPart.md) | The agent&#39;s, from its traces; null when they can&#39;t be read. |  |
|**judgeMicros** | [**EstimateCostPart**](EstimateCostPart.md) |  |  |



