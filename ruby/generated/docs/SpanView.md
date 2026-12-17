# Formyl::SpanView

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **span_id** | **String** |  |  |
| **parent_span_id** | **String** |  |  |
| **name** | **String** |  |  |
| **kind** | [**SpanViewKind**](SpanViewKind.md) |  |  |
| **start_us** | **Integer** |  |  |
| **end_us** | **Integer** |  |  |
| **duration_us** | **Integer** |  |  |
| **status** | [**SpanViewStatus**](SpanViewStatus.md) |  |  |
| **status_message** | **String** |  |  |
| **provider** | **String** |  |  |
| **model** | **String** |  |  |
| **input_tokens** | **Integer** |  |  |
| **cached_input_tokens** | **Integer** |  |  |
| **output_tokens** | **Integer** |  |  |
| **cost_micros** | **Integer** | Null exactly when the call is unpriced. |  |
| **priced** | **Boolean** |  |  |
| **price_source** | [**SpanViewPriceSource**](SpanViewPriceSource.md) |  | [optional] |
| **price_version** | **Integer** | (1.13.0) The version of the price that priced it: a workspace price&#39;s version (listPrices, setPrice), or a built-in price&#39;s. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. | [optional] |
| **tool_name** | **String** |  |  |
| **conversation_id** | **String** |  |  |
| **formyl_run** | **String** |  |  |
| **formyl_output** | **String** |  |  |
| **formyl_case_key** | **String** |  |  |
| **prompt_version_id** | **String** | 1.24.0. The prompt version the span names: its attribute &#x60;formyl.prompt_version&#x60;, else its resource&#39;s, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. |  |
| **attributes** | **Hash&lt;String, Object&gt;** |  |  |
| **events** | **Array&lt;Object&gt;** |  |  |
| **resource** | **Hash&lt;String, Object&gt;** |  |  |
| **cut** | **Boolean** | A value over 256 KiB was cut; attribute formyl.cut says which. |  |
| **cut_original_bytes** | **Integer** |  |  |
| **dialect** | [**SpanViewDialect**](SpanViewDialect.md) |  |  |
| **orphan** | **Boolean** | Its parent is not among the trace&#39;s spans; it is shown at the root. |  |
| **compute** | [**SpanCompute**](SpanCompute.md) |  | [optional] |
| **children** | [**Array&lt;SpanView&gt;**](SpanView.md) |  |  |

