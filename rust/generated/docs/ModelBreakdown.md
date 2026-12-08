# ModelBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | Option<**String**> |  | 
**model** | Option<**String**> |  | 
**present_in** | [**models::PresentIn**](PresentIn.md) |  | 
**baseline** | [**models::ModelTotals**](ModelTotals.md) |  | 
**candidate** | [**models::ModelTotals**](ModelTotals.md) |  | 
**cost** | Option<[**models::Verdict**](Verdict.md)> | Per case, its calls' cost per traced trial (0 in a trial that didn't call it; a trial whose calls of it are unpriced left out), lower is better; for a model both runs called, else null. | 
**duration** | Option<[**models::Verdict**](Verdict.md)> | Per case, its calls' summed time per traced trial, lower is better; null unless both called it. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


