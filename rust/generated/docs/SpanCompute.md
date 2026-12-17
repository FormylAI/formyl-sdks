# SpanCompute

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **String** | A plain string, not an enum, so that it can gain values: an SDK that refuses an unknown enum value would break on a new one. Its values now: `pending`: its hour is not settled yet, so it has no cost yet (never an estimate); its hour settles about 2 h 25 min after the hour ends. `settled`: its cost is its share of the machine's running cost, split equally among the calls in flight each moment. `wrapped`: cost 0, as the same request is charged on another span of it (the model call inside it, or the reported cost around it). `too_long`: a call over an hour on a machine, left unpriced (its time is the machine's own line). More values may come: read one you don't know by the span's `priced` and `costMicros`. A value this version of formyl does not know is left out of the answer with the whole `compute`. | 
**machines** | [**Vec<models::SpanMachine>**](SpanMachine.md) | The live machines whose time prices it: those serving its model by the prices rule, and those sharing a pool with them, with a period overlapping the call; the machines serving its model first, then by name. Empty when none does now (a machine deleted or a period changed since, whose calls are settled again) or when formyl could not read them for this answer. | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


