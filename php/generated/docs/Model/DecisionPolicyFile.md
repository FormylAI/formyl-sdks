# DecisionPolicyFile

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**role** | [**\Formyl\Model\DecisionPolicyFileRole**](DecisionPolicyFileRole.md) |  |
**path** | **string** | The file&#39;s path in the repository. |
**commit** | **string** | The commit it was read at, when known. |
**sha256** | **string** | The SHA-256 of its text (one leading byte order mark dropped, CRLF read as LF), lowercase hex; null when it couldn&#39;t be read. |
**text** | **string** | The file&#39;s text, at most 65,536 bytes of UTF-8 (else 400); null when it couldn&#39;t be read, or the client was asked to leave it out (its SHA-256 kept). |
**error** | **string** | Why it couldn&#39;t be read; null when it was. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
