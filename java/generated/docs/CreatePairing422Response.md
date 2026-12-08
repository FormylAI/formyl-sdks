

# CreatePairing422Response


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** | For &#x60;limit_pairings&#x60;, the pairings judging at once. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| SAME_RUN | &quot;same_run&quot; |
| DATASET_VERSIONS_DIFFER | &quot;dataset_versions_differ&quot; |
| UNKNOWN_SCORER | &quot;unknown_scorer&quot; |
| NOT_PAIRWISE_SCORER | &quot;not_pairwise_scorer&quot; |
| SCORER_ARCHIVED | &quot;scorer_archived&quot; |
| LIMIT_PAIRINGS | &quot;limit_pairings&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



