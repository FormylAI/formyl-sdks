# DecisionPolicy

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**sha256** | **string** | The SHA-256 of the policy as applied (&#x60;parsed&#x60;), or of its error, lowercase hex; null with no policy file. |
**parsed** | **array<string,mixed>** | The policy as applied, parsed (in the GitHub Action, the base commit&#39;s limits and mode with the pull request&#39;s exceptions); null with no policy file, or an error. |
**error** | **array<string,mixed>** | The policy file&#39;s error (&#x60;message&#x60;, &#x60;path&#x60;, &#x60;line&#x60;); null when it had none. |
**files** | [**\Formyl\Model\DecisionPolicyFile[]**](DecisionPolicyFile.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
