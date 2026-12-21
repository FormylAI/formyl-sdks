# ScoresRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **string** |  |
**scorers** | **string[]** | For &#x60;unknown_scorer&#x60;, the scorers as sent that are not the run&#39;s; for &#x60;scorer_not_uploadable&#x60;, their names. | [optional]
**keys** | **string[]** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. | [optional]
**trials** | **int** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. | [optional]
**limit** | **int** | For &#x60;label_too_long&#x60;, the characters a label may have. | [optional]
**outputs** | [**\Formyl\Model\OutputPair[]**](OutputPair.md) | For &#x60;output_not_complete&#x60;, the outputs not completed. | [optional]
**scores** | [**\Formyl\Model\ScoreNamed[]**](ScoreNamed.md) | The scores refused, each by its scorer&#39;s name; for &#x60;value_type&#x60;, with the scorer&#39;s &#x60;valueType&#x60;; for &#x60;value_out_of_scale&#x60;, with its &#x60;scale&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
