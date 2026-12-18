# Formyl::Verdict

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **kind** | [**VerdictKind**](VerdictKind.md) |  |  |
| **mean** | **Float** | The mean difference; null with no cases. |  |
| **low** | **Float** | The 95% interval&#39;s low end; null with no cases. |  |
| **high** | **Float** | The 95% interval&#39;s high end; null with no cases. |  |
| **n** | **Integer** | The cases compared, unchanged ones included. |  |
| **sign_test** | [**VerdictSignTest**](VerdictSignTest.md) |  |  |
| **noise_because** | **Array&lt;String&gt;** | 1.54.0. Why a &#x60;within_noise&#x60; verdict isn&#39;t better or worse, never null: &#x60;interval&#x60; (the 95% interval includes zero; an end exactly at zero includes it), &#x60;sign_test&#x60; (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. | [optional] |

