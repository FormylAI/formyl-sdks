

# DecisionRecordSummary

1.64.0. A decision record without its comparison's body or its policy files' text, as listDecisions lists it and createDecision answers it: getDecision answers the rest.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**runId** | **UUID** |  |  |
|**v** | **Long** |  |  |
|**colour** | **DecisionColour** |  |  |
|**why** | **String** |  |  |
|**by** | [**DecisionRecordBy**](DecisionRecordBy.md) |  |  |
|**result** | **Map&lt;String, Object&gt;** |  |  |
|**error** | [**DecisionError**](DecisionError.md) |  |  |
|**comparison** | [**DecisionComparisonSummary**](DecisionComparisonSummary.md) |  |  |
|**policy** | [**DecisionPolicySummary**](DecisionPolicySummary.md) |  |  |
|**inputs** | **Map&lt;String, Object&gt;** |  |  |
|**pullRequest** | [**DecisionPullRequest**](DecisionPullRequest.md) |  |  |
|**baselineRunId** | **UUID** |  |  |
|**client** | [**DecisionClient**](DecisionClient.md) |  |  |
|**keyId** | **UUID** |  |  |
|**verification** | [**DecisionVerification**](DecisionVerification.md) |  |  |
|**runs** | [**DecisionRuns**](DecisionRuns.md) |  |  |
|**api** | [**DecisionApi**](DecisionApi.md) |  |  |
|**stripped** | **Boolean** |  |  |
|**strippedAt** | **OffsetDateTime** |  |  |
|**createdAt** | **OffsetDateTime** |  |  |



