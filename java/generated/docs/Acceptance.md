

# Acceptance

1.38.0. A result of the run that passed without being proven, and why: what `createAcceptance` recorded.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**runId** | **UUID** |  |  |
|**why** | **AcceptanceWhy** |  |  |
|**by** | [**AcceptanceBy**](AcceptanceBy.md) |  |  |
|**pullRequest** | [**AcceptancePullRequest**](AcceptancePullRequest.md) | The pull request and its head commit, when there is one. |  |
|**baselineRunId** | **UUID** | The run it was compared with, if any, in lowercase. The baseline run may since have been deleted. |  |
|**failures** | [**List&lt;AcceptanceFailure&gt;**](AcceptanceFailure.md) | What failed and was let pass. |  |
|**keyId** | **UUID** | The API key that recorded it; null when a person did. |  |
|**createdAt** | **OffsetDateTime** |  |  |



