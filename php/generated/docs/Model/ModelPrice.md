# ModelPrice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**provider** | **string** | As the calls named it; null when they named none. |
**model** | **string** |  |
**calls** | **int** | Its calls in the last &#x60;days&#x60; days; 0 for a workspace price not used. |
**unpriced_calls** | **int** | Of those, the calls priced by nothing when they arrived. |
**last_seen_us** | **int** | The latest start of a trace part that called it (UTC microseconds); null when not used. |
**source** | [**\Formyl\Model\PriceSource**](PriceSource.md) |  |
**price** | [**\Formyl\Model\Price**](Price.md) | The price a call of it would be priced by now; null when none applies. |
**upcoming** | [**\Formyl\Model\Price[]**](Price.md) | The workspace&#39;s own versions set for a later date that will price a call of the model, each from its &#x60;effectiveFrom&#x60;, soonest first. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
