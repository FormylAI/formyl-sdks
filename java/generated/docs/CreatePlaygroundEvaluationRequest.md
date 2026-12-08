

# CreatePlaygroundEvaluationRequest


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). |  [optional] |
|**promptVersion** | **UUID** | The prompt version&#39;s ID, one of the project&#39;s prompts&#39; versions. |  |
|**providerKeyId** | **UUID** | The workspace&#39;s provider key the outputs are generated with. |  |
|**dataset** | **String** | The dataset&#39;s name or id. |  |
|**version** | **Long** | The version&#39;s number. |  |
|**trials** | **Long** | How many times each case is generated. At most 5 (422 &#x60;too_many_trials&#x60;). |  [optional] |
|**scorers** | **List&lt;UUID&gt;** | The project&#39;s scorers the run is scored by, as &#x60;createRun&#x60; takes them. |  [optional] |
|**name** | **String** |  |  [optional] |
|**userMessage** | **String** | The test setup&#39;s user turn: a template filled from each case&#39;s input and sent after the prompt version, as streamPlayground&#39;s &#x60;userMessage&#x60;. Recorded in the run&#39;s &#x60;metadata&#x60;. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;) is 413 &#x60;user_message_too_large&#x60;, with &#x60;limit&#x60;. |  [optional] |
|**parseAnswer** | [**ParseAnswerEnum**](#ParseAnswerEnum) | 1.28.0, \&quot;Answer is JSON\&quot;: each &#x60;ok&#x60; output&#39;s answer is stored as its JSON value (the text trimmed and one surrounding code fence stripped), or as that text when it isn&#39;t JSON. Absent is text. Recorded in the run&#39;s &#x60;metadata&#x60;. |  [optional] |



## Enum: ParseAnswerEnum

| Name | Value |
|---- | -----|
| JSON | &quot;json&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



