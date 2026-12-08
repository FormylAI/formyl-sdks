

# CreateReviewQueueRequest

Either `run`, or both `baseline` and `candidate` (400 otherwise).

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**name** | **String** |  |  |
|**scorer** | **UUID** | The human scorer. |  |
|**run** | **UUID** | The run whose outputs are reviewed. |  [optional] |
|**baseline** | **UUID** | The baseline run of a pairwise queue. |  [optional] |
|**candidate** | **UUID** | The candidate run of a pairwise queue. |  [optional] |
|**reviewers** | **List&lt;String&gt;** | Clerk user IDs of members, who get its emails; left out, every member does. |  [optional] |



