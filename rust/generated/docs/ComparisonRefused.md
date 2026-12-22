# ComparisonRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: dataset_versions_differ, too_many_candidates, comparison_too_large, too_many_metrics, unknown_scorer, scorer_not_compared) | 
**candidates** | Option<**Vec<uuid::Uuid>**> | For `dataset_versions_differ`, the candidates whose version is not the baseline's. | [optional]
**runs** | Option<[**Vec<models::RefusedRun>**](RefusedRun.md)> | 1.58.0. For `dataset_versions_differ`, the baseline first, then each candidate whose version is not the baseline's, each with its dataset, version, case count and `reasons`. | [optional]
**limit** | Option<**i64**> | The limit, for the limits. | [optional]
**size** | Option<**i64**> | For `comparison_too_large` and `too_many_metrics`, what was asked; for `case_verdicts`, the count when the limit was passed, so at least that many. | [optional]
**unit** | Option<**Unit**> | For `comparison_too_large`, what `limit` and `size` count. (enum: trial_values, case_verdicts) | [optional]
**narrow_with** | Option<**Vec<NarrowWith>**> | For the limits, the ways to ask for less: fewer `candidate`s, only some `scorer`s, or `metrics=none`. With `over` or `under` asked (1.63.0), never `metrics=none`, which is a 400 with them: `too_many_metrics` then offers none. (enum: candidate, scorer, metrics=none) | [optional]
**scorers** | Option<**Vec<String>**> | For `unknown_scorer` and `scorer_not_compared`, the scorers as sent that are not the runs'. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


