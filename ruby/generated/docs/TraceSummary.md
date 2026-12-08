# Formyl::TraceSummary

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **trace_id** | **String** |  |  |
| **project_id** | **String** |  |  |
| **start_us** | **Integer** | The first span&#39;s start. |  |
| **end_us** | **Integer** | The last span&#39;s end. |  |
| **duration_ms** | **Float** |  |  |
| **status** | [**TraceSummaryStatus**](TraceSummaryStatus.md) |  |  |
| **root_name** | **String** | The root span&#39;s (null parent) name; null with no root yet. |  |
| **root_status** | [**TraceSummaryRootStatus**](TraceSummaryRootStatus.md) |  |  |
| **root_duration_us** | **Integer** |  |  |
| **span_count** | **Integer** |  |  |
| **error_count** | **Integer** |  |  |
| **calls** | **Integer** | Model calls. |  |
| **cost_micros** | **Integer** | The priced calls&#39; cost, in millionths of a dollar; null when every call is unpriced. |  |
| **unpriced_count** | **Integer** | Model calls with no known price. |  |
| **input_tokens** | **Integer** |  |  |
| **output_tokens** | **Integer** |  |  |
| **models** | [**Array&lt;ModelUsage&gt;**](ModelUsage.md) |  |  |
| **tools** | [**Array&lt;TraceSummaryToolsInner&gt;**](TraceSummaryToolsInner.md) |  |  |
| **conversation_id** | **String** |  |  |
| **formyl_run** | **String** |  |  |
| **formyl_output** | **String** |  |  |
| **metadata** | **Hash&lt;String, String&gt;** | The root span&#39;s string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. |  |
| **service_name** | **String** |  |  |
| **environment** | **String** |  |  |

