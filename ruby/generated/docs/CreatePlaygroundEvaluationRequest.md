# Formyl::CreatePlaygroundEvaluationRequest

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **prompt_version** | **String** | The prompt version&#39;s ID, one of the project&#39;s prompts&#39; versions. |  |
| **provider_key_id** | **String** | The workspace&#39;s provider key the outputs are generated with. |  |
| **dataset** | **String** | The dataset&#39;s name or id. |  |
| **version** | **Integer** | The version&#39;s number. |  |
| **trials** | **Integer** | How many times each case is generated. At most 5 (422 &#x60;too_many_trials&#x60;). | [optional][default to 1] |
| **scorers** | **Array&lt;String&gt;** | The project&#39;s scorers the run is scored by, as &#x60;createRun&#x60; takes them. | [optional] |
| **name** | **String** |  | [optional] |
| **user_message** | **String** | The test setup&#39;s user turn: a template filled from each case&#39;s input and sent after the prompt version, as streamPlayground&#39;s &#x60;userMessage&#x60;. Recorded in the run&#39;s &#x60;metadata&#x60;. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;) is 413 &#x60;user_message_too_large&#x60;, with &#x60;limit&#x60;. | [optional] |
| **parse_answer** | [**CreatePlaygroundEvaluationRequestParseAnswer**](CreatePlaygroundEvaluationRequestParseAnswer.md) |  | [optional] |

