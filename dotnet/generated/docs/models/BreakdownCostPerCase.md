# Formyl.Model.BreakdownCostPerCase
A case's traced trials' mean cost, in millionths of a dollar.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** |  | 
**Verdict** | [**Verdict**](Verdict.md) |  | 
**Missing** | **long** | Trials of the matched cases completed &#x60;ok&#x60; with no linked trace read, both runs together. | 
**Unpriced** | **long** | Traced trials left out of the cost for an unpriced call, both runs together. | 
**Baseline** | **double** | The baseline&#39;s mean over the cases compared. | 
**Candidate** | **double** | The candidate&#39;s mean over the cases compared. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

