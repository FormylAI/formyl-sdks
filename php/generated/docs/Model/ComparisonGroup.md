# ComparisonGroup

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**label** | **string** | The value as written (&#x60;4&#x60;, &#x60;true&#x60;, &#x60;search&#x60;), a bin&#39;s range (&#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60;, &#x60;≥ 21&#x60;), or &#x60;(not set)&#x60;. |
**value** | [**\Formyl\Model\ComparisonGroupValue**](ComparisonGroupValue.md) |  |
**range** | [**\Formyl\Model\ComparisonGroupRange**](ComparisonGroupRange.md) |  |
**cases** | **int** | The candidate&#39;s matched cases in the group. |
**metrics** | [**\Formyl\Model\GroupMetric[]**](GroupMetric.md) | Each output metric both runs carry and each declared ratio, by name; never &#x60;agent_error_rate&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
