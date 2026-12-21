# Verdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **Kind** |  (enum: better, worse, within_noise, too_few) | 
**mean** | Option<**f64**> | The mean difference; null with no cases. | 
**low** | Option<**f64**> | The interval's low end (95%, or the request's `level`); null with no cases. | 
**high** | Option<**f64**> | The interval's high end (95%, or the request's `level`); null with no cases. | 
**n** | **i64** | The cases compared, unchanged ones included. | 
**sign_test** | [**models::VerdictSignTest**](VerdictSignTest.md) |  | 
**noise_because** | Option<**Vec<String>**> | 1.54.0. Why a `within_noise` verdict isn't better or worse, never null: `interval` (the 95% interval includes zero; an end exactly at zero includes it), `sign_test` (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. | [optional]
**limit_bound** | Option<[**models::VerdictLimitBound**](VerdictLimitBound.md)> |  | [optional]
**limit_bound_because** | Option<**String**> | 1.61.0. Why a score with a known range has no `limitBound`: `too_many_values` (more distinct values than its bound can be computed for within the comparison's time, its own or what the comparison's other bounds, cheaper ones first, leave of it); `values_out_of_range` (1.61.1: a stored trial of a compared case lies outside the scorer's scale, possible only for scores stored before 1.61.0). At a `level` of 0.99 or more (1.62.0), `too_many_values` also when the bound would have fewer than 10,000 draws. Null otherwise. Each a string (more values may come). | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


