# Pairing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**project_id** | **uuid::Uuid** |  | 
**status** | **Status** | Derived when read, as a comparison's pairwise `state`: `done` once every pair has all its judgements (each judge trial in both orders, a verdict or an error each) and neither run is `running`; `judging` otherwise. A pair whose jobs formyl gave up sending keeps it `judging` until they are sent again (the runbook), and a run cut off partway (never finished) until it is finished or deleted. (enum: judging, done) | 
**scorer** | [**models::PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**baseline** | [**models::PairingRun**](PairingRun.md) |  | 
**candidate** | [**models::PairingRun**](PairingRun.md) |  | 
**counts** | [**models::PairCounts**](PairCounts.md) |  | 
**judge_cost** | [**models::JudgeCost**](JudgeCost.md) |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


