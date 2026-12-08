# Formyl::CreateReviewQueueRequest

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **name** | **String** |  |  |
| **scorer** | **String** | The human scorer. |  |
| **run** | **String** | The run whose outputs are reviewed. | [optional] |
| **baseline** | **String** | The baseline run of a pairwise queue. | [optional] |
| **candidate** | **String** | The candidate run of a pairwise queue. | [optional] |
| **reviewers** | **Array&lt;String&gt;** | Clerk user IDs of members, who get its emails; left out, every member does. | [optional] |

