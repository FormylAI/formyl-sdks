

# ComparisonRefused


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**candidates** | **List&lt;UUID&gt;** | For &#x60;dataset_versions_differ&#x60;, the candidates whose version is not the baseline&#39;s. |  [optional] |
|**runs** | [**List&lt;RefusedRun&gt;**](RefusedRun.md) | 1.58.0. For &#x60;dataset_versions_differ&#x60;, the baseline first, then each candidate whose version is not the baseline&#39;s, each with its dataset, version, case count and &#x60;reasons&#x60;. |  [optional] |
|**limit** | **Long** | The limit, for the limits. |  [optional] |
|**size** | **Long** | For &#x60;comparison_too_large&#x60; and &#x60;too_many_metrics&#x60;, what was asked; for &#x60;case_verdicts&#x60;, the count when the limit was passed, so at least that many. |  [optional] |
|**unit** | [**UnitEnum**](#UnitEnum) | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count. |  [optional] |
|**narrowWith** | [**List&lt;NarrowWithEnum&gt;**](#List&lt;NarrowWithEnum&gt;) | For the limits, the ways to ask for less: fewer &#x60;candidate&#x60;s, only some &#x60;scorer&#x60;s, or &#x60;metrics&#x3D;none&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; asked (1.63.0), never &#x60;metrics&#x3D;none&#x60;, which is a 400 with them: &#x60;too_many_metrics&#x60; then offers none. |  [optional] |
|**scorers** | **List&lt;String&gt;** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorers as sent that are not the runs&#39;. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| DATASET_VERSIONS_DIFFER | &quot;dataset_versions_differ&quot; |
| TOO_MANY_CANDIDATES | &quot;too_many_candidates&quot; |
| COMPARISON_TOO_LARGE | &quot;comparison_too_large&quot; |
| TOO_MANY_METRICS | &quot;too_many_metrics&quot; |
| UNKNOWN_SCORER | &quot;unknown_scorer&quot; |
| SCORER_NOT_COMPARED | &quot;scorer_not_compared&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: UnitEnum

| Name | Value |
|---- | -----|
| TRIAL_VALUES | &quot;trial_values&quot; |
| CASE_VERDICTS | &quot;case_verdicts&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: List&lt;NarrowWithEnum&gt;

| Name | Value |
|---- | -----|
| CANDIDATE | &quot;candidate&quot; |
| SCORER | &quot;scorer&quot; |
| METRICS_NONE | &quot;metrics&#x3D;none&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



