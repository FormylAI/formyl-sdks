# ModelBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **string** |  |
**model** | **string** |  |
**present_in** | [**\Formyl\Model\PresentIn**](PresentIn.md) |  |
**baseline** | [**\Formyl\Model\ModelTotals**](ModelTotals.md) |  |
**candidate** | [**\Formyl\Model\ModelTotals**](ModelTotals.md) |  |
**cost** | [**\Formyl\Model\Verdict**](Verdict.md) | Per case, its calls&#39; cost per traced trial (0 in a trial that didn&#39;t call it; a trial whose calls of it are unpriced left out), lower is better; for a model both runs called, else null. |
**duration** | [**\Formyl\Model\Verdict**](Verdict.md) | Per case, its calls&#39; summed time per traced trial, lower is better; null unless both called it. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
