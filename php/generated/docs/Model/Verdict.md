# Verdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **string** |  |
**mean** | **float** | The mean difference; null with no cases. |
**low** | **float** | The interval&#39;s low end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. |
**high** | **float** | The interval&#39;s high end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. |
**n** | **int** | The cases compared, unchanged ones included. |
**sign_test** | [**\Formyl\Model\VerdictSignTest**](VerdictSignTest.md) |  |
**noise_because** | **string[]** | 1.54.0. Why a &#x60;within_noise&#x60; verdict isn&#39;t better or worse, never null: &#x60;interval&#x60; (the 95% interval includes zero; an end exactly at zero includes it), &#x60;sign_test&#x60; (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. | [optional]
**limit_bound** | [**\Formyl\Model\VerdictLimitBound**](VerdictLimitBound.md) |  | [optional]
**limit_bound_because** | **string** | 1.61.0. Why a score with a known range has no &#x60;limitBound&#x60;: &#x60;too_many_values&#x60; (more distinct values than its bound can be computed for within the comparison&#39;s time, its own or what the comparison&#39;s other bounds, cheaper ones first, leave of it); &#x60;values_out_of_range&#x60; (1.61.1: a stored trial of a compared case lies outside the scorer&#39;s scale, possible only for scores stored before 1.61.0). At a &#x60;level&#x60; of 0.99 or more (1.62.0), &#x60;too_many_values&#x60; also when the bound would have fewer than 10,000 draws. Null otherwise. Each a string (more values may come). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
