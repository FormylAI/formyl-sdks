# ProjectMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  |
**direction** | **string** | The project&#39;s declaration: &#x60;higher&#x60;, &#x60;lower&#x60; or &#x60;informational&#x60;; null when there is none. A plain string, not an enum, so it can gain values. |
**unit** | **string** | The declared unit, for display only; null when none. |
**ratio** | [**\Formyl\Model\MetricRatio**](MetricRatio.md) | 1.56.0. The two output metrics this one is a rate of (&#x60;setMetric&#x60;), or null when it isn&#39;t a ratio. Absent from an older api. | [optional]
**source** | **string** | Where a comparison takes the metric&#39;s direction from: &#x60;declared&#x60;, &#x60;name&#x60; (a guess from its name) or &#x60;unset&#x60; (no verdict until one is declared). A plain string, not an enum, as &#x60;MetricComparison.directionSource&#x60;. |
**guessed** | **string** | The direction the name alone gives, &#x60;higher_is_better&#x60; or &#x60;lower_is_better&#x60;, or null when the name isn&#39;t clear (getComparison&#39;s description has the rule). |
**set_by** | **string** | Who declared it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;; null when none. |
**set_at** | **\DateTime** | When it was declared; null when it wasn&#39;t. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
