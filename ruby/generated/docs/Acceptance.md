# Formyl::Acceptance

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **run_id** | **String** |  |  |
| **why** | [**AcceptanceWhy**](AcceptanceWhy.md) |  |  |
| **by** | [**AcceptanceBy**](AcceptanceBy.md) |  |  |
| **pull_request** | [**AcceptancePullRequest**](AcceptancePullRequest.md) | The pull request and its head commit, when there is one. |  |
| **baseline_run_id** | **String** | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. |  |
| **failures** | [**Array&lt;AcceptanceFailure&gt;**](AcceptanceFailure.md) | What failed and was let pass. |  |
| **key_id** | **String** | The API key that recorded it; null when a person did. |  |
| **created_at** | **Time** |  |  |

