# ScoresRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: unknown_scorer, scorer_not_uploadable, value_type, value_not_finite, value_out_of_scale, label_too_long, duplicate_score, unknown_case, trial_out_of_range, output_not_complete, idempotency_key_reused, score_exists) | 
**scorers** | Option<**Vec<String>**> | For `unknown_scorer`, the scorers as sent that are not the run's; for `scorer_not_uploadable`, their names. | [optional]
**keys** | Option<**Vec<String>**> | For `unknown_case`, the keys the run's version doesn't hold. | [optional]
**trials** | Option<**i64**> | For `trial_out_of_range`, the run's trials. | [optional]
**limit** | Option<**i64**> | For `label_too_long`, the characters a label may have. | [optional]
**outputs** | Option<[**Vec<models::OutputPair>**](OutputPair.md)> | For `output_not_complete`, the outputs not completed. | [optional]
**scores** | Option<[**Vec<models::ScoreNamed>**](ScoreNamed.md)> | The scores refused, each by its scorer's name; for `value_type`, with the scorer's `valueType`; for `value_out_of_scale`, with its `scale`. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


