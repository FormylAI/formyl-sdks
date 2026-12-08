# ReviewQueue

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**project_id** | **string** |  |
**name** | **string** |  |
**scorer** | [**\Formyl\Model\ReviewQueueScorer**](ReviewQueueScorer.md) |  |
**source** | **string** |  |
**run_id** | **string** | A run queue&#39;s run. |
**pairing_id** | **string** | A pairwise queue&#39;s pairing (&#x60;getPairing&#x60;). |
**baseline_run_id** | **string** |  |
**candidate_run_id** | **string** |  |
**reviewers** | **string[]** | The members chosen to get its emails (Clerk user IDs), sorted; null when every member does. Any member may review it either way. |
**counts** | [**\Formyl\Model\ReviewQueueCounts**](ReviewQueueCounts.md) |  |
**created_by** | **string** | Who made it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;. |
**created_at** | **\DateTime** |  |
**archived_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
