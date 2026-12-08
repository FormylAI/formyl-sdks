# Formyl.Model.RepricingListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Truncated** | **bool** | More repricings than the answer holds (200, pending first). | 
**Repricings** | [**List&lt;Repricing&gt;**](Repricing.md) |  | 
**BuiltinPending** | **long** | 1.30.0. The workspace&#39;s &#x60;builtin&#x60; repricings pending, which aren&#39;t listed: a client showing the list may read it again until none is, so one that finishes having changed spans shows. 0 for a key limited to a project. Absent from an older api. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

