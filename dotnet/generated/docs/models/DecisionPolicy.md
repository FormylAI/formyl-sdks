# Formyl.Model.DecisionPolicy
1.64.0. The policy a decision applied, and the files it came from (none without a policy file).

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Files** | [**List&lt;DecisionPolicyFile&gt;**](DecisionPolicyFile.md) |  | 
**Sha256** | **string** | The SHA-256 of the policy as applied (&#x60;parsed&#x60;), or of its error, lowercase hex; null with no policy file. | 
**Parsed** | **Dictionary&lt;string, Object&gt;** | The policy as applied, parsed (in the GitHub Action, the base commit&#39;s limits and mode with the pull request&#39;s exceptions); null with no policy file, or an error. | 
**Error** | **Dictionary&lt;string, Object&gt;** | The policy file&#39;s error (&#x60;message&#x60;, &#x60;path&#x60;, &#x60;line&#x60;); null when it had none. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

