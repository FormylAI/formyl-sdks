# PromptLabel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**label** | **String** |  | 
**version** | **i64** | The number of the version it points at. | 
**version_id** | **uuid::Uuid** |  | 
**moved_at** | **chrono::DateTime<chrono::FixedOffset>** | When it was set to this version. | 
**published_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When the prompts service took this pointer; null until it has. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


