

# GroupRefusal

A grouping refused (1.56.0, `getComparison`): `unknown_group_key` (no case of the version sets the key; with `groupBy`) or `too_many_groups` (over 8 groups of values; with `limit`). A plain string, not an enum, so it can gain values.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**error** | **String** |  |  |
|**groupBy** | **String** | For &#x60;unknown_group_key&#x60;, the key as sent. |  [optional] |
|**limit** | **Long** | For &#x60;too_many_groups&#x60;, the most groups of values. |  [optional] |



