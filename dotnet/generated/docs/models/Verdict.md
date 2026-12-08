# Formyl.Model.Verdict
The design's verdict (`@formyl/stats`): `better` or `worse` when the 95% paired-bootstrap interval of the mean difference (candidate minus baseline; 10,000 resamples, seeded) excludes zero and the sign test agrees at 5%, `within_noise` otherwise, `too_few` below 10 cases. With `lower_is_better` a drop is `better`.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** |  | 
**N** | **long** | The cases compared, unchanged ones included. | 
**SignTest** | [**VerdictSignTest**](VerdictSignTest.md) |  | 
**Mean** | **double** | The mean difference; null with no cases. | 
**Low** | **double** | The 95% interval&#39;s low end; null with no cases. | 
**High** | **double** | The 95% interval&#39;s high end; null with no cases. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

