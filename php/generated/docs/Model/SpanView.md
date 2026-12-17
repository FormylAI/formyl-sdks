# SpanView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**span_id** | **string** |  |
**parent_span_id** | **string** |  |
**name** | **string** |  |
**kind** | **string** |  |
**start_us** | **int** |  |
**end_us** | **int** |  |
**duration_us** | **int** |  |
**status** | **string** |  |
**status_message** | **string** |  |
**provider** | **string** |  |
**model** | **string** |  |
**input_tokens** | **int** |  |
**cached_input_tokens** | **int** |  |
**output_tokens** | **int** |  |
**cost_micros** | **int** | Null exactly when the call is unpriced. |
**priced** | **bool** |  |
**price_source** | **string** | (1.11.0) How the span&#39;s cost was priced: the cost its sender reported (&#x60;formyl.cost_usd&#x60;, or its instrumentation&#39;s own cost attribute), the workspace&#39;s own price, the built-in table, or &#x60;none&#x60;, exactly when the span is unpriced (only model calls are priced, so every other span is &#x60;none&#x60;). Null for a span stored before formyl recorded it. | [optional]
**price_version** | **int** | (1.13.0) The version of the price that priced it: a workspace price&#39;s version (listPrices, setPrice), or a built-in price&#39;s. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. | [optional]
**tool_name** | **string** |  |
**conversation_id** | **string** |  |
**formyl_run** | **string** |  |
**formyl_output** | **string** |  |
**formyl_case_key** | **string** |  |
**prompt_version_id** | **string** | 1.24.0. The prompt version the span names: its attribute &#x60;formyl.prompt_version&#x60;, else its resource&#39;s, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. |
**attributes** | **array<string,mixed>** |  |
**events** | **mixed[]** |  |
**resource** | **array<string,mixed>** |  |
**cut** | **bool** | A value over 256 KiB was cut; attribute formyl.cut says which. |
**cut_original_bytes** | **int** |  |
**dialect** | **string** |  |
**orphan** | **bool** | Its parent is not among the trace&#39;s spans; it is shown at the root. |
**compute** | [**\Formyl\Model\SpanCompute**](SpanCompute.md) |  | [optional]
**children** | [**\Formyl\Model\SpanView[]**](SpanView.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
