# RetentionAddon

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**days** | **int** | The add-on&#39;s days as Stripe now has it (90 or 365); 30 for none. |
**retention_days** | **int** | The workspace&#39;s retention, in days. A longer one applies to every trace still stored. |
**retention_floor** | [**\Formyl\Model\RetentionFloor**](RetentionFloor.md) | The floor while it is in force; null otherwise. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
