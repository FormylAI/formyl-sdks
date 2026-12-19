# ProjectMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **String** |  | 
**direction** | Option<**String**> | The project's declaration: `higher`, `lower` or `informational`; null when there is none. A plain string, not an enum, so it can gain values. | 
**unit** | Option<**String**> | The declared unit, for display only; null when none. | 
**ratio** | Option<[**models::MetricRatio**](MetricRatio.md)> | 1.56.0. The two output metrics this one is a rate of (`setMetric`), or null when it isn't a ratio. Absent from an older api. | [optional]
**source** | **String** | Where a comparison takes the metric's direction from: `declared`, `name` (a guess from its name) or `unset` (no verdict until one is declared). A plain string, not an enum, as `MetricComparison.directionSource`. | 
**guessed** | Option<**String**> | The direction the name alone gives, `higher_is_better` or `lower_is_better`, or null when the name isn't clear (getComparison's description has the rule). | 
**set_by** | Option<**String**> | Who declared it: a Clerk user ID, or `key:<id>`; null when none. | 
**set_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When it was declared; null when it wasn't. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


