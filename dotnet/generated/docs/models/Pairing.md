# Formyl.Model.Pairing
1.19.0. A pairwise judge's judgement of `candidate` against `baseline`, two runs of one dataset version of the project, case by case.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**ProjectId** | **Guid** |  | 
**Status** | **string** | Derived when read, as a comparison&#39;s pairwise &#x60;state&#x60;: &#x60;done&#x60; once every pair has all its judgements (each judge trial in both orders, a verdict or an error each) and neither run is &#x60;running&#x60;; &#x60;judging&#x60; otherwise. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again (the runbook), and a run cut off partway (never finished) until it is finished or deleted. | 
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**Baseline** | [**PairingRun**](PairingRun.md) |  | 
**Candidate** | [**PairingRun**](PairingRun.md) |  | 
**Counts** | [**PairCounts**](PairCounts.md) |  | 
**JudgeCost** | [**JudgeCost**](JudgeCost.md) |  | 
**CreatedAt** | **DateTimeOffset** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

