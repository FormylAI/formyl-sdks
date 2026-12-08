# CompletedOutput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**case_key** | **string** |  |
**trial** | **int** |  |
**outcome** | **mixed** | What the agent answered: any JSON value. Null or left out for none. | [optional]
**status** | **string** |  |
**error** | **string** | What went wrong, with status &#x60;error&#x60; only. | [optional]
**started_at** | **\DateTime** | ISO 8601 with a zone. |
**finished_at** | **\DateTime** | ISO 8601 with a zone; not before &#x60;startedAt&#x60;. |
**metrics** | **array<string,float>** | Numbers by name (latency, cost, tokens…), each finite. &#x60;{}&#x60; when left out. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
