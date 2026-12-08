

# OverLimit


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) | &#x60;too_many_traces&#x60; (1.10.0) is addCasesFromTraces&#39;. |  |
|**limit** | **Long** | The limit: bytes for a case or a request, traces for &#x60;too_many_traces&#x60;, cases otherwise. |  |
|**keys** | **List&lt;String&gt;** | For &#x60;case_too_large&#x60;, the keys of the cases over it. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| CASE_TOO_LARGE | &quot;case_too_large&quot; |
| TOO_MANY_CASES_IN_REQUEST | &quot;too_many_cases_in_request&quot; |
| TOO_MANY_CASES_IN_VERSION | &quot;too_many_cases_in_version&quot; |
| REQUEST_TOO_LARGE | &quot;request_too_large&quot; |
| TOO_MANY_TRACES | &quot;too_many_traces&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



