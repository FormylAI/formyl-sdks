# ProviderKeyRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: base_url_required, base_url_not_allowed, endpoint_refused, limit_provider_keys) | 
**reason** | Option<**Reason**> | Why the endpoint was refused (`endpoint_refused` only). (enum: not_https, blocked_address, unresolvable, invalid_url) | [optional]
**limit** | Option<**i64**> | The most keys a workspace may have (`limit_provider_keys` only). | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


