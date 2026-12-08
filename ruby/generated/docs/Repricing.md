# Formyl::Repricing

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **id** | **String** |  |  |
| **provider** | **String** |  |  |
| **model** | **String** | The model whose price changed; its aliases&#39; calls are repriced too. |  |
| **applies_from** | **Time** | The spans that start from then on (within the retention) are priced again. |  |
| **price_version** | **Integer** | The version of the price that changed; null for a deleted price. |  |
| **cause** | [**RepricingCause**](RepricingCause.md) |  |  |
| **status** | [**RepricingStatus**](RepricingStatus.md) |  |  |
| **spans_repriced** | **Integer** | The spans whose price changed, across the workspace&#39;s projects, once complete; null while pending, and always null for a key limited to a project. |  |
| **created_at** | **Time** |  |  |
| **completed_at** | **Time** |  |  |
| **change** | [**RepricingChange**](RepricingChange.md) | 1.30.0. The price the model&#39;s calls were priced at before the repricing and after it; null when the version it names can&#39;t be read. Every 1.30.0 api answers it; absent from an older api, which a client reads as not known. | [optional] |

