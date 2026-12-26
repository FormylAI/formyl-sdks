# CaseChange

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **string** | The case&#39;s key. |
**change** | **float** | The candidate&#39;s value minus the baseline&#39;s, as &#x60;getCaseComparison&#x60; or &#x60;getMetricCaseComparison&#x60; answers it; null unless both runs have one, and for a label scorer. |
**side** | **string** | &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; describes; null when the case has no change. A plain string, not an enum: show one you don&#39;t know as it is. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
