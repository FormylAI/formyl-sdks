# RepricingChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**before** | [**\Formyl\Model\RepricingPrice**](RepricingPrice.md) |  |
**after** | [**\Formyl\Model\RepricingPrice**](RepricingPrice.md) |  |
**deleted** | [**\Formyl\Model\Price[]**](Price.md) | A deleted price&#39;s only: its versions that priced calls the repricing reached (from &#x60;appliesFrom&#x60;, or the start of the workspace&#39;s retention when later, to the deletion), earliest first (the highest, when all were set for later); the latest 5 of them. &#x60;before&#x60; is the last. | [optional]
**deleted_more** | **int** | A deleted price&#39;s only, with &#x60;deleted&#x60;: how many more of those versions there were, before them. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
