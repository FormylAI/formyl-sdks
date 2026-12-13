# Formyl.Model.Me

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Workspace** | [**MeWorkspace**](MeWorkspace.md) |  | 
**Role** | **Role** |  | 
**UserId** | **string** | The Clerk user, for a session; null for an API key. | 
**Key** | [**MeKey**](MeKey.md) |  | [optional] 
**SignIn** | [**MeSignIn**](MeSignIn.md) |  | [optional] 
**Analytics** | **bool** | 1.43.0. For a session: whether the console sends its page views and events to formyl&#39;s product analytics (PostHog), with the Clerk user and the workspace&#39;s public ID and nothing else. False until formyl turns analytics on, and always for a workspace formyl&#39;s own checks use. Absent for an API key and a CLI sign-in. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

