

# RefusedRun

1.58.0. A run named by a refused comparison, with its dataset version and why it can't be compared.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**dataset** | [**RefusedRunDataset**](RefusedRunDataset.md) |  |  |
|**reasons** | **List&lt;String&gt;** | Empty for the baseline. Else &#x60;other_version&#x60;, &#x60;other_dataset&#x60; or &#x60;other_project&#x60;. Plain strings, not an enum: show one you don&#39;t know as it is. |  |



