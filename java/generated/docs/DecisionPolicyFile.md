

# DecisionPolicyFile

1.64.0. One policy file a decision read, with its text.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**role** | **DecisionPolicyFileRole** |  |  |
|**path** | **String** | The file&#39;s path in the repository. |  |
|**commit** | **String** | The commit it was read at, when known. |  |
|**sha256** | **String** | The SHA-256 of its text (one leading byte order mark dropped, CRLF read as LF), lowercase hex; null when it couldn&#39;t be read. |  |
|**text** | **String** | The file&#39;s text, at most 65,536 bytes of UTF-8 (else 400); null when it couldn&#39;t be read, or the client was asked to leave it out (its SHA-256 kept). |  |
|**error** | **String** | Why it couldn&#39;t be read; null when it was. |  |



