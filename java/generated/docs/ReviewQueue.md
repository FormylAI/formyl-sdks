

# ReviewQueue

1.20.0. A human scorer's review queue over a run (`source` `run`) or over a pairing of two runs.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**projectId** | **UUID** |  |  |
|**name** | **String** |  |  |
|**scorer** | [**ReviewQueueScorer**](ReviewQueueScorer.md) |  |  |
|**source** | [**SourceEnum**](#SourceEnum) |  |  |
|**runId** | **UUID** | A run queue&#39;s run. |  |
|**pairingId** | **UUID** | A pairwise queue&#39;s pairing (&#x60;getPairing&#x60;). |  |
|**baselineRunId** | **UUID** |  |  |
|**candidateRunId** | **UUID** |  |  |
|**reviewers** | **List&lt;String&gt;** | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. |  |
|**counts** | [**ReviewQueueCounts**](ReviewQueueCounts.md) |  |  |
|**createdBy** | **String** | Who made it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;. |  |
|**createdAt** | **OffsetDateTime** |  |  |
|**archivedAt** | **OffsetDateTime** |  |  |



## Enum: SourceEnum

| Name | Value |
|---- | -----|
| RUN | &quot;run&quot; |
| PAIRING | &quot;pairing&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



