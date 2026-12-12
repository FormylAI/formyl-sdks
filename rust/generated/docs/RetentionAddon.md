# RetentionAddon

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**days** | **i64** | The add-on's days as Stripe now has it (90 or 365); 30 for none. | 
**retention_days** | **i64** | The workspace's retention, in days. A longer one applies to every trace still stored. | 
**retention_floor** | Option<[**models::RetentionFloor**](RetentionFloor.md)> | The floor while it is in force; null otherwise. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


