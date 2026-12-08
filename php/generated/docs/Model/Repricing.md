# Repricing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**provider** | **string** |  |
**model** | **string** | The model whose price changed; its aliases&#39; calls are repriced too. |
**applies_from** | **\DateTime** | The spans that start from then on (within the retention) are priced again. |
**price_version** | **int** | The version of the price that changed; null for a deleted price. |
**cause** | **string** | &#x60;set_price&#x60; and &#x60;delete_price&#x60; (the workspace&#39;s own price set or deleted), &#x60;builtin&#x60; (formyl&#39;s table changed), or &#x60;seed&#x60; (a price set before repricing existed, repriced once). |
**status** | **string** |  |
**spans_repriced** | **int** | The spans whose price changed, across the workspace&#39;s projects, once complete; null while pending, and always null for a key limited to a project. |
**created_at** | **\DateTime** |  |
**completed_at** | **\DateTime** |  |
**change** | [**\Formyl\Model\RepricingChange**](RepricingChange.md) | 1.30.0. The price the model&#39;s calls were priced at before the repricing and after it; null when the version it names can&#39;t be read. Every 1.30.0 api answers it; absent from an older api, which a client reads as not known. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
