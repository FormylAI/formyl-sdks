# CaseChangesRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **String** |  | 
**scorers** | Option<**Vec<String>**> | For `unknown_scorer` and `scorer_not_compared`, the scorer as sent. | [optional]
**metric** | Option<**String**> | For `unknown_metric` and `metric_not_compared`, the metric asked. | [optional]
**parameter** | Option<**String**> | For `invalid_threshold`, `over` or `under`. | [optional]
**candidates** | Option<**Vec<uuid::Uuid>**> | For `dataset_versions_differ`, as `ComparisonRefused.candidates`. | [optional]
**runs** | Option<[**Vec<models::RefusedRun>**](RefusedRun.md)> | For `dataset_versions_differ`, as `ComparisonRefused.runs`. | [optional]
**limit** | Option<**i64**> | For `comparison_too_large`, the limit. | [optional]
**size** | Option<**i64**> | For `comparison_too_large`, what was asked. | [optional]
**unit** | Option<**String**> | For `comparison_too_large`, what `limit` and `size` count: `trial_values`, or `case_changes_bytes`, the answer's bytes. A plain string, not an enum. | [optional]
**narrow_with** | Option<**Vec<String>**> | For `comparison_too_large`, as `ComparisonRefused.narrowWith`; empty for a metric's cases or the byte budget. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


