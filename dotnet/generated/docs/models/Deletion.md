# Formyl.Model.Deletion
A deletion of a trace, a project or a workspace, `deleting` until every step is `complete`. The `files` step waits for the compactor, which carries out a deletion only once it is at least 10 minutes old (so nothing still being written can bring it back) and runs every 15 minutes: a deletion stays `deleting` for at least 10 minutes, and usually under 30. A workspace with a Team subscription takes about 15 minutes more, for its final invoice (1.42.0). The `id` is the deletion's own, for `getDeletion`.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Status** | **string** |  | 
**Steps** | [**DeletionSteps**](DeletionSteps.md) |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

