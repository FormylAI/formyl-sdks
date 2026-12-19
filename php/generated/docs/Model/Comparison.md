# Comparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**dataset** | [**\Formyl\Model\ComparisonDataset**](ComparisonDataset.md) |  |
**baseline** | [**\Formyl\Model\RunRef**](RunRef.md) |  |
**groupable** | **string[]** | 1.56.0, advisory: the metadata keys found in the first 2,000 cases (by case key) of the baseline&#39;s dataset version; null when they couldn&#39;t be read in time. A version&#39;s cases don&#39;t change, so the list is the same each time it is read. The keys hold a string, a number or a boolean in some of those cases, at most 20, in code-unit order. A null never fails the comparison. &#x60;groupBy&#x60; works on any key. Absent from an older api. | [optional]
**candidates** | [**\Formyl\Model\CandidateComparison[]**](CandidateComparison.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
