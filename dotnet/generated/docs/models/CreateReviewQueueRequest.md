# Formyl.Model.CreateReviewQueueRequest
Either `run`, or both `baseline` and `candidate` (400 otherwise).

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** |  | 
**Scorer** | **Guid** | The human scorer. | 
**Run** | **Guid** | The run whose outputs are reviewed. | [optional] 
**Baseline** | **Guid** | The baseline run of a pairwise queue. | [optional] 
**Candidate** | **Guid** | The candidate run of a pairwise queue. | [optional] 
**Reviewers** | **List&lt;string&gt;** | Clerk user IDs of members, who get its emails; left out, every member does. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

