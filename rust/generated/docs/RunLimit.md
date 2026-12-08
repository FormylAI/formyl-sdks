# RunLimit

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: config_too_large, metadata_too_large, too_many_outputs_in_request, output_too_large, request_too_large) | 
**limit** | **i64** | The limit: bytes for a config, metadata, an output or a body; outputs otherwise. | 
**outputs** | Option<[**Vec<models::OutputPair>**](OutputPair.md)> | For `output_too_large`, the outputs over it. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


