# WorkspaceUsageLimits

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**included_spans** | Option<**i64**> | Spans a period includes (Team's are billed past them); null where none are counted. | 
**monthly_ceiling** | **i64** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. | 
**projects** | Option<**i64**> | The most projects; null for no limit. | 
**retention_days** | **i64** |  | 
**judge_concurrency** | **i64** | How many judges score at once. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


