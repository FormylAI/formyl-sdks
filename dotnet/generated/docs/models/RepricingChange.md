# Formyl.Model.RepricingChange
By the rule ingest prices by, over the workspace's prices (of any model: one may price this model by alias or by its undated name) and the built-in table. A version set: before is what priced a call starting at `appliesFrom` without it (the workspace's prices live when it was set, else the built-in price, else none), after is the version. A deleted price: before is the version in force when it was deleted (or its highest), after is what prices the model's calls once it is gone (another of the workspace's prices, by alias or the model's undated name, the built-in price, or none). A built-in correction: before is the table's price without it on `appliesFrom` (none for a new model), after is the table's version.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Before** | [**RepricingPrice**](RepricingPrice.md) |  | 
**After** | [**RepricingPrice**](RepricingPrice.md) |  | 
**Deleted** | [**List&lt;Price&gt;**](Price.md) | A deleted price&#39;s only: its versions that priced calls the repricing reached (from &#x60;appliesFrom&#x60;, or the start of the workspace&#39;s retention when later, to the deletion), earliest first (the highest, when all were set for later); the latest 5 of them. &#x60;before&#x60; is the last. | [optional] 
**DeletedMore** | **long** | A deleted price&#39;s only, with &#x60;deleted&#x60;: how many more of those versions there were, before them. | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

