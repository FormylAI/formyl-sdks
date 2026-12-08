# Formyl::ReviewQueue

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **project_id** | **String** |  |  |
| **name** | **String** |  |  |
| **scorer** | [**ReviewQueueScorer**](ReviewQueueScorer.md) |  |  |
| **source** | [**ReviewQueueSource**](ReviewQueueSource.md) |  |  |
| **run_id** | **String** | A run queue&#39;s run. |  |
| **pairing_id** | **String** | A pairwise queue&#39;s pairing (&#x60;getPairing&#x60;). |  |
| **baseline_run_id** | **String** |  |  |
| **candidate_run_id** | **String** |  |  |
| **reviewers** | **Array&lt;String&gt;** | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. |  |
| **counts** | [**ReviewQueueCounts**](ReviewQueueCounts.md) |  |  |
| **created_by** | **String** | Who made it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;. |  |
| **created_at** | **Time** |  |  |
| **archived_at** | **Time** |  |  |

