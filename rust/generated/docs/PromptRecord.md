# PromptRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**project_id** | **uuid::Uuid** |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**latest** | [**models::PromptSummaryLatest**](PromptSummaryLatest.md) |  | 
**labels** | [**Vec<models::PromptLabel>**](PromptLabel.md) |  | 
**moves** | [**Vec<models::PromptLabelMove>**](PromptLabelMove.md) | The last 50 moves of its labels, newest first. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


