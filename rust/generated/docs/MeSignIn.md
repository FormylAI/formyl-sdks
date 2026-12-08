# MeSignIn

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **uuid::Uuid** |  | 
**prefix** | **String** | `fmlu_` and the token's first 4 characters. | 
**expires_at** | **chrono::DateTime<chrono::FixedOffset>** | 90 days after the sign-in; it ends sooner after 30 days unused. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


