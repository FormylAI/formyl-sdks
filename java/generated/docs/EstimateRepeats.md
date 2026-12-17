

# EstimateRepeats


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**available** | **Boolean** |  |  |
|**reason** | **String** | Why repeats are unavailable: &#x60;single_trial&#x60; (fewer than 10 cases with 2 or more usable trials on a side). A string; null when available. |  |
|**options** | [**List&lt;EstimateRepeat&gt;**](EstimateRepeat.md) | Trials 1 to 10 a case, each with the cases needed and the cost; empty when unavailable. |  |
|**repeatingStopsHelpingAt** | **Long** | The first trial count past which one more trial cuts the cases needed by less than 10% (10 if none). |  |



