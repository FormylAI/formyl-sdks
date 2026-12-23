# Formyl.Model.DecisionVerification
1.64.0. Whether the comparison's `Formyl-Signature` checked out when the record was stored: `verified`, served by formyl for these runs and this request at `servedAt`, unchanged (not that it was the latest); `unsigned`, it had no signature (or no comparison); `failed`, its signature didn't match (`reason`).

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**State** | **string** |  | 
**ServedAt** | **DateTimeOffset** | When formyl served the comparison, for &#x60;verified&#x60;; null otherwise. | 
**Reason** | **string** | Why it &#x60;failed&#x60;; null otherwise. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

