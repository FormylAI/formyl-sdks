# Formyl.Model.ShareComparison
1.63.0. A share past a threshold: per matched case, the share of its `ok` trials with the metric whose values are past it (above for `over`, below for `under`; a value at it isn't), so a case's share lies in [0, 1]. Errored trials carry no metric: neither counted nor past it.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | **string** |  | 
**Side** | **string** |  | 
**Threshold** | **double** | The threshold, in the metric&#39;s own units. | 
**PresentIn** | **string** | Which runs&#39; outputs carry the metric (&#x60;agent_error_rate&#x60;, formyl&#39;s own, and a derived ratio are no output&#39;s: &#x60;neither&#x60;). Only &#x60;both&#x60; is compared. | 
**Missing** | **long** | Trials completed &#x60;ok&#x60; without the metric, in both runs. | 
**Baseline** | **double** | The baseline&#39;s share, the mean of its cases&#39; shares over the cases compared; null with none. | 
**Candidate** | **double** | The candidate&#39;s share, as &#x60;baseline&#x60;; null with none. | 
**Verdict** | [**Verdict**](Verdict.md) | Lower is better (more cases past the threshold is &#x60;worse&#x60;), at &#x60;level&#x60;, with its &#x60;limitBound&#x60; as &#x60;agent_error_rate&#x60;&#39;s. Null unless &#x60;presentIn&#x60; is &#x60;both&#x60;. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

