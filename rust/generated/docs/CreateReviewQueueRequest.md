# CreateReviewQueueRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **String** |  | 
**scorer** | **uuid::Uuid** | The human scorer. | 
**run** | Option<**uuid::Uuid**> | The run whose outputs are reviewed. | [optional]
**baseline** | Option<**uuid::Uuid**> | The baseline run of a pairwise queue. | [optional]
**candidate** | Option<**uuid::Uuid**> | The candidate run of a pairwise queue. | [optional]
**reviewers** | Option<**Vec<String>**> | Clerk user IDs of members, who get its emails; left out, every member does. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


