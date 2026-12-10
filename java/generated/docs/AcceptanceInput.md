

# AcceptanceInput

1.38.0. An acceptance, as `createAcceptance` takes it. `by`, `pullRequest` and `baselineRunId` left out are null.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**why** | **AcceptanceWhy** |  |  |
|**by** | [**AcceptanceInputBy**](AcceptanceInputBy.md) |  |  [optional] |
|**pullRequest** | [**AcceptancePullRequest**](AcceptancePullRequest.md) |  |  [optional] |
|**baselineRunId** | **UUID** | Kept, and answered, in lowercase. |  [optional] |
|**failures** | [**List&lt;AcceptanceFailure&gt;**](AcceptanceFailure.md) |  |  |



