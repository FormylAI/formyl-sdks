# Formyl.Model.WorkspaceUsageLimits

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**MonthlyCeiling** | **long** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. | 
**RetentionDays** | **long** |  | 
**JudgeConcurrency** | **long** | How many judges score at once. | 
**IncludedSpans** | **long** | Spans a period includes (Team&#39;s are billed past them); null where none are counted. | 
**Projects** | **long** | The most projects; null for no limit. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

