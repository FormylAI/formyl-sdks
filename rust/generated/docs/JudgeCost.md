# JudgeCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**micros** | **i64** | The sum of the priced judge scores' `costMicros`, in millionths of a dollar. | 
**calls** | **i64** | The judge scores whose calls spent tokens (those carrying `tokens`): every judge verdict, and an error score after a call (`judge_unparseable`); not an error score that called nothing (`provider_key_missing`). | 
**unpriced** | **i64** | Of `calls`, those with no price for their model (`costMicros` null): `micros` leaves them out, never as 0. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


