# Formyl.Model.MeSignIn
1.34.0. The caller's own CLI sign-in, when the caller is one; absent otherwise.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**Prefix** | **string** | &#x60;fmlu_&#x60; and the token&#39;s first 4 characters. | 
**ExpiresAt** | **DateTimeOffset** | 90 days after the sign-in; it ends sooner after 30 days unused. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

