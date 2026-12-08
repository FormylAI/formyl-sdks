# CreatePlaygroundEvaluationRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional]
**prompt_version** | **string** | The prompt version&#39;s ID, one of the project&#39;s prompts&#39; versions. |
**provider_key_id** | **string** | The workspace&#39;s provider key the outputs are generated with. |
**dataset** | **string** | The dataset&#39;s name or id. |
**version** | **int** | The version&#39;s number. |
**trials** | **int** | How many times each case is generated. At most 5 (422 &#x60;too_many_trials&#x60;). | [optional] [default to 1]
**scorers** | **string[]** | The project&#39;s scorers the run is scored by, as &#x60;createRun&#x60; takes them. | [optional]
**name** | **string** |  | [optional]
**user_message** | **string** | The test setup&#39;s user turn: a template filled from each case&#39;s input and sent after the prompt version, as streamPlayground&#39;s &#x60;userMessage&#x60;. Recorded in the run&#39;s &#x60;metadata&#x60;. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;) is 413 &#x60;user_message_too_large&#x60;, with &#x60;limit&#x60;. | [optional]
**parse_answer** | **string** | 1.28.0, \&quot;Answer is JSON\&quot;: each &#x60;ok&#x60; output&#39;s answer is stored as its JSON value (the text trimmed and one surrounding code fence stripped), or as that text when it isn&#39;t JSON. Absent is text. Recorded in the run&#39;s &#x60;metadata&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
