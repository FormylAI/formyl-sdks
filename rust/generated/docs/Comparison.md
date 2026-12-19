# Comparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**dataset** | [**models::ComparisonDataset**](ComparisonDataset.md) |  | 
**baseline** | [**models::RunRef**](RunRef.md) |  | 
**groupable** | Option<**Vec<String>**> | 1.56.0, advisory: the metadata keys found in the first 2,000 cases of the baseline's dataset version; null when they couldn't be read in time. A version's cases don't change, so the list is the same each time it is read. The keys (by case key) hold a string, a number or a boolean in some of those cases, at most 20, in code-unit order. A null never fails the comparison. `groupBy` works on any key. Absent from an older api. | [optional]
**candidates** | [**Vec<models::CandidateComparison>**](CandidateComparison.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


