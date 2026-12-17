

# ComparisonEstimatePilot

The pilot comparison's numbers for the target, always answered.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**cases** | **Long** | Cases compared (both runs have a usable trial). |  |
|**trials** | [**ComparisonEstimatePilotTrials**](ComparisonEstimatePilotTrials.md) |  |  |
|**estimate** | **BigDecimal** | The mean difference, candidate minus baseline. |  |
|**low** | **BigDecimal** | Its 95% interval&#39;s low end, as &#x60;getComparison&#x60;&#39;s verdict. |  |
|**high** | **BigDecimal** | Its 95% interval&#39;s high end. |  |
|**sd** | **BigDecimal** | The differences&#39; standard deviation; null under 2 cases. |  |
|**sdLow** | **BigDecimal** | Its 80% bootstrap interval&#39;s low end, floored at the spread one disagreeing case gives at this size when the interval&#39;s is 0. |  |
|**sdHigh** | **BigDecimal** | Its 80% bootstrap interval&#39;s high end. |  |
|**topCaseShare** | **BigDecimal** | The largest single case&#39;s share of the differences&#39; squared deviations from their mean, 0 to 1 (0 when every case agreed); null under 2 cases. Over 1/3, &#x60;roughBecause&#x60; has &#x60;one_case_dominates&#x60;. |  |
|**roughBecause** | **List&lt;String&gt;** | Why the estimate is rough, never null: empty when it isn&#39;t. Each a string (more values may come): &#x60;few_cases&#x60; (under 30 pilot cases, none compared included), &#x60;one_case_dominates&#x60; (&#x60;topCaseShare&#x60; over 1/3). |  |
|**rough** | **Boolean** | Exactly when &#x60;roughBecause&#x60; isn&#39;t empty. |  |



