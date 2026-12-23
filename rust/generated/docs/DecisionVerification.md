# DecisionVerification

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **State** |  (enum: verified, unsigned, failed) | 
**served_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When formyl served the comparison, for `verified`; null otherwise. | 
**reason** | Option<**Reason**> | Why it `failed`; null otherwise. (enum: bad_signature, unknown_key, ) | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


