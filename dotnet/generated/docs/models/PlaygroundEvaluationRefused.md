# Formyl.Model.PlaygroundEvaluationRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | **long** | For &#x60;too_many_trials&#x60;, &#x60;too_many_scorers&#x60; and &#x60;limit_playground_outputs&#x60;. | [optional] 
**Scorers** | **List&lt;string&gt;** | For &#x60;unknown_scorer&#x60;, &#x60;scorer_archived&#x60; and &#x60;pairwise_scorer&#x60;, the scorers refused, as sent. | [optional] 
**Names** | **List&lt;string&gt;** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. | [optional] 
**Provider** | **string** | For &#x60;provider_mismatch&#x60;, the prompt version&#39;s provider. | [optional] 
**Fields** | **List&lt;string&gt;** | For &#x60;settings_conflict&#x60;, the settings that can&#39;t go together. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

