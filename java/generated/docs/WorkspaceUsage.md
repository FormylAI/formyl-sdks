

# WorkspaceUsage

A workspace's plan and usage (1.40.0). `plan` is the workspace's plan and `effectivePlan` the plan whose limits apply (`free` while a Team is `lapsed`). A Team at no charge (`comp`) is never past due.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**workspaceId** | **UUID** | The workspace read, always the caller&#39;s own. |  |
|**plan** | **Plan** |  |  |
|**effectivePlan** | **Plan** |  |  |
|**standing** | [**StandingEnum**](#StandingEnum) | &#x60;past_due&#x60;: a payment failed, and Team&#39;s limits hold until &#x60;lapsesAt&#x60;. &#x60;lapsed&#x60;: unpaid for 14 days, so the workspace has Free&#39;s limits until it is paid. |  |
|**comp** | **Boolean** | Team at no charge. |  |
|**upgradeAvailable** | **Boolean** | Team can be bought (&#x60;createCheckout&#x60;) now. |  |
|**limits** | [**WorkspaceUsageLimits**](WorkspaceUsageLimits.md) |  |  |
|**period** | [**WorkspaceUsagePeriod**](WorkspaceUsagePeriod.md) |  |  |
|**periodSpans** | **Long** | The period&#39;s spans so far. |  |
|**monthSpans** | **Long** | The calendar month&#39;s spans so far (UTC). |  |
|**refusedSpans** | **Map&lt;String, Long&gt;** | What ingest refused or cut in the period, by reason (&#x60;ceiling&#x60;, &#x60;rate_limited&#x60;, …): spans, or requests for a request refused whole (&#x60;too_large&#x60;, &#x60;bad_request&#x60;). |  |
|**subscriptionStatus** | **String** | A paid Team&#39;s subscription, as Stripe last said (&#x60;active&#x60;, &#x60;past_due&#x60;, &#x60;canceled&#x60;, …); null otherwise. |  |
|**resubscribe** | **Boolean** | Past due or lapsed, and the subscription is over: a new checkout gives Team back, not a card in the billing portal. |  |
|**pastDueSince** | **OffsetDateTime** | When a payment first failed; present while past due or lapsed. |  [optional] |
|**lapsesAt** | **OffsetDateTime** | 14 days after &#x60;pastDueSince&#x60;, when an unpaid Team gets Free&#39;s limits; present with it. |  [optional] |
|**retentionAddonDays** | **Long** | 1.41.0. A paid Team&#39;s longer-retention add-on, or a Team at no charge&#39;s longer retention (1.46.0), 90 or 365 days (&#x60;limits.retentionDays&#x60; is raised to it while Team&#39;s limits apply); null for none. Optional: absent from an older api. |  [optional] |
|**retentionFloor** | [**RetentionFloor**](RetentionFloor.md) | 1.41.0. While a shortened retention&#39;s floor is in force, traces stored before &#x60;changedAt&#x60; are kept &#x60;days&#x60; days, until &#x60;until&#x60;; null otherwise. Optional: absent from an older api. |  [optional] |
|**days** | [**List&lt;UsageDay&gt;**](UsageDay.md) |  |  |



## Enum: StandingEnum

| Name | Value |
|---- | -----|
| OK | &quot;ok&quot; |
| PAST_DUE | &quot;past_due&quot; |
| LAPSED | &quot;lapsed&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



