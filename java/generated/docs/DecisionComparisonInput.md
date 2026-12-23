

# DecisionComparisonInput

1.64.0. The comparison a decision was made on, as the client read it. Its body and request must name the record's runs: the body's `baseline.id` the record's `baselineRunId`, its candidate the run.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**text** | **String** | The comparison&#39;s body, exactly as getComparison answered it; null when it was left out (&#x60;leftOut&#x60;, which is then set; it is null exactly when the text is sent). |  |
|**sha256** | **String** | The body&#39;s SHA-256 (of its UTF-8), lowercase hex: kept when its text is left out. |  |
|**request** | **Map&lt;String, List&lt;String&gt;&gt;** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). |  |
|**signature** | **String** | The &#x60;Formyl-Signature&#x60; header getComparison answered with the body, as received; null without one. |  |
|**leftOut** | [**LeftOutEnum**](#LeftOutEnum) | &#x60;too_large&#x60;: the record would have passed 4 MiB with the comparison&#39;s text, so the text was left out and its SHA-256 kept. &#x60;from_record&#x60;: the comparison is the one already recorded on this run against the same baseline with this &#x60;sha256&#x60;; its text isn&#39;t sent again. Null when it is there. |  |



## Enum: LeftOutEnum

| Name | Value |
|---- | -----|
| TOO_LARGE | &quot;too_large&quot; |
| FROM_RECORD | &quot;from_record&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



