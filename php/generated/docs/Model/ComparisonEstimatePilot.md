# ComparisonEstimatePilot

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cases** | **int** | Cases compared (both runs have a usable trial). |
**trials** | [**\Formyl\Model\ComparisonEstimatePilotTrials**](ComparisonEstimatePilotTrials.md) |  |
**estimate** | **float** | The mean difference, candidate minus baseline. |
**low** | **float** | Its 95% interval&#39;s low end, as &#x60;getComparison&#x60;&#39;s verdict. |
**high** | **float** | Its 95% interval&#39;s high end. |
**sd** | **float** | The differences&#39; standard deviation; null under 2 cases. |
**sd_low** | **float** | Its 80% bootstrap interval&#39;s low end, floored at the spread one disagreeing case gives at this size when the interval&#39;s is 0. |
**sd_high** | **float** | Its 80% bootstrap interval&#39;s high end. |
**top_case_share** | **float** | The largest single case&#39;s share of the differences&#39; squared deviations from their mean, 0 to 1 (0 when every case agreed); null under 2 cases. Over 1/3, &#x60;roughBecause&#x60; has &#x60;one_case_dominates&#x60;. |
**rough_because** | **string[]** | Why the estimate is rough, never null: empty when it isn&#39;t. Each a string (more values may come): &#x60;few_cases&#x60; (under 30 pilot cases, none compared included), &#x60;one_case_dominates&#x60; (&#x60;topCaseShare&#x60; over 1/3). |
**rough** | **bool** | Exactly when &#x60;roughBecause&#x60; isn&#39;t empty. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
