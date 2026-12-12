# Formyl::RetentionAddon

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **days** | **Integer** | The add-on&#39;s days as Stripe now has it (90 or 365); 30 for none. |  |
| **retention_days** | **Integer** | The workspace&#39;s retention, in days. A longer one applies to every trace still stored. |  |
| **retention_floor** | [**RetentionFloor**](RetentionFloor.md) | The floor while it is in force; null otherwise. |  |

