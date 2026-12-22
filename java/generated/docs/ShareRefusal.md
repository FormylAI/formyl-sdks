

# ShareRefusal

getComparison's shares past a threshold refused (1.63.0): `invalid_threshold` (an `over` or `under` threshold isn't a finite decimal number of at most 32 characters; with `parameter`) or `too_many_shares` (over 8 asked; with `limit`). Plain strings, not enums, as `GroupRefusal`'s, so they can gain values.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | **String** |  |  |
|**parameter** | **String** | For &#x60;invalid_threshold&#x60;, the parameter: &#x60;over&#x60; or &#x60;under&#x60;. |  [optional] |
|**limit** | **Long** | For &#x60;too_many_shares&#x60;, the most shares. |  [optional] |



