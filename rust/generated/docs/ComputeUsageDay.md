# ComputeUsageDay

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**day** | **chrono::NaiveDate** |  | 
**running_micros** | **i64** |  | 
**shared_micros** | **i64** |  | 
**reported_micros** | **i64** |  | 
**too_long_micros** | **i64** |  | 
**idle_micros** | **i64** |  | 
**calls_settled** | **i64** |  | 
**calls_pending** | Option<**i64**> | The day's model calls (by the UTC day of their start) that the machine will price once their hour is settled (1.52.0); null when not counted. | 
**calls_too_long** | **i64** |  | 
**calls_outside** | **i64** |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


