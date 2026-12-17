# Formyl::ModelPrice

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **provider** | **String** | As the calls named it; null when they named none. |  |
| **model** | **String** |  |  |
| **calls** | **Integer** | Its calls in the last &#x60;days&#x60; days; 0 for a workspace price not used. |  |
| **unpriced_calls** | **Integer** | Of those, the calls priced by nothing when they arrived. |  |
| **last_seen_us** | **Integer** | The latest start of a trace part that called it (UTC microseconds); null when not used. |  |
| **source** | [**PriceSource**](PriceSource.md) |  |  |
| **price** | [**Price**](Price.md) | The price a call of it would be priced by now; null when none applies. |  |
| **upcoming** | [**Array&lt;Price&gt;**](Price.md) | The workspace&#39;s own versions set for a later date that will price a call of the model, each from its &#x60;effectiveFrom&#x60;, soonest first. |  |
| **machines** | [**Array&lt;ModelMachine&gt;**](ModelMachine.md) | (1.50.0) The workspace&#39;s live machines serving the model by the prices rule (listComputeMachines), by name: while one runs, a call of the model is priced by its time once its hour settles, not by &#x60;price&#x60; (which prices the calls outside every period). Absent when no machine serves it. | [optional] |

