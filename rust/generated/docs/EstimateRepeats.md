# EstimateRepeats

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**available** | **bool** |  | 
**reason** | Option<**String**> | Why repeats are unavailable: `single_trial` (fewer than 10 cases with 2 or more usable trials on a side). A string; null when available. | 
**options** | [**Vec<models::EstimateRepeat>**](EstimateRepeat.md) | Trials 1 to 10 a case, each with the cases needed and the cost; empty when unavailable. | 
**repeating_stops_helping_at** | Option<**i64**> | The first trial count past which one more trial cuts the cases needed by less than 10% (10 if none). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


