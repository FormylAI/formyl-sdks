# CreateReviewQueueRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  |
**scorer** | **string** | The human scorer. |
**run** | **string** | The run whose outputs are reviewed. | [optional]
**baseline** | **string** | The baseline run of a pairwise queue. | [optional]
**candidate** | **string** | The candidate run of a pairwise queue. | [optional]
**reviewers** | **string[]** | Clerk user IDs of members, who get its emails; left out, every member does. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
