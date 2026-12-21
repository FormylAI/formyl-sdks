

# ComparisonEstimate

How many cases would prove a quality limit, from a pilot comparison (1.49.0, `estimateComparison`). Every count, limit and cost is a range from the pilot's spread; `casesNeeded`, `smallestLimit`, `repeats` and `cost` are null unless `status` is `ok`.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**target** | [**ComparisonEstimateTarget**](ComparisonEstimateTarget.md) |  |  |
|**pilot** | [**ComparisonEstimatePilot**](ComparisonEstimatePilot.md) |  |  |
|**assumed** | [**ComparisonEstimateAssumed**](ComparisonEstimateAssumed.md) |  |  |
|**status** | **String** | &#x60;ok&#x60;, &#x60;not_comparable&#x60;, &#x60;too_few_cases&#x60;, &#x60;no_spread&#x60; or &#x60;effect_beyond_limit&#x60; (m ≤ 0, or a margin so small no countable size proves it; see the operation). A string, so later values don&#39;t break a client: treat one you don&#39;t know as no estimate. |  |
|**provable** | **Boolean** | 1.61.0. Whether a run of the target can prove the limit: true for a target with a known range, whose cases needed plan for its limit bound; false for one with no known range (or a pilot case score outside it), whose &#x60;casesNeeded&#x60; are the cases for its 95% interval to fit, which passes it gray. Absent from an older api: read that as true. |  [optional] |
|**casesNeeded** | [**EstimateCases**](EstimateCases.md) | The cases a run needs at the planned trials; null unless &#x60;ok&#x60;. |  |
|**smallestLimit** | [**EstimateLimits**](EstimateLimits.md) | The smallest limit provable at the planned trials; null unless &#x60;ok&#x60;, and for a range (&#x60;gain&#x60;). |  |
|**repeats** | [**EstimateRepeats**](EstimateRepeats.md) | The cases needed at 1 to 10 trials a case; null unless &#x60;ok&#x60;. |  |
|**cost** | [**EstimateCost**](EstimateCost.md) | What the planned run would cost; null unless &#x60;ok&#x60;. |  |



