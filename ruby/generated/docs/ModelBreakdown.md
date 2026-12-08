# Formyl::ModelBreakdown

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **provider** | **String** |  |  |
| **model** | **String** |  |  |
| **present_in** | [**PresentIn**](PresentIn.md) |  |  |
| **baseline** | [**ModelTotals**](ModelTotals.md) |  |  |
| **candidate** | [**ModelTotals**](ModelTotals.md) |  |  |
| **cost** | [**Verdict**](Verdict.md) | Per case, its calls&#39; cost per traced trial (0 in a trial that didn&#39;t call it; a trial whose calls of it are unpriced left out), lower is better; for a model both runs called, else null. |  |
| **duration** | [**Verdict**](Verdict.md) | Per case, its calls&#39; summed time per traced trial, lower is better; null unless both called it. |  |

