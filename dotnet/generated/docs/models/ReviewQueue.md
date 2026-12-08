# Formyl.Model.ReviewQueue
1.20.0. A human scorer's review queue over a run (`source` `run`) or over a pairing of two runs.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**ProjectId** | **Guid** |  | 
**Name** | **string** |  | 
**Scorer** | [**ReviewQueueScorer**](ReviewQueueScorer.md) |  | 
**Source** | **string** |  | 
**Counts** | [**ReviewQueueCounts**](ReviewQueueCounts.md) |  | 
**CreatedAt** | **DateTimeOffset** |  | 
**RunId** | **Guid** | A run queue&#39;s run. | 
**PairingId** | **Guid** | A pairwise queue&#39;s pairing (&#x60;getPairing&#x60;). | 
**BaselineRunId** | **Guid** |  | 
**CandidateRunId** | **Guid** |  | 
**Reviewers** | **List&lt;string&gt;** | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. | 
**CreatedBy** | **string** | Who made it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;. | 
**ArchivedAt** | **DateTimeOffset** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

