# DecisionRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**run_id** | **string** | The candidate run it was recorded on. |
**v** | **int** | The record&#39;s format. A client refuses to replay one it doesn&#39;t know. |
**colour** | [**\Formyl\Model\DecisionColour**](DecisionColour.md) |  |
**why** | **string** | As createDecision took it. |
**by** | [**\Formyl\Model\DecisionRecordBy**](DecisionRecordBy.md) |  |
**result** | **array<string,mixed>** | As createDecision took it. |
**error** | [**\Formyl\Model\DecisionError**](DecisionError.md) |  |
**comparison** | [**\Formyl\Model\DecisionComparison**](DecisionComparison.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read, or once stripped. |
**policy** | [**\Formyl\Model\DecisionPolicy**](DecisionPolicy.md) |  |
**inputs** | **array<string,mixed>** | As createDecision took it. |
**pull_request** | [**\Formyl\Model\DecisionPullRequest**](DecisionPullRequest.md) |  |
**baseline_run_id** | **string** | The run it was compared with, in lowercase; null without one, or once stripped. |
**client** | [**\Formyl\Model\DecisionClient**](DecisionClient.md) |  |
**key_id** | **string** | The API key that recorded it; null when a person did. |
**verification** | [**\Formyl\Model\DecisionVerification**](DecisionVerification.md) |  |
**runs** | [**\Formyl\Model\DecisionRuns**](DecisionRuns.md) |  |
**api** | [**\Formyl\Model\DecisionApi**](DecisionApi.md) |  |
**stripped** | **bool** | Whether its baseline run has been deleted since: then its comparison, its baseline and &#x60;runs.baseline&#x60; are null, and what was decided stays. |
**stripped_at** | **\DateTime** | When it was stripped; null when it wasn&#39;t. |
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
