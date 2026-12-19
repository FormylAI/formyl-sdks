# MetricPooled

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**numerator** | **String** | The metric the ratio is the sum of. | 
**denominator** | **String** | The metric the ratio is the sum over. | 
**cases** | **i64** | The matched cases used: both runs have a usable trial of them. | 
**left_out** | **i64** | Trials of the matched cases that weren't usable, both runs together. | 
**baseline** | Option<[**models::PooledSums**](PooledSums.md)> | The baseline's sums and total; null when `reason` is `too_large`. | 
**candidate** | Option<[**models::PooledSums**](PooledSums.md)> | The candidate's sums and total; null when `reason` is `too_large`. | 
**change** | [**models::PooledEstimate**](PooledEstimate.md) | The candidate's total over the baseline's, less 1. | 
**difference** | [**models::PooledEstimate**](PooledEstimate.md) | The candidate's total less the baseline's. | 
**effective_cases** | Option<**f64**> | The number of equal-denominator cases that would give the same spread, the smaller of the two runs'; never over `cases`. Null when it is undefined (`reason` says why). | 
**reason** | Option<**String**> | Null when the totals and intervals are all given. Else why something is missing: `no_cases` (no case used), `no_denominator` (a run's denominators sum to 0), `too_few` (under 10 cases: the totals, no interval), `few_denominators` (a resample left a quantity with a value undefined: a run's Σd of 0, or for `change` a baseline total of 0, as with a rare numerator), `too_large` (past the comparison's case-verdict limit, or values too large to total). A plain string, not an enum, so it can gain values. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


