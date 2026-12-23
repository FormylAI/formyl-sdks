

# DecisionComparison

1.64.0. The comparison a recorded decision was made on: its body as stored, without each candidate's `breakdown` (its cost and time, which were never judged), and the SHA-256 of the whole body as it was read.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**body** | **Map&lt;String, Object&gt;** | The comparison as getComparison answered it (a &#x60;Comparison&#x60;), each candidate&#39;s &#x60;breakdown&#x60; left out; null when the client left its text out (&#x60;leftOut&#x60;). |  |
|**sha256** | **String** | The SHA-256 of the whole body as the client read it, &#x60;breakdown&#x60; included, lowercase hex. |  |
|**request** | **Map&lt;String, List&lt;String&gt;&gt;** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). |  |
|**signature** | **String** | The &#x60;Formyl-Signature&#x60; header the body came with, as the client sent it; for &#x60;from_record&#x60;, the signature of the record that lent the comparison, or null when none did. Null without one. |  |
|**leftOut** | [**LeftOutEnum**](#LeftOutEnum) | &#x60;too_large&#x60; when the client left the comparison&#39;s text out; &#x60;from_record&#x60; when the comparison is the one already recorded on this run with this &#x60;sha256&#x60;, its text not sent again (its body is that record&#39;s, or null when there was none); null otherwise. |  |



## Enum: LeftOutEnum

| Name | Value |
|---- | -----|
| TOO_LARGE | &quot;too_large&quot; |
| FROM_RECORD | &quot;from_record&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



