# ComparisonGroup

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**label** | **String** | The value as written (`4`, `true`, `search`), a bin's range (`< 11`, `11 to < 21`, `≥ 21`), or `(not set)`. | 
**value** | Option<[**models::ComparisonGroupValue**](ComparisonGroupValue.md)> |  | 
**range** | Option<[**models::ComparisonGroupRange**](ComparisonGroupRange.md)> |  | 
**cases** | **i64** | The candidate's matched cases in the group. | 
**metrics** | [**Vec<models::GroupMetric>**](GroupMetric.md) | Each output metric both runs carry and each declared ratio, by name; never `agent_error_rate`. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


