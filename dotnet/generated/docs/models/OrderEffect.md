# Formyl.Model.OrderEffect
1.55.0. How much the order mattered, for a run pair: the mean difference (candidate minus baseline) over the cases where the candidate ran second, minus the same over the cases where it ran first, and its 95% bootstrap interval, resampling cases within each order. Shown beside the verdict, which pools both orders; nothing decides on it.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Mean** | **double** |  | 
**Low** | **double** | The 95% interval&#39;s low end. | 
**High** | **double** | The 95% interval&#39;s high end. | 
**CasesFirst** | **long** | Usable cases where the candidate ran first. | 
**CasesSecond** | **long** | Usable cases where the candidate ran second. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

