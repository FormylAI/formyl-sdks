

# CreateReviewQueue422Response


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** |  |  [optional] |
|**reviewers** | **List&lt;String&gt;** |  |  [optional] |
|**names** | **List&lt;String&gt;** |  |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| UNKNOWN_SCORER | &quot;unknown_scorer&quot; |
| NOT_HUMAN_SCORER | &quot;not_human_scorer&quot; |
| PAIRWISE_SCORER | &quot;pairwise_scorer&quot; |
| NOT_PAIRWISE_SCORER | &quot;not_pairwise_scorer&quot; |
| SCORER_ARCHIVED | &quot;scorer_archived&quot; |
| SAME_RUN | &quot;same_run&quot; |
| DATASET_VERSIONS_DIFFER | &quot;dataset_versions_differ&quot; |
| UNKNOWN_REVIEWERS | &quot;unknown_reviewers&quot; |
| LIMIT_QUEUE_ITEMS | &quot;limit_queue_items&quot; |
| LIMIT_REVIEWERS | &quot;limit_reviewers&quot; |
| RUN_RUNNING | &quot;run_running&quot; |
| DUPLICATE_SCORER_NAME | &quot;duplicate_scorer_name&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



