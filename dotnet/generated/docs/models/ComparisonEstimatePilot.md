# Formyl.Model.ComparisonEstimatePilot
The pilot comparison's numbers for the target, always answered.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | **long** | Cases compared (both runs have a usable trial). | 
**Trials** | [**ComparisonEstimatePilotTrials**](ComparisonEstimatePilotTrials.md) |  | 
**RoughBecause** | **List&lt;string&gt;** | Why the estimate is rough, never null: empty when it isn&#39;t. Each a string (more values may come): &#x60;few_cases&#x60; (under 30 pilot cases, none compared included), &#x60;one_case_dominates&#x60; (&#x60;topCaseShare&#x60; over 1/3). | 
**Rough** | **bool** | Exactly when &#x60;roughBecause&#x60; isn&#39;t empty. | 
**Estimate** | **double** | The mean difference, candidate minus baseline. | 
**Low** | **double** | Its 95% interval&#39;s low end, as &#x60;getComparison&#x60;&#39;s verdict. | 
**High** | **double** | Its 95% interval&#39;s high end. | 
**Sd** | **double** | The differences&#39; standard deviation; null under 2 cases. | 
**SdLow** | **double** | Its 80% bootstrap interval&#39;s low end, floored at the spread one disagreeing case gives at this size when the interval&#39;s is 0. | 
**SdHigh** | **double** | Its 80% bootstrap interval&#39;s high end. | 
**TopCaseShare** | **double** | The largest single case&#39;s share of the differences&#39; squared deviations from their mean, 0 to 1 (0 when every case agreed); null under 2 cases. Over 1/3, &#x60;roughBecause&#x60; has &#x60;one_case_dominates&#x60;. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

