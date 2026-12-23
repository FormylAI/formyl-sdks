# DecisionRecordInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**v** | **int** | The record&#39;s format: 1 (any other is 400). |
**colour** | [**\Formyl\Model\DecisionColour**](DecisionColour.md) |  |
**why** | **string** | Why it is that colour: &#x60;passed&#x60;, &#x60;no_baseline&#x60;, &#x60;accepted&#x60;, &#x60;exception&#x60;, &#x60;warn_mode&#x60;, &#x60;failed&#x60;, &#x60;policy_error&#x60; or &#x60;not_provable&#x60;; for an &#x60;error&#x60;, its step. A documented string, not an enum. |
**by** | [**\Formyl\Model\DecisionRecordInputBy**](DecisionRecordInputBy.md) |  |
**result** | **array<string,mixed>** | The decision as the client&#39;s rules made it: its colour, &#x60;why&#x60;, gate, limits, failures, what exceptions let pass, expired and unused exceptions, &#x60;acceptedBy&#x60;, the policy&#39;s error and path, and its notes, with their text. Null for an &#x60;error&#x60;. |
**error** | [**\Formyl\Model\DecisionError**](DecisionError.md) | Where the check ended, for an &#x60;error&#x60;; null otherwise. |
**comparison** | [**\Formyl\Model\DecisionComparisonInput**](DecisionComparisonInput.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read. |
**policy** | [**\Formyl\Model\DecisionPolicy**](DecisionPolicy.md) |  |
**inputs** | **array<string,mixed>** | What else the decision was made on, so it can be made again: the scorers named, the missing scores, the day exceptions were dated by, a sequential run&#39;s look and why it stopped, and the like. Null for an &#x60;error&#x60;. |
**pull_request** | [**\Formyl\Model\DecisionPullRequest**](DecisionPullRequest.md) | The pull request and its commits, when there is one. |
**baseline_run_id** | **string** | The run it was compared with, if any; a run of the workspace&#39;s. Kept, and answered, in lowercase. |
**client** | [**\Formyl\Model\DecisionClient**](DecisionClient.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
