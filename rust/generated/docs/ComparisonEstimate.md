# ComparisonEstimate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**target** | [**models::ComparisonEstimateTarget**](ComparisonEstimateTarget.md) |  | 
**pilot** | [**models::ComparisonEstimatePilot**](ComparisonEstimatePilot.md) |  | 
**assumed** | [**models::ComparisonEstimateAssumed**](ComparisonEstimateAssumed.md) |  | 
**status** | **String** | `ok`, `not_comparable`, `too_few_cases`, `no_spread` or `effect_beyond_limit` (m ≤ 0, or a margin so small no countable size proves it; see the operation). A string, so later values don't break a client: treat one you don't know as no estimate. | 
**provable** | Option<**bool**> | 1.61.0. Whether a run of the target can prove the limit: true for a target with a known range, whose cases needed plan for its limit bound; false for one with no known range (or a pilot case score outside it), whose `casesNeeded` are the cases for its 95% interval to fit, which passes it gray. Absent from an older api: read that as true. | [optional]
**cases_needed** | Option<[**models::EstimateCases**](EstimateCases.md)> | The cases a run needs at the planned trials; null unless `ok`. | 
**smallest_limit** | Option<[**models::EstimateLimits**](EstimateLimits.md)> | The smallest limit provable at the planned trials; null unless `ok`, and for a range (`gain`). | 
**repeats** | Option<[**models::EstimateRepeats**](EstimateRepeats.md)> | The cases needed at 1 to 10 trials a case; null unless `ok`. | 
**cost** | Option<[**models::EstimateCost**](EstimateCost.md)> | What the planned run would cost; null unless `ok`. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


