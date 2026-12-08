# Output

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**case_key** | **string** |  |
**trial** | **int** |  |
**status** | **string** | Null while reserved and not completed. |
**outcome** | **mixed** | Any JSON value; null until completed. |
**error** | **string** |  |
**started_at** | **\DateTime** |  |
**finished_at** | **\DateTime** |  |
**metrics** | **array<string,float>** |  |
**trace_id** | **string** | The output&#39;s trace: the newest trace that named the run and the output (&#x60;formyl.run&#x60;, &#x60;formyl.output&#x60;), resolved when the run finishes, 5 minutes and an hour later (and 5 minutes after outputs are completed, the run&#39;s last pass at least an hour after its last); null until then, or once that trace is deleted (1.9.0). |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
