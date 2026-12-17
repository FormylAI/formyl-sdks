# Formyl.Model.SpanCompute
(1.50.0) How a machine the workspace rents by the hour prices the call (docs/design/2026-12-16-compute-cost.md): only on a model call a machine prices, absent on every other span (and on a span stored before formyl recorded it). Its `costMicros`, `priced` and `priceSource` say what they always have: a pending or too-long call is unpriced (`none`), a settled or wrapped one is priced by the workspace (`workspace`, no version).

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Status** | **string** | A plain string, not an enum, so that it can gain values: an SDK that refuses an unknown enum value would break on a new one. Its values now: &#x60;pending&#x60;: its hour is not settled yet, so it has no cost yet (never an estimate); its hour settles about 2 h 25 min after the hour ends. &#x60;settled&#x60;: its cost is its share of the machine&#39;s running cost, split equally among the calls in flight each moment. &#x60;wrapped&#x60;: cost 0, as the same request is charged on another span of it (the model call inside it, or the reported cost around it). &#x60;too_long&#x60;: a call over an hour on a machine, left unpriced (its time is the machine&#39;s own line). More values may come: read one you don&#39;t know by the span&#39;s &#x60;priced&#x60; and &#x60;costMicros&#x60;. A value this version of formyl does not know is left out of the answer with the whole &#x60;compute&#x60;. | 
**Machines** | [**List&lt;SpanMachine&gt;**](SpanMachine.md) | The live machines whose time prices it: those serving its model by the prices rule, and those sharing a pool with them, with a period overlapping the call; the machines serving its model first, then by name. Empty when none does now (a machine deleted or a period changed since, whose calls are settled again) or when formyl could not read them for this answer. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

