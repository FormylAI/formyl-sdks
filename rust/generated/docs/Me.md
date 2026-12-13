# Me

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**workspace** | [**models::MeWorkspace**](MeWorkspace.md) |  | 
**role** | [**models::Role**](Role.md) |  | 
**user_id** | Option<**String**> | The Clerk user, for a session; null for an API key. | 
**key** | Option<[**models::MeKey**](MeKey.md)> |  | [optional]
**sign_in** | Option<[**models::MeSignIn**](MeSignIn.md)> |  | [optional]
**analytics** | Option<**bool**> | 1.43.0. For a session: whether the console sends its page views and events to formyl's product analytics (PostHog), with the Clerk user and the workspace's public ID and nothing else. False until formyl turns analytics on, and always for a workspace formyl's own checks use. Absent for an API key and a CLI sign-in. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


