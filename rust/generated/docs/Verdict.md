# Verdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **Kind** |  (enum: better, worse, within_noise, too_few) | 
**mean** | Option<**f64**> | The mean difference; null with no cases. | 
**low** | Option<**f64**> | The 95% interval's low end; null with no cases. | 
**high** | Option<**f64**> | The 95% interval's high end; null with no cases. | 
**n** | **i64** | The cases compared, unchanged ones included. | 
**sign_test** | [**models::VerdictSignTest**](VerdictSignTest.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


