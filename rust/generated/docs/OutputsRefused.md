# OutputsRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: unknown_case, trial_out_of_range, duplicate_output, metric_not_finite, outcome_not_finite, idempotency_key_reused, output_complete) | 
**keys** | Option<**Vec<String>**> | For `unknown_case`, the keys the run's version doesn't hold. | [optional]
**trials** | Option<**i64**> | For `trial_out_of_range`, the run's trials. | [optional]
**outputs** | Option<[**Vec<models::OutputsRefusedOutputsInner>**](OutputsRefusedOutputsInner.md)> | The outputs refused; for `metric_not_finite`, with the metric. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


