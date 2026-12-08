# BreakdownCostPerCase

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**direction** | **Direction** |  (enum: lower_is_better) | 
**verdict** | [**models::Verdict**](Verdict.md) |  | 
**baseline** | Option<**f64**> | The baseline's mean over the cases compared. | 
**candidate** | Option<**f64**> | The candidate's mean over the cases compared. | 
**missing** | **i64** | Trials of the matched cases completed `ok` with no linked trace read, both runs together. | 
**unpriced** | **i64** | Traced trials left out of the cost for an unpriced call, both runs together. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


