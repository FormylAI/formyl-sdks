# ScoreLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: reason_too_large, too_many_scores_in_request, request_too_large) | 
**limit** | **i64** | The limit: bytes for a reason or a body; scores otherwise. | 
**scores** | Option<[**Vec<models::ScoreNamed>**](ScoreNamed.md)> | For `reason_too_large`, the scores over it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


