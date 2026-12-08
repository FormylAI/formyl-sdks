# Formyl::Score

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **output_id** | **String** |  |  |
| **case_key** | **String** |  |  |
| **trial** | **Integer** |  |  |
| **scorer_id** | **String** |  |  |
| **scorer** | **String** | The scorer&#39;s name. |  |
| **judge_trial** | **Integer** | Which of a judge&#39;s scores of the output this is, from 0; always 0 for the others. |  |
| **value** | [**ScoreValue**](ScoreValue.md) | The score&#39;s value; null for an error score (1.7.0). |  |
| **reason** | **String** |  |  |
| **error** | **String** | 1.7.0. Why a check could not score the output (RE2 refused its pattern, a pattern too slow, an outcome over 64 Ki characters for &#x60;regex&#x60;, a case with no expected value or a non-numeric one), or (1.17.0) why a judge could not: &#x60;provider_refused&#x60; (the provider refused the key or the model), &#x60;provider_unavailable&#x60; (the provider failed on every try), &#x60;provider_key_missing&#x60; (the key was deleted), &#x60;judge_unparseable&#x60; (no usable verdict, twice), &#x60;input_too_large&#x60; (a request over 400,000 characters), &#x60;endpoint_refused&#x60; (an OpenAI-compatible endpoint formyl won&#39;t call) or &#x60;invalid_judge&#x60; (a config createScorer would refuse); its &#x60;value&#x60; is then null, and comparisons leave the score out and count it as errored. Null for every other score. |  |
| **source** | [**ScoreSource**](ScoreSource.md) |  |  |
| **tokens** | **Hash&lt;String, Float&gt;** | A judge&#39;s tokens; null otherwise. |  |
| **cost_micros** | **Integer** | A judge&#39;s cost in millionths of a dollar; null otherwise. |  |
| **created_at** | **Time** |  |  |

