# CaseConflict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **Error** |  (enum: version_frozen, duplicate_key) | 
**keys** | Option<**Vec<String>**> | For `duplicate_key`, the keys the version holds or that were sent twice. | [optional]
**trace_ids** | Option<**Vec<String>**> | For addCasesFromTraces' `duplicate_key` (1.10.0), the traces whose cases would have those keys. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


