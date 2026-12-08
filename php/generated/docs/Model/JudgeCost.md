# JudgeCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**micros** | **int** | The sum of the priced judge scores&#39; &#x60;costMicros&#x60;, in millionths of a dollar. |
**calls** | **int** | The judge scores whose calls spent tokens (those carrying &#x60;tokens&#x60;): every judge verdict, and an error score after a call (&#x60;judge_unparseable&#x60;); not an error score that called nothing (&#x60;provider_key_missing&#x60;). |
**unpriced** | **int** | Of &#x60;calls&#x60;, those with no price for their model (&#x60;costMicros&#x60; null): &#x60;micros&#x60; leaves them out, never as 0. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
