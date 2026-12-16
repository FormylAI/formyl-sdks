# WorkspaceUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**workspace_id** | **string** | The workspace read, always the caller&#39;s own. |
**plan** | [**\Formyl\Model\Plan**](Plan.md) |  |
**effective_plan** | [**\Formyl\Model\Plan**](Plan.md) |  |
**standing** | **string** | &#x60;past_due&#x60;: a payment failed, and Team&#39;s limits hold until &#x60;lapsesAt&#x60;. &#x60;lapsed&#x60;: unpaid for 14 days, so the workspace has Free&#39;s limits until it is paid. |
**comp** | **bool** | Team at no charge. |
**upgrade_available** | **bool** | Team can be bought (&#x60;createCheckout&#x60;) now. |
**limits** | [**\Formyl\Model\WorkspaceUsageLimits**](WorkspaceUsageLimits.md) |  |
**period** | [**\Formyl\Model\WorkspaceUsagePeriod**](WorkspaceUsagePeriod.md) |  |
**period_spans** | **int** | The period&#39;s spans so far. |
**month_spans** | **int** | The calendar month&#39;s spans so far (UTC). |
**refused_spans** | **array<string,int>** | What ingest refused or cut in the period, by reason (&#x60;ceiling&#x60;, &#x60;rate_limited&#x60;, …): spans, or requests for a request refused whole (&#x60;too_large&#x60;, &#x60;bad_request&#x60;). |
**subscription_status** | **string** | A paid Team&#39;s subscription, as Stripe last said (&#x60;active&#x60;, &#x60;past_due&#x60;, &#x60;canceled&#x60;, …); null otherwise. |
**resubscribe** | **bool** | Past due or lapsed, and the subscription is over: a new checkout gives Team back, not a card in the billing portal. |
**past_due_since** | **\DateTime** | When a payment first failed; present while past due or lapsed. | [optional]
**lapses_at** | **\DateTime** | 14 days after &#x60;pastDueSince&#x60;, when an unpaid Team gets Free&#39;s limits; present with it. | [optional]
**retention_addon_days** | **int** | 1.41.0. A paid Team&#39;s longer-retention add-on, or a Team at no charge&#39;s longer retention (1.46.0), 90 or 365 days (&#x60;limits.retentionDays&#x60; is raised to it while Team&#39;s limits apply); null for none. Optional: absent from an older api. | [optional]
**retention_floor** | [**\Formyl\Model\RetentionFloor**](RetentionFloor.md) | 1.41.0. While a shortened retention&#39;s floor is in force, traces stored before &#x60;changedAt&#x60; are kept &#x60;days&#x60; days, until &#x60;until&#x60;; null otherwise. Optional: absent from an older api. | [optional]
**days** | [**\Formyl\Model\UsageDay[]**](UsageDay.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
