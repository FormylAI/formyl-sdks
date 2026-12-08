# Formyl.Model.CompletedOutput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**CaseKey** | **string** |  | 
**Trial** | **long** |  | 
**Status** | **string** |  | 
**StartedAt** | **DateTimeOffset** | ISO 8601 with a zone. | 
**FinishedAt** | **DateTimeOffset** | ISO 8601 with a zone; not before &#x60;startedAt&#x60;. | 
**Outcome** | **Object** | What the agent answered: any JSON value. Null or left out for none. | [optional] 
**Error** | **string** | What went wrong, with status &#x60;error&#x60; only. | [optional] 
**Metrics** | **Dictionary&lt;string, double&gt;** | Numbers by name (latency, cost, tokens…), each finite. &#x60;{}&#x60; when left out. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

