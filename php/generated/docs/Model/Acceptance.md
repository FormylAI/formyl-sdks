# Acceptance

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**run_id** | **string** |  |
**why** | [**\Formyl\Model\AcceptanceWhy**](AcceptanceWhy.md) |  |
**by** | [**\Formyl\Model\AcceptanceBy**](AcceptanceBy.md) |  |
**pull_request** | [**\Formyl\Model\AcceptancePullRequest**](AcceptancePullRequest.md) | The pull request and its head commit, when there is one. |
**baseline_run_id** | **string** | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. |
**failures** | [**\Formyl\Model\AcceptanceFailure[]**](AcceptanceFailure.md) | What failed and was let pass. |
**key_id** | **string** | The API key that recorded it; null when a person did. |
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
