# Me

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**workspace** | [**\Formyl\Model\MeWorkspace**](MeWorkspace.md) |  |
**role** | [**\Formyl\Model\Role**](Role.md) |  |
**user_id** | **string** | The Clerk user, for a session; null for an API key. |
**key** | [**\Formyl\Model\MeKey**](MeKey.md) |  | [optional]
**sign_in** | [**\Formyl\Model\MeSignIn**](MeSignIn.md) |  | [optional]
**analytics** | **bool** | 1.43.0. For a session: whether the console sends its page views and events to formyl&#39;s product analytics (PostHog), with the Clerk user and the workspace&#39;s public ID and nothing else. False until formyl turns analytics on, and always for a workspace formyl&#39;s own checks use. Absent for an API key and a CLI sign-in. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
