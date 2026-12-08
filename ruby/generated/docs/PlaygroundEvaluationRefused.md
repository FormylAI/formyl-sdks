# Formyl::PlaygroundEvaluationRefused

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **error** | [**PlaygroundEvaluationRefusedError**](PlaygroundEvaluationRefusedError.md) |  |  |
| **limit** | **Integer** | For &#x60;too_many_trials&#x60;, &#x60;too_many_scorers&#x60; and &#x60;limit_playground_outputs&#x60;. | [optional] |
| **scorers** | **Array&lt;String&gt;** | For &#x60;unknown_scorer&#x60;, &#x60;scorer_archived&#x60; and &#x60;pairwise_scorer&#x60;, the scorers refused, as sent. | [optional] |
| **names** | **Array&lt;String&gt;** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. | [optional] |
| **provider** | **String** | For &#x60;provider_mismatch&#x60;, the prompt version&#39;s provider. | [optional] |
| **fields** | **Array&lt;String&gt;** | For &#x60;settings_conflict&#x60;, the settings that can&#39;t go together. | [optional] |

