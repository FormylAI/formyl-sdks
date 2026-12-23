# DecisionPolicyFile

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**role** | [**models::DecisionPolicyFileRole**](DecisionPolicyFileRole.md) |  | 
**path** | **String** | The file's path in the repository. | 
**commit** | Option<**String**> | The commit it was read at, when known. | 
**sha256** | Option<**String**> | The SHA-256 of its text (one leading byte order mark dropped, CRLF read as LF), lowercase hex; null when it couldn't be read. | 
**text** | Option<**String**> | The file's text, at most 65,536 bytes of UTF-8 (else 400); null when it couldn't be read, or the client was asked to leave it out (its SHA-256 kept). | 
**error** | Option<**String**> | Why it couldn't be read; null when it was. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


