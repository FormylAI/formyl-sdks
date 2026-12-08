

# Verdict

The design's verdict (`@formyl/stats`): `better` or `worse` when the 95% paired-bootstrap interval of the mean difference (candidate minus baseline; 10,000 resamples, seeded) excludes zero and the sign test agrees at 5%, `within_noise` otherwise, `too_few` below 10 cases. With `lower_is_better` a drop is `better`.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**kind** | [**KindEnum**](#KindEnum) |  |  |
|**mean** | **BigDecimal** | The mean difference; null with no cases. |  |
|**low** | **BigDecimal** | The 95% interval&#39;s low end; null with no cases. |  |
|**high** | **BigDecimal** | The 95% interval&#39;s high end; null with no cases. |  |
|**n** | **Long** | The cases compared, unchanged ones included. |  |
|**signTest** | [**VerdictSignTest**](VerdictSignTest.md) |  |  |



## Enum: KindEnum

| Name | Value |
|---- | -----|
| BETTER | &quot;better&quot; |
| WORSE | &quot;worse&quot; |
| WITHIN_NOISE | &quot;within_noise&quot; |
| TOO_FEW | &quot;too_few&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



