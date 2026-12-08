# RepricingChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**before** | [**models::RepricingPrice**](RepricingPrice.md) |  | 
**after** | [**models::RepricingPrice**](RepricingPrice.md) |  | 
**deleted** | Option<[**Vec<models::Price>**](Price.md)> | A deleted price's only: its versions that priced calls the repricing reached (from `appliesFrom`, or the start of the workspace's retention when later, to the deletion), earliest first (the highest, when all were set for later); the latest 5 of them. `before` is the last. | [optional]
**deleted_more** | Option<**i64**> | A deleted price's only, with `deleted`: how many more of those versions there were, before them. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


