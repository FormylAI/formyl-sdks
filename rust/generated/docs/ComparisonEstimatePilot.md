# ComparisonEstimatePilot

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cases** | **i64** | Cases compared (both runs have a usable trial). | 
**trials** | [**models::ComparisonEstimatePilotTrials**](ComparisonEstimatePilotTrials.md) |  | 
**estimate** | Option<**f64**> | The mean difference, candidate minus baseline. | 
**low** | Option<**f64**> | Its 95% interval's low end, as `getComparison`'s verdict. | 
**high** | Option<**f64**> | Its 95% interval's high end. | 
**sd** | Option<**f64**> | The differences' standard deviation; null under 2 cases. | 
**sd_low** | Option<**f64**> | Its 80% bootstrap interval's low end, floored at the spread one disagreeing case gives at this size when the interval's is 0. | 
**sd_high** | Option<**f64**> | Its 80% bootstrap interval's high end. | 
**top_case_share** | Option<**f64**> | The largest single case's share of the differences' squared deviations from their mean, 0 to 1 (0 when every case agreed); null under 2 cases. Over 1/3, `roughBecause` has `one_case_dominates`. | 
**rough_because** | **Vec<String>** | Why the estimate is rough, never null: empty when it isn't. Each a string (more values may come): `few_cases` (under 30 pilot cases, none compared included), `one_case_dominates` (`topCaseShare` over 1/3). | 
**rough** | **bool** | Exactly when `roughBecause` isn't empty. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


