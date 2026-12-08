# Formyl.Model.Output

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | 
**CaseKey** | **string** |  | 
**Trial** | **long** |  | 
**Status** | **string** | Null while reserved and not completed. | 
**Outcome** | **Object** | Any JSON value; null until completed. | 
**Error** | **string** |  | 
**StartedAt** | **DateTimeOffset** |  | 
**FinishedAt** | **DateTimeOffset** |  | 
**Metrics** | **Dictionary&lt;string, double&gt;** |  | 
**TraceId** | **string** | The output&#39;s trace: the newest trace that named the run and the output (&#x60;formyl.run&#x60;, &#x60;formyl.output&#x60;), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run&#39;s last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

