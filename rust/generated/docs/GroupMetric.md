# GroupMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **String** |  | 
**cases** | **i64** | The group's cases that have the metric in both runs (a ratio's: those both runs have a usable trial of). | 
**baseline** | Option<**f64**> | The baseline's mean, or total for a ratio; null when undefined or too large. | 
**candidate** | Option<**f64**> | The candidate's mean, or total for a ratio; null when undefined or too large. | 
**change** | [**models::PooledEstimate**](PooledEstimate.md) | A plain metric: the mean paired difference (candidate less baseline) in `value`. A ratio: the candidate's total over the baseline's, less 1. `low` and `high` are null without an interval (`reason`). | 
**difference** | Option<[**models::PooledEstimate**](PooledEstimate.md)> | A ratio's candidate total less the baseline's; null for a plain metric. | 
**share** | Option<[**models::GroupShare**](GroupShare.md)> | A ratio's parts in this group as a share of the whole comparison's sums (the group's Σ over all matched cases' Σ), for each run; null for a plain metric and for a ratio too large to total. A part is null unless the whole comparison's sum is above 0 and the share is finite. | 
**level** | Option<**f64**> | The interval's level, 1 − 0.05 / k for this candidate's groups (k: the groups it shows, so candidates of one comparison can differ). Null only when no interval was attempted (`reason` `too_few` or `too_large`); set with the ends null when the attempt left them undefined (`few_denominators`). | 
**reason** | Option<**String**> | Null with an interval. `too_few`: under 10 cases, the values without an interval. `too_large`: values too large to total. A ratio under 10 cases (usable ones: 0, or a zero denominator, included) is `too_few`; with 10 or more it also has `no_denominator` and `few_denominators`, as `MetricPooled.reason`; `no_cases` is never a group's. A plain string, not an enum, so it can gain values. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


