# ProviderKeyCheck

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ok** | **bool** |  | 
**status** | Option<**i64**> | The provider's HTTP status, when it answered other than 200. | [optional]
**reason** | Option<**Reason**> | Why not, when `ok` is false. (enum: provider_refused, provider_unavailable, endpoint_refused) | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


