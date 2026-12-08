# EmailChoices

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**choices** | [**Vec<models::EmailChoice>**](EmailChoice.md) | Every kind, in a fixed order. | 
**suppressed** | Option<**bool**> | Whether the member's address can't be reached (it bounced, was complained of, or Resend refuses it): no email goes to it. Null when formyl can't tell now (Clerk didn't answer, or the member has no verified address). | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


