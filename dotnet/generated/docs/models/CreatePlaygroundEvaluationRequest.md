# Formyl.Model.CreatePlaygroundEvaluationRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**PromptVersion** | **Guid** | The prompt version&#39;s ID, one of the project&#39;s prompts&#39; versions. | 
**ProviderKeyId** | **Guid** | The workspace&#39;s provider key the outputs are generated with. | 
**Dataset** | **string** | The dataset&#39;s name or id. | 
**VarVersion** | **long** | The version&#39;s number. | 
**Project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**Trials** | **long** | How many times each case is generated. At most 5 (422 &#x60;too_many_trials&#x60;). | [optional] [default to 1]
**Scorers** | **List&lt;Guid&gt;** | The project&#39;s scorers the run is scored by, as &#x60;createRun&#x60; takes them. | [optional] 
**Name** | **string** |  | [optional] 
**UserMessage** | **string** | The test setup&#39;s user turn: a template filled from each case&#39;s input and sent after the prompt version, as streamPlayground&#39;s &#x60;userMessage&#x60;. Recorded in the run&#39;s &#x60;metadata&#x60;. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;) is 413 &#x60;user_message_too_large&#x60;, with &#x60;limit&#x60;. | [optional] 
**ParseAnswer** | **string** | 1.28.0, \&quot;Answer is JSON\&quot;: each &#x60;ok&#x60; output&#39;s answer is stored as its JSON value (the text trimmed and one surrounding code fence stripped), or as that text when it isn&#39;t JSON. Absent is text. Recorded in the run&#39;s &#x60;metadata&#x60;. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

