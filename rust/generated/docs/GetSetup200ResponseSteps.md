# GetSetup200ResponseSteps

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key_made** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**exporter_seen** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When ingest first heard a request with a valid key of the workspace holding the `ingest` scope, accepted or refused (a missing, wrong or forbidden project header too), before any trace is searchable (1.32.0). | [optional]
**first_trace** | Option<**chrono::DateTime<chrono::FixedOffset>**> |  | 
**first_cases** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When the workspace's first case was added, by any path (1.14.0). | [optional]
**first_scorer** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When the workspace's first scorer was made, of any kind; archiving it later changes nothing (1.32.0). | [optional]
**first_evaluation** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When the workspace's first run finished (1.14.0). | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


