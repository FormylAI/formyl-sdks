# Formyl.Model.VerdictLimitBound
1.61.0. The interval a quality limit is judged on: the limit bound, which allows for one more case at the worst value the score's range allows (95%, or the request's `level`, 1.62.0; seeded `…:limit`; 10,000 draws, fewer, down to 1,000, for a verdict with very many distinct values, or when the comparison's bounds together run past its time, the cheapest planned first). Null for a score with no known range, or with `limitBoundBecause`. The same runs and request always give the same bound. Absent from an older api.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Low** | **double** |  | 
**High** | **double** |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

