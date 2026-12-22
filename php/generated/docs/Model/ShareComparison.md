# ShareComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **string** |  |
**side** | **string** |  |
**threshold** | **float** | The threshold, in the metric&#39;s own units. |
**present_in** | **string** | Which runs&#39; outputs carry the metric (&#x60;agent_error_rate&#x60;, formyl&#39;s own, and a derived ratio are no output&#39;s: &#x60;neither&#x60;). Only &#x60;both&#x60; is compared. |
**baseline** | **float** | The baseline&#39;s share, the mean of its cases&#39; shares over the cases compared; null with none. |
**candidate** | **float** | The candidate&#39;s share, as &#x60;baseline&#x60;; null with none. |
**verdict** | [**\Formyl\Model\Verdict**](Verdict.md) | Lower is better (more cases past the threshold is &#x60;worse&#x60;), at &#x60;level&#x60;, with its &#x60;limitBound&#x60; as &#x60;agent_error_rate&#x60;&#39;s. Null unless &#x60;presentIn&#x60; is &#x60;both&#x60;. |
**missing** | **int** | Trials completed &#x60;ok&#x60; without the metric, in both runs. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
