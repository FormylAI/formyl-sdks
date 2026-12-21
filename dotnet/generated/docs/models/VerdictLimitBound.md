# Formyl.Model.VerdictLimitBound
1.61.0. The interval a quality limit is judged on: Gaffke's bound, allowing for one case at the worst value the score's range allows (95%, seeded `…:limit`; 10,000 draws, fewer, down to 1,000, for a verdict with very many distinct values, or when the comparison's bounds together run past its time, the cheapest planned first). Null for a score with no known range, or with `limitBoundBecause`; null too, with no reason, when a case score stored before 1.61.0 lies outside the scorer's scale. The same runs and request always give the same bound. Absent from an older api.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Low** | **double** |  | 
**High** | **double** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

