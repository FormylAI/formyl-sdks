# DecisionComparisonInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**text** | Option<**String**> | The comparison's body, exactly as getComparison answered it; null when it was left out (`leftOut`, which is then set; it is null exactly when the text is sent). | 
**sha256** | **String** | The body's SHA-256 (of its UTF-8), lowercase hex: kept when its text is left out. | 
**request** | [**std::collections::HashMap<String, Vec<String>>**](Vec.md) | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (`baseline`, `candidate`, `scorer`, `metrics`, `level`, `over`, `under`). | 
**signature** | Option<**String**> | The `Formyl-Signature` header getComparison answered with the body, as received; null without one. | 
**left_out** | Option<**LeftOut**> | `too_large`: the record would have passed 4 MiB with the comparison's text, so the text was left out and its SHA-256 kept. `from_record`: the comparison is the one already recorded on this run against the same baseline with this `sha256`; its text isn't sent again. Null when it is there. (enum: too_large, from_record, ) | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


