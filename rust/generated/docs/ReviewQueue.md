# ReviewQueue

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**project_id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**scorer** | [**models::ReviewQueueScorer**](ReviewQueueScorer.md) |  | 
**source** | **Source** |  (enum: run, pairing) | 
**run_id** | Option<**uuid::Uuid**> | A run queue's run. | 
**pairing_id** | Option<**uuid::Uuid**> | A pairwise queue's pairing (`getPairing`). | 
**baseline_run_id** | Option<**uuid::Uuid**> |  | 
**candidate_run_id** | Option<**uuid::Uuid**> |  | 
**reviewers** | Option<**Vec<String>**> | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. | 
**counts** | [**models::ReviewQueueCounts**](ReviewQueueCounts.md) |  | 
**created_by** | Option<**String**> | Who made it: a Clerk user ID, or `key:<id>`. | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**archived_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


