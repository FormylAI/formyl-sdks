# ShareComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**metric** | **String** |  | 
**side** | **Side** |  (enum: over, under) | 
**threshold** | **f64** | The threshold, in the metric's own units. | 
**present_in** | **PresentIn** | Which runs' outputs carry the metric (`agent_error_rate`, formyl's own, and a derived ratio are no output's: `neither`). Only `both` is compared. (enum: both, baseline, candidate, neither) | 
**baseline** | Option<**f64**> | The baseline's share, the mean of its cases' shares over the cases compared; null with none. | 
**candidate** | Option<**f64**> | The candidate's share, as `baseline`; null with none. | 
**verdict** | Option<[**models::Verdict**](Verdict.md)> | Lower is better (more cases past the threshold is `worse`), at `level`, with its `limitBound` as `agent_error_rate`'s. Null unless `presentIn` is `both`. | 
**missing** | **i64** | Trials completed `ok` without the metric, in both runs. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


