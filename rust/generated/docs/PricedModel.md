# PricedModel

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**model** | **String** |  | 
**aliases** | **Vec<String>** | Other names a call of it is priced by, as its price in force lists them (at most 20). | 
**source** | **Source** | Whose price a call of it starting now is priced by, by the prices rule: `workspace` when it is one of the workspace's own (its own price of the model, or of another model that names it as an alias), else `builtin`. (enum: workspace, builtin) | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


