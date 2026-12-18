# Formyl.Model.EnvironmentDifference
1.53.0. One environment key that differs between the baseline and a candidate, or is set on one side only. A value is null when that run doesn't set the key. Values compare as text, so \"4096\" and 4096 are equal.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** |  | 
**Warns** | **bool** | True for every team key and for formyl&#39;s &#x60;concurrency&#x60;; false for the other formyl keys. | 
**Baseline** | [**EnvironmentDifferenceBaseline**](EnvironmentDifferenceBaseline.md) |  | 
**Candidate** | [**EnvironmentDifferenceBaseline**](EnvironmentDifferenceBaseline.md) |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

