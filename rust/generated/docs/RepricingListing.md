# RepricingListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**truncated** | **bool** | More repricings than the answer holds (200, pending first). | 
**builtin_pending** | Option<**i64**> | 1.30.0. The workspace's `builtin` repricings pending, which aren't listed: a client showing the list may read it again until none is, so one that finishes having changed spans shows. 0 for a key limited to a project. Absent from an older api. | [optional]
**repricings** | [**Vec<models::Repricing>**](Repricing.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


