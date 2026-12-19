# Formyl.Model.RefusedRun
1.58.0. A run named by a refused comparison, with its dataset version and why it can't be compared.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Name** | **string** |  | 
**Dataset** | [**RefusedRunDataset**](RefusedRunDataset.md) |  | 
**Reasons** | **List&lt;string&gt;** | Empty for the baseline. Else &#x60;other_version&#x60;, &#x60;other_dataset&#x60; or &#x60;other_project&#x60;. Plain strings, not an enum: show one you don&#39;t know as it is. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

