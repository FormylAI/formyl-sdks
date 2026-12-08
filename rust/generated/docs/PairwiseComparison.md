# PairwiseComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scorer** | [**models::PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**pairing_id** | Option<**uuid::Uuid**> | The pairing of the baseline and this candidate by the scorer; null while there is none. | 
**state** | **State** | `not_judged` with no pairing; `judging` while a pair waits for a judgement or either run is still running; `judged` once every pair is in. (enum: not_judged, judging, judged) | 
**verdict** | Option<[**models::Verdict**](Verdict.md)> | Over each judged case's outcome for the candidate (win 1, tie 0, loss -1), as a scorer's; null without a pairing. `better` means the candidate is preferred. | 
**win_rate** | Option<[**models::WinRate**](WinRate.md)> | The verdict's mean and interval rescaled to (x + 1) / 2: the candidate's win rate, a tie counting half, 0.5 no preference; null without a pairing or with no case judged. | 
**counts** | [**models::PairCounts**](PairCounts.md) |  | 
**judge_cost** | Option<[**models::JudgeCost**](JudgeCost.md)> |  | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


