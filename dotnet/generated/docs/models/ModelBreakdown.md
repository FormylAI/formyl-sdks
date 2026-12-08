# Formyl.Model.ModelBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**PresentIn** | **PresentIn** |  | 
**Baseline** | [**ModelTotals**](ModelTotals.md) |  | 
**Candidate** | [**ModelTotals**](ModelTotals.md) |  | 
**Provider** | **string** |  | 
**Model** | **string** |  | 
**Cost** | [**Verdict**](Verdict.md) | Per case, its calls&#39; cost per traced trial (0 in a trial that didn&#39;t call it; a trial whose calls of it are unpriced left out), lower is better; for a model both runs called, else null. | 
**Duration** | [**Verdict**](Verdict.md) | Per case, its calls&#39; summed time per traced trial, lower is better; null unless both called it. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

