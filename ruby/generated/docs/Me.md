# Formyl::Me

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **workspace** | [**MeWorkspace**](MeWorkspace.md) |  |  |
| **role** | [**Role**](Role.md) |  |  |
| **user_id** | **String** | The Clerk user, for a session; null for an API key. |  |
| **key** | [**MeKey**](MeKey.md) |  | [optional] |
| **sign_in** | [**MeSignIn**](MeSignIn.md) |  | [optional] |
| **analytics** | **Boolean** | 1.43.0. For a session: whether the console sends its page views and events to formyl&#39;s product analytics (PostHog), with the Clerk user and the workspace&#39;s public ID and nothing else. False until formyl turns analytics on, and always for a workspace formyl&#39;s own checks use. Absent for an API key and a CLI sign-in. | [optional] |

