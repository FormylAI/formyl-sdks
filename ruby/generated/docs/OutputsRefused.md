# Formyl::OutputsRefused

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **error** | [**OutputsRefusedError**](OutputsRefusedError.md) |  |  |
| **keys** | **Array&lt;String&gt;** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. | [optional] |
| **trials** | **Integer** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. | [optional] |
| **outputs** | [**Array&lt;OutputsRefusedOutputsInner&gt;**](OutputsRefusedOutputsInner.md) | The outputs refused; for &#x60;metric_not_finite&#x60;, with the metric. | [optional] |

