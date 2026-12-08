# Pairing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**project_id** | **string** |  |
**status** | **string** | Derived when read, as a comparison&#39;s pairwise &#x60;state&#x60;: &#x60;done&#x60; once every pair has all its judgements (each judge trial in both orders, a verdict or an error each) and neither run is &#x60;running&#x60;; &#x60;judging&#x60; otherwise. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again (the runbook), and a run cut off partway (never finished) until it is finished or deleted. |
**scorer** | [**\Formyl\Model\PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  |
**baseline** | [**\Formyl\Model\PairingRun**](PairingRun.md) |  |
**candidate** | [**\Formyl\Model\PairingRun**](PairingRun.md) |  |
**counts** | [**\Formyl\Model\PairCounts**](PairCounts.md) |  |
**judge_cost** | [**\Formyl\Model\JudgeCost**](JudgeCost.md) |  |
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
