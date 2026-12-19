# Formyl.Model.ComparableRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Run** | [**Run**](Run.md) |  | 
**CaseCount** | **long** | The cases of the run&#39;s dataset version. | 
**Comparable** | **bool** | Whether the run can be compared with the one asked about. | 
**Reasons** | **List&lt;string&gt;** | Empty when &#x60;comparable&#x60;. Else &#x60;other_version&#x60; (another version of the dataset), &#x60;other_dataset&#x60;, &#x60;other_project&#x60; or &#x60;failed&#x60; (the run failed). Plain strings, not an enum: show one you don&#39;t know as it is. | 
**EnvironmentDiffers** | [**List&lt;EnvironmentDifference&gt;**](EnvironmentDifference.md) | 1.59.0. The environment keys that differ from the listed run&#39;s (the baseline), as a comparison&#39;s candidate lists them: formyl&#39;s in their own order, then the team&#39;s by name, each with &#x60;warns&#x60;; an empty list when none differ; null when either run has no valid record, or when the run isn&#39;t &#x60;comparable&#x60;. Absent from an older api. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

