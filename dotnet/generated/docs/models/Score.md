# Formyl.Model.Score

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**OutputId** | **Guid** |  | 
**CaseKey** | **string** |  | 
**Trial** | **long** |  | 
**ScorerId** | **Guid** |  | 
**Scorer** | **string** | The scorer&#39;s name. | 
**JudgeTrial** | **long** | Which of a judge&#39;s scores of the output this is, from 0; always 0 for the others. | 
**Source** | **string** | Where the score came from. &#x60;uploadScores&#x60; records &#x60;upload&#x60;. | 
**CreatedAt** | **DateTimeOffset** |  | 
**Value** | [**ScoreValue**](ScoreValue.md) | The score&#39;s value; null for an error score (1.7.0). | 
**Reason** | **string** |  | 
**Error** | **string** | 1.7.0. Why a check could not score the output (RE2 refused its pattern, a pattern too slow, an outcome over 64 Ki characters for &#x60;regex&#x60;, a case with no expected value or a non-numeric one), or (1.17.0) why a judge could not: &#x60;provider_refused&#x60; (the provider refused the key or the model), &#x60;provider_unavailable&#x60; (the provider failed on every try), &#x60;provider_key_missing&#x60; (the key was deleted), &#x60;judge_unparseable&#x60; (no usable verdict, twice), &#x60;input_too_large&#x60; (a request over 400,000 characters), &#x60;endpoint_refused&#x60; (an OpenAI-compatible endpoint formyl won&#39;t call) or &#x60;invalid_judge&#x60; (a config createScorer would refuse); its &#x60;value&#x60; is then null, and comparisons leave the score out and count it as errored. Null for every other score. | 
**Tokens** | **Dictionary&lt;string, double&gt;** | A judge&#39;s tokens; null otherwise. | 
**CostMicros** | **long** | A judge&#39;s cost in millionths of a dollar; null otherwise. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

