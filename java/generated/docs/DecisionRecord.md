

# DecisionRecord

1.64.0. A decision record, whole: what createDecision took (the comparison's body stored parsed, without each candidate's `breakdown`), and what the api added.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**runId** | **UUID** | The candidate run it was recorded on. |  |
|**v** | **Long** | The record&#39;s format. A client refuses to replay one it doesn&#39;t know. |  |
|**colour** | **DecisionColour** |  |  |
|**why** | **String** | As createDecision took it. |  |
|**by** | [**DecisionRecordBy**](DecisionRecordBy.md) |  |  |
|**result** | **Map&lt;String, Object&gt;** | As createDecision took it. |  |
|**error** | [**DecisionError**](DecisionError.md) |  |  |
|**comparison** | [**DecisionComparison**](DecisionComparison.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read, or once stripped. |  |
|**policy** | [**DecisionPolicy**](DecisionPolicy.md) |  |  |
|**inputs** | **Map&lt;String, Object&gt;** | As createDecision took it. |  |
|**pullRequest** | [**DecisionPullRequest**](DecisionPullRequest.md) |  |  |
|**baselineRunId** | **UUID** | The run it was compared with, in lowercase; null without one, or once stripped. |  |
|**client** | [**DecisionClient**](DecisionClient.md) |  |  |
|**keyId** | **UUID** | The API key that recorded it; null when a person did. |  |
|**verification** | [**DecisionVerification**](DecisionVerification.md) |  |  |
|**runs** | [**DecisionRuns**](DecisionRuns.md) |  |  |
|**api** | [**DecisionApi**](DecisionApi.md) |  |  |
|**stripped** | **Boolean** | Whether its baseline run has been deleted since: then its comparison, its baseline and &#x60;runs.baseline&#x60; are null, and what was decided stays. |  |
|**strippedAt** | **OffsetDateTime** | When it was stripped; null when it wasn&#39;t. |  |
|**createdAt** | **OffsetDateTime** |  |  |



