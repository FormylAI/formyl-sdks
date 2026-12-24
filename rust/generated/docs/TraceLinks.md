# TraceLinks

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**linked_through** | Option<**chrono::DateTime<chrono::FixedOffset>**> | Links are complete through at least this time: every trace stored by then is linked. It is the start of the latest linking pass that succeeded, or, for a run finished over an hour ago with no pass left, at least its finish plus an hour. Null before either. A run finished before trace links were made (1.9.0) had no pass and never will: its outputs stay unlinked, and the value is only the time past which no pass comes. | 
**next_pass_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When the next linking pass is due; null when none is. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


