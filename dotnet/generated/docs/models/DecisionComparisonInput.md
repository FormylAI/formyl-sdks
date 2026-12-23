# Formyl.Model.DecisionComparisonInput
1.64.0. The comparison a decision was made on, as the client read it. Its body and request must name the record's runs: the body's `baseline.id` the record's `baselineRunId`, its candidate the run.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Sha256** | **string** | The body&#39;s SHA-256 (of its UTF-8), lowercase hex: kept when its text is left out. | 
**Request** | **Dictionary&lt;string, List&lt;string&gt;&gt;** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). | 
**Text** | **string** | The comparison&#39;s body, exactly as getComparison answered it; null when it was left out (&#x60;leftOut&#x60;, which is then set; it is null exactly when the text is sent). | 
**Signature** | **string** | The &#x60;Formyl-Signature&#x60; header getComparison answered with the body, as received; null without one. | 
**LeftOut** | **string** | &#x60;too_large&#x60;: the record would have passed 4 MiB with the comparison&#39;s text, so the text was left out and its SHA-256 kept. &#x60;from_record&#x60;: the comparison is the one already recorded on this run against the same baseline with this &#x60;sha256&#x60;; its text isn&#39;t sent again. Null when it is there. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

