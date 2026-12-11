# WorkspaceUsageLimits

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**included_spans** | **int** | Spans a period includes (Team&#39;s are billed past them); null where none are counted. |
**monthly_ceiling** | **int** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. |
**projects** | **int** | The most projects; null for no limit. |
**retention_days** | **int** |  |
**judge_concurrency** | **int** | How many judges score at once. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
