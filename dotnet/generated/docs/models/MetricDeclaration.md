# Formyl.Model.MetricDeclaration

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** | Anything else is 400 &#x60;invalid_direction&#x60;. | 
**Unit** | **string** | Shown beside the numbers (&#x60;ms&#x60;, &#x60;reads&#x60;); display only, never converted. 1 to 24 characters, no control character, else 400 &#x60;invalid_unit&#x60;. Absent or null: none. | [optional] 
**Ratio** | [**MetricRatio**](MetricRatio.md) | 1.56.0. Declares the metric a rate of two output metrics, so comparisons answer its totals. Absent keeps the stored ratio; null removes it. Every ratio failure is 400 &#x60;invalid_ratio&#x60; (setMetric&#39;s description has the rules). | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

