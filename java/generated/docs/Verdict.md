

# Verdict

The design's verdict (`@formyl/stats`): `better` or `worse` when the 95% paired-bootstrap interval of the mean difference (candidate minus baseline; 10,000 resamples, seeded) excludes zero and the sign test agrees at 5% (1.62.0: or the interval at the request's `level` and the sign test at 1 − `level`), `within_noise` otherwise, `too_few` below 10 cases. With `lower_is_better` a drop is `better`. 1.54.0: a `within_noise` verdict says which check held it back in `noiseBecause`.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**mean** | **BigDecimal** | The mean difference; null with no cases. |  |
|**low** | **BigDecimal** | The interval&#39;s low end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. |  |
|**high** | **BigDecimal** | The interval&#39;s high end (95%, or the request&#39;s &#x60;level&#x60;); null with no cases. |  |
|**n** | **Long** | The cases compared, unchanged ones included. |  |
|**signTest** | [**VerdictSignTest**](VerdictSignTest.md) |  |  |
|**noiseBecause** | **List&lt;String&gt;** | 1.54.0. Why a &#x60;within_noise&#x60; verdict isn&#39;t better or worse, never null: &#x60;interval&#x60; (the 95% interval includes zero; an end exactly at zero includes it), &#x60;sign_test&#x60; (p ≥ 0.05, or more changed cases moved against the interval), or both, in that order. Empty for every other kind. Each a string (more values may come). Always answered by 1.54.0; absent from an older api. |  [optional] |
|**limitBound** | [**VerdictLimitBound**](VerdictLimitBound.md) |  |  [optional] |
|**limitBoundBecause** | **String** | 1.61.0. Why a score with a known range has no &#x60;limitBound&#x60;: &#x60;too_many_values&#x60; (more distinct values than its bound can be computed for within the comparison&#39;s time, its own or what the comparison&#39;s other bounds, cheaper ones first, leave of it); &#x60;values_out_of_range&#x60; (1.61.1: a stored trial of a compared case lies outside the scorer&#39;s scale, possible only for scores stored before 1.61.0). At a &#x60;level&#x60; of 0.99 or more (1.62.0), &#x60;too_many_values&#x60; also when the bound would have fewer than 10,000 draws. Null otherwise. Each a string (more values may come). |  [optional] |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| BETTER | &quot;better&quot; |
| WORSE | &quot;worse&quot; |
| WITHIN_NOISE | &quot;within_noise&quot; |
| TOO_FEW | &quot;too_few&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



