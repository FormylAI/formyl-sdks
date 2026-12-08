# Formyl.Model.JudgeCost
1.17.0. What a run's judges spent, from its judge scores (counted, never billed by formyl). Every 1.17.0 api answers it, zeros for a run with no judge scores; absent from an older api, which a client reads as none.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Micros** | **long** | The sum of the priced judge scores&#39; &#x60;costMicros&#x60;, in millionths of a dollar. | 
**Calls** | **long** | The judge scores whose calls spent tokens (those carrying &#x60;tokens&#x60;): every judge verdict, and an error score after a call (&#x60;judge_unparseable&#x60;); not an error score that called nothing (&#x60;provider_key_missing&#x60;). | 
**Unpriced** | **long** | Of &#x60;calls&#x60;, those with no price for their model (&#x60;costMicros&#x60; null): &#x60;micros&#x60; leaves them out, never as 0. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

