# Formyl.Model.TraceLinks
1.66.0. How far a run's outputs are linked to their traces. A linking pass runs at the run's finish, 5 minutes and an hour later, and 5 minutes and (at least) an hour after outputs are completed. Every 1.66.0 api answers it; absent from an older api, which a client reads as unknown.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**LinkedThrough** | **DateTimeOffset** | Links are complete through at least this time: every trace stored by then is linked. It is the start of the latest linking pass that succeeded, or, for a run finished over an hour ago with no pass left, at least its finish plus an hour. Null before either. A run finished before trace links were made (1.9.0) had no pass and never will: its outputs stay unlinked, and the value is only the time past which no pass comes. | 
**NextPassAt** | **DateTimeOffset** | When the next linking pass is due; null when none is. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

