# Formyl.Model.RunIdentity
1.64.0. A run as it was when a decision was recorded, filled in by the api: its name, git commit and branch, dataset version, and scorers.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Name** | **string** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**Dataset** | [**RunDataset**](RunDataset.md) |  | 
**Scorers** | [**List&lt;RunIdentityScorersInner&gt;**](RunIdentityScorersInner.md) |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

