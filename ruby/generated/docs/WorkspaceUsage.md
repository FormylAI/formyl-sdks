# Formyl::WorkspaceUsage

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **workspace_id** | **String** | The workspace read, always the caller&#39;s own. |  |
| **plan** | [**Plan**](Plan.md) |  |  |
| **effective_plan** | [**Plan**](Plan.md) |  |  |
| **standing** | [**WorkspaceUsageStanding**](WorkspaceUsageStanding.md) |  |  |
| **comp** | **Boolean** | Team at no charge. |  |
| **upgrade_available** | **Boolean** | Team can be bought (&#x60;createCheckout&#x60;) now. |  |
| **limits** | [**WorkspaceUsageLimits**](WorkspaceUsageLimits.md) |  |  |
| **period** | [**WorkspaceUsagePeriod**](WorkspaceUsagePeriod.md) |  |  |
| **period_spans** | **Integer** | The period&#39;s spans so far. |  |
| **month_spans** | **Integer** | The calendar month&#39;s spans so far (UTC). |  |
| **refused_spans** | **Hash&lt;String, Integer&gt;** | What ingest refused or cut in the period, by reason (&#x60;ceiling&#x60;, &#x60;rate_limited&#x60;, …): spans, or requests for a request refused whole (&#x60;too_large&#x60;, &#x60;bad_request&#x60;). |  |
| **subscription_status** | **String** | A paid Team&#39;s subscription, as Stripe last said (&#x60;active&#x60;, &#x60;past_due&#x60;, &#x60;canceled&#x60;, …); null otherwise. |  |
| **resubscribe** | **Boolean** | Past due or lapsed, and the subscription is over: a new checkout gives Team back, not a card in the billing portal. |  |
| **past_due_since** | **Time** | When a payment first failed; present while past due or lapsed. | [optional] |
| **lapses_at** | **Time** | 14 days after &#x60;pastDueSince&#x60;, when an unpaid Team gets Free&#39;s limits; present with it. | [optional] |
| **retention_addon_days** | **Integer** | 1.41.0. A paid Team&#39;s longer-retention add-on, or a Team at no charge&#39;s longer retention (1.46.0), 90 or 365 days (&#x60;limits.retentionDays&#x60; is raised to it while Team&#39;s limits apply); null for none. Optional: absent from an older api. | [optional] |
| **retention_floor** | [**RetentionFloor**](RetentionFloor.md) | 1.41.0. While a shortened retention&#39;s floor is in force, traces stored before &#x60;changedAt&#x60; are kept &#x60;days&#x60; days, until &#x60;until&#x60;; null otherwise. Optional: absent from an older api. | [optional] |
| **days** | [**Array&lt;UsageDay&gt;**](UsageDay.md) |  |  |

