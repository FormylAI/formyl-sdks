# Formyl.Model.GroupMetric
1.56.0. A metric within a group: numbers, never a verdict. A plain metric is each run's mean of its case means over the group's cases that have it in both runs, and the mean paired change (candidate less baseline); a ratio is each run's total and the candidate's change and difference, as `MetricPooled` has them.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**Cases** | **long** | The group&#39;s cases that have the metric in both runs (a ratio&#39;s: those both runs have a usable trial of). | 
**Change** | [**PooledEstimate**](PooledEstimate.md) | A plain metric: the mean paired difference (candidate less baseline) in &#x60;value&#x60;. A ratio: the candidate&#39;s total over the baseline&#39;s, less 1. &#x60;low&#x60; and &#x60;high&#x60; are null without an interval (&#x60;reason&#x60;). | 
**Baseline** | **double** | The baseline&#39;s mean, or total for a ratio; null when undefined or too large. | 
**Candidate** | **double** | The candidate&#39;s mean, or total for a ratio; null when undefined or too large. | 
**Difference** | [**PooledEstimate**](PooledEstimate.md) | A ratio&#39;s candidate total less the baseline&#39;s; null for a plain metric. | 
**Share** | [**GroupShare**](GroupShare.md) | A ratio&#39;s parts in this group as a share of the whole comparison&#39;s sums (the group&#39;s Σ over all matched cases&#39; Σ), for each run; null for a plain metric and for a ratio too large to total. A part is null unless the whole comparison&#39;s sum is above 0 and the share is finite. | 
**Level** | **double** | The interval&#39;s level, 1 − 0.05 / k for this candidate&#39;s groups (k: the groups it shows, so candidates of one comparison can differ). Null only when no interval was attempted (&#x60;reason&#x60; &#x60;too_few&#x60; or &#x60;too_large&#x60;); set with the ends null when the attempt left them undefined (&#x60;few_denominators&#x60;). | 
**Reason** | **string** | Null with an interval. &#x60;too_few&#x60;: under 10 cases, the values without an interval. &#x60;too_large&#x60;: values too large to total. A ratio under 10 cases (usable ones: 0, or a zero denominator, included) is &#x60;too_few&#x60;; with 10 or more it also has &#x60;no_denominator&#x60; and &#x60;few_denominators&#x60;, as &#x60;MetricPooled.reason&#x60;; &#x60;no_cases&#x60; is never a group&#39;s. A plain string, not an enum, so it can gain values. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

