# Formyl::DecisionRecord

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **run_id** | **String** | The candidate run it was recorded on. |  |
| **v** | **Integer** | The record&#39;s format. A client refuses to replay one it doesn&#39;t know. |  |
| **colour** | [**DecisionColour**](DecisionColour.md) |  |  |
| **why** | **String** | As createDecision took it. |  |
| **by** | [**DecisionRecordBy**](DecisionRecordBy.md) |  |  |
| **result** | **Hash&lt;String, Object&gt;** | As createDecision took it. |  |
| **error** | [**DecisionError**](DecisionError.md) |  |  |
| **comparison** | [**DecisionComparison**](DecisionComparison.md) | The comparison it was decided on; null for an &#x60;error&#x60; before one was read, or once stripped. |  |
| **policy** | [**DecisionPolicy**](DecisionPolicy.md) |  |  |
| **inputs** | **Hash&lt;String, Object&gt;** | As createDecision took it. |  |
| **pull_request** | [**DecisionPullRequest**](DecisionPullRequest.md) |  |  |
| **baseline_run_id** | **String** | The run it was compared with, in lowercase; null without one, or once stripped. |  |
| **client** | [**DecisionClient**](DecisionClient.md) |  |  |
| **key_id** | **String** | The API key that recorded it; null when a person did. |  |
| **verification** | [**DecisionVerification**](DecisionVerification.md) |  |  |
| **runs** | [**DecisionRuns**](DecisionRuns.md) |  |  |
| **api** | [**DecisionApi**](DecisionApi.md) |  |  |
| **stripped** | **Boolean** | Whether its baseline run has been deleted since: then its comparison, its baseline and &#x60;runs.baseline&#x60; are null, and what was decided stays. |  |
| **stripped_at** | **Time** | When it was stripped; null when it wasn&#39;t. |  |
| **created_at** | **Time** |  |  |

