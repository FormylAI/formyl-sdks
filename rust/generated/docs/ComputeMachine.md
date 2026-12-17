# ComputeMachine

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**name** | **String** |  | 
**models** | [**Vec<models::ComputeModel>**](ComputeModel.md) |  | 
**created_at** | **chrono::DateTime<chrono::FixedOffset>** |  | 
**periods** | [**Vec<models::ComputePeriod>**](ComputePeriod.md) | Its last 100 periods, newest first. | 
**more_periods** | **bool** | It has older periods than those listed (listComputePeriods). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


