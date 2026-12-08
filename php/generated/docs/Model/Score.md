# Score

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**output_id** | **string** |  |
**case_key** | **string** |  |
**trial** | **int** |  |
**scorer_id** | **string** |  |
**scorer** | **string** | The scorer&#39;s name. |
**judge_trial** | **int** | Which of a judge&#39;s scores of the output this is, from 0; always 0 for the others. |
**value** | **mixed** | The score&#39;s value; null for an error score (1.7.0). |
**reason** | **string** |  |
**error** | **string** | 1.7.0. Why a check could not score the output (RE2 refused its pattern, a pattern too slow, an outcome over 64 Ki characters for &#x60;regex&#x60;, a case with no expected value or a non-numeric one), or (1.17.0) why a judge could not: &#x60;provider_refused&#x60; (the provider refused the key or the model), &#x60;provider_unavailable&#x60; (the provider failed on every try), &#x60;provider_key_missing&#x60; (the key was deleted), &#x60;judge_unparseable&#x60; (no usable verdict, twice), &#x60;input_too_large&#x60; (a request over 400,000 characters), &#x60;endpoint_refused&#x60; (an OpenAI-compatible endpoint formyl won&#39;t call) or &#x60;invalid_judge&#x60; (a config createScorer would refuse); its &#x60;value&#x60; is then null, and comparisons leave the score out and count it as errored. Null for every other score. |
**source** | **string** | Where the score came from. &#x60;uploadScores&#x60; records &#x60;upload&#x60;. |
**tokens** | **array<string,float>** | A judge&#39;s tokens; null otherwise. |
**cost_micros** | **int** | A judge&#39;s cost in millionths of a dollar; null otherwise. |
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
