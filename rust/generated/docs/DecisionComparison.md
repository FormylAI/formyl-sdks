# DecisionComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**body** | Option<**std::collections::HashMap<String, serde_json::Value>**> | The comparison as getComparison answered it (a `Comparison`), each candidate's `breakdown` left out; null when the client left its text out (`leftOut`). | 
**sha256** | **String** | The SHA-256 of the whole body as the client read it, `breakdown` included, lowercase hex. | 
**request** | [**std::collections::HashMap<String, Vec<String>>**](Vec.md) | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (`baseline`, `candidate`, `scorer`, `metrics`, `level`, `over`, `under`). | 
**signature** | Option<**String**> | The `Formyl-Signature` header the body came with, as the client sent it; for `from_record`, the signature of the record that lent the comparison, or null when none did. Null without one. | 
**left_out** | Option<**LeftOut**> | `too_large` when the client left the comparison's text out; `from_record` when the comparison is the one already recorded on this run with this `sha256`, its text not sent again (its body is that record's, or null when there was none); null otherwise. (enum: too_large, from_record, ) | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


