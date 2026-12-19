# MetricPooled

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**numerator** | **string** | The metric the ratio is the sum of. |
**denominator** | **string** | The metric the ratio is the sum over. |
**cases** | **int** | The matched cases used: both runs have a usable trial of them. |
**left_out** | **int** | Trials of the matched cases that weren&#39;t usable, both runs together. |
**baseline** | [**\Formyl\Model\PooledSums**](PooledSums.md) | The baseline&#39;s sums and total; null when &#x60;reason&#x60; is &#x60;too_large&#x60;. |
**candidate** | [**\Formyl\Model\PooledSums**](PooledSums.md) | The candidate&#39;s sums and total; null when &#x60;reason&#x60; is &#x60;too_large&#x60;. |
**change** | [**\Formyl\Model\PooledEstimate**](PooledEstimate.md) | The candidate&#39;s total over the baseline&#39;s, less 1. |
**difference** | [**\Formyl\Model\PooledEstimate**](PooledEstimate.md) | The candidate&#39;s total less the baseline&#39;s. |
**effective_cases** | **float** | The number of equal-denominator cases that would give the same spread, the smaller of the two runs&#39;; never over &#x60;cases&#x60;. Null when it is undefined (&#x60;reason&#x60; says why). |
**reason** | **string** | Null when the totals and intervals are all given. Else why something is missing: &#x60;no_cases&#x60; (no case used), &#x60;no_denominator&#x60; (a run&#39;s denominators sum to 0), &#x60;too_few&#x60; (under 10 cases: the totals, no interval), &#x60;few_denominators&#x60; (a resample left a quantity with a value undefined: a run&#39;s Σd of 0, or for &#x60;change&#x60; a baseline total of 0, as with a rare numerator), &#x60;too_large&#x60; (past the comparison&#39;s case-verdict limit, or values too large to total). A plain string, not an enum, so it can gain values. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
