

# RunLimit


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | [**ErrorEnum**](#ErrorEnum) |  |  |
|**limit** | **Long** | The limit: bytes for a config, metadata, an output or a body; outputs otherwise. |  |
|**outputs** | [**List&lt;OutputPair&gt;**](OutputPair.md) | For &#x60;output_too_large&#x60;, the outputs over it. |  [optional] |



## Enum: ErrorEnum

| Name | Value |
|---- | -----|
| CONFIG_TOO_LARGE | &quot;config_too_large&quot; |
| METADATA_TOO_LARGE | &quot;metadata_too_large&quot; |
| TOO_MANY_OUTPUTS_IN_REQUEST | &quot;too_many_outputs_in_request&quot; |
| OUTPUT_TOO_LARGE | &quot;output_too_large&quot; |
| REQUEST_TOO_LARGE | &quot;request_too_large&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



