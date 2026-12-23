

# DecisionPolicy

1.64.0. The policy a decision applied, and the files it came from (none without a policy file).

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**sha256** | **String** | The SHA-256 of the policy as applied (&#x60;parsed&#x60;), or of its error, lowercase hex; null with no policy file. |  |
|**parsed** | **Map&lt;String, Object&gt;** | The policy as applied, parsed (in the GitHub Action, the base commit&#39;s limits and mode with the pull request&#39;s exceptions); null with no policy file, or an error. |  |
|**error** | **Map&lt;String, Object&gt;** | The policy file&#39;s error (&#x60;message&#x60;, &#x60;path&#x60;, &#x60;line&#x60;); null when it had none. |  |
|**files** | [**List&lt;DecisionPolicyFile&gt;**](DecisionPolicyFile.md) |  |  |



