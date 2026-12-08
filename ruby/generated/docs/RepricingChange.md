# Formyl::RepricingChange

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **before** | [**RepricingPrice**](RepricingPrice.md) |  |  |
| **after** | [**RepricingPrice**](RepricingPrice.md) |  |  |
| **deleted** | [**Array&lt;Price&gt;**](Price.md) | A deleted price&#39;s only: its versions that priced calls the repricing reached (from &#x60;appliesFrom&#x60;, or the start of the workspace&#39;s retention when later, to the deletion), earliest first (the highest, when all were set for later); the latest 5 of them. &#x60;before&#x60; is the last. | [optional] |
| **deleted_more** | **Integer** | A deleted price&#39;s only, with &#x60;deleted&#x60;: how many more of those versions there were, before them. | [optional] |

