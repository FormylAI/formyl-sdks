# Formyl.Model.DecisionPolicyFile
1.64.0. One policy file a decision read, with its text.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Role** | **DecisionPolicyFileRole** |  | 
**Path** | **string** | The file&#39;s path in the repository. | 
**Commit** | **string** | The commit it was read at, when known. | 
**Sha256** | **string** | The SHA-256 of its text (one leading byte order mark dropped, CRLF read as LF), lowercase hex; null when it couldn&#39;t be read. | 
**Text** | **string** | The file&#39;s text, at most 65,536 bytes of UTF-8 (else 400); null when it couldn&#39;t be read, or the client was asked to leave it out (its SHA-256 kept). | 
**Error** | **string** | Why it couldn&#39;t be read; null when it was. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

