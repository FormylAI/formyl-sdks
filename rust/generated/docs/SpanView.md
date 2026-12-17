# SpanView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**span_id** | **String** |  | 
**parent_span_id** | Option<**String**> |  | 
**name** | **String** |  | 
**kind** | **Kind** |  (enum: model, tool, agent, other) | 
**start_us** | **i64** |  | 
**end_us** | **i64** |  | 
**duration_us** | **i64** |  | 
**status** | **Status** |  (enum: ok, error, unset) | 
**status_message** | Option<**String**> |  | 
**provider** | Option<**String**> |  | 
**model** | Option<**String**> |  | 
**input_tokens** | Option<**i64**> |  | 
**cached_input_tokens** | Option<**i64**> |  | 
**output_tokens** | Option<**i64**> |  | 
**cost_micros** | Option<**i64**> | Null exactly when the call is unpriced. | 
**priced** | **bool** |  | 
**price_source** | Option<**PriceSource**> | (1.11.0) How the span's cost was priced: the cost its sender reported (`formyl.cost_usd`, or its instrumentation's own cost attribute), the workspace's own price, the built-in table, or `none`, exactly when the span is unpriced (only model calls are priced, so every other span is `none`). Null for a span stored before formyl recorded it. (enum: reported, workspace, builtin, none, ) | [optional]
**price_version** | Option<**i64**> | (1.13.0) The version of the price that priced it: a workspace price's version (listPrices, setPrice), or a built-in price's. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. | [optional]
**tool_name** | Option<**String**> |  | 
**conversation_id** | Option<**String**> |  | 
**formyl_run** | Option<**String**> |  | 
**formyl_output** | Option<**String**> |  | 
**formyl_case_key** | Option<**String**> |  | 
**prompt_version_id** | Option<**String**> | 1.24.0. The prompt version the span names: its attribute `formyl.prompt_version`, else its resource's, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. | 
**attributes** | **std::collections::HashMap<String, serde_json::Value>** |  | 
**events** | **Vec<serde_json::Value>** |  | 
**resource** | **std::collections::HashMap<String, serde_json::Value>** |  | 
**cut** | **bool** | A value over 256 KiB was cut; attribute formyl.cut says which. | 
**cut_original_bytes** | Option<**i64**> |  | 
**dialect** | **Dialect** |  (enum: genai, vercel, openinference, openllmetry, otel) | 
**orphan** | **bool** | Its parent is not among the trace's spans; it is shown at the root. | 
**compute** | Option<[**models::SpanCompute**](SpanCompute.md)> |  | [optional]
**children** | [**Vec<models::SpanView>**](SpanView.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


