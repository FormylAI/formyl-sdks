# TraceSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trace_id** | **string** |  |
**project_id** | **string** |  |
**start_us** | **int** | The first span&#39;s start. |
**end_us** | **int** | The last span&#39;s end. |
**duration_ms** | **float** |  |
**status** | **string** | error when any span is in error. |
**root_name** | **string** | The root span&#39;s (null parent) name; null with no root yet. |
**root_status** | **string** |  |
**root_duration_us** | **int** |  |
**span_count** | **int** |  |
**error_count** | **int** |  |
**calls** | **int** | Model calls. |
**cost_micros** | **int** | The priced calls&#39; cost, in millionths of a dollar; null when every call is unpriced. |
**unpriced_count** | **int** | Model calls with no known price. |
**input_tokens** | **int** |  |
**output_tokens** | **int** |  |
**models** | [**\Formyl\Model\ModelUsage[]**](ModelUsage.md) |  |
**tools** | [**\Formyl\Model\TraceSummaryToolsInner[]**](TraceSummaryToolsInner.md) |  |
**conversation_id** | **string** |  |
**formyl_run** | **string** |  |
**formyl_output** | **string** |  |
**metadata** | **array<string,string>** | The root span&#39;s string attributes and formyl.metadata.* ones: at most 50 keys and 4 KiB. |
**service_name** | **string** |  |
**environment** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
