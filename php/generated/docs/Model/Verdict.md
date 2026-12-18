# Verdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **string** |  |
**mean** | **float** | The mean difference; null with no cases. |
**low** | **float** | The 95% interval&#39;s low end; null with no cases. |
**high** | **float** | The 95% interval&#39;s high end; null with no cases. |
**n** | **int** | The cases compared, unchanged ones included. |
**sign_test** | [**\Formyl\Model\VerdictSignTest**](VerdictSignTest.md) |  |
**noise_because** | **string[]** | 1.54.0. Why a &#x60;within_noise&#x60; verdict isn&#39;t better or worse, never null: &#x60;interval&#x60; (the 95% interval includes zero; an end exactly at zero includes it), &#x60;sign_test&#x60; (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
