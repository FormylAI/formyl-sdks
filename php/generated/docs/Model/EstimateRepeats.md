# EstimateRepeats

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**available** | **bool** |  |
**reason** | **string** | Why repeats are unavailable: &#x60;single_trial&#x60; (fewer than 10 cases with 2 or more usable trials on a side). A string; null when available. |
**options** | [**\Formyl\Model\EstimateRepeat[]**](EstimateRepeat.md) | Trials 1 to 10 a case, each with the cases needed and the cost; empty when unavailable. |
**repeating_stops_helping_at** | **int** | The first trial count past which one more trial cuts the cases needed by less than 10% (10 if none). |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
