# WorkspaceUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**workspace_id** | **uuid::Uuid** | The workspace read, always the caller's own. | 
**plan** | [**models::Plan**](Plan.md) |  | 
**effective_plan** | [**models::Plan**](Plan.md) |  | 
**standing** | **Standing** | `past_due`: a payment failed, and Team's limits hold until `lapsesAt`. `lapsed`: unpaid for 14 days, so the workspace has Free's limits until it is paid. (enum: ok, past_due, lapsed) | 
**comp** | **bool** | Team at no charge. | 
**upgrade_available** | **bool** | Team can be bought (`createCheckout`) now. | 
**limits** | [**models::WorkspaceUsageLimits**](WorkspaceUsageLimits.md) |  | 
**period** | [**models::WorkspaceUsagePeriod**](WorkspaceUsagePeriod.md) |  | 
**period_spans** | **i64** | The period's spans so far. | 
**month_spans** | **i64** | The calendar month's spans so far (UTC). | 
**refused_spans** | **std::collections::HashMap<String, i64>** | What ingest refused or cut in the period, by reason (`ceiling`, `rate_limited`, …): spans, or requests for a request refused whole (`too_large`, `bad_request`). | 
**subscription_status** | Option<**String**> | A paid Team's subscription, as Stripe last said (`active`, `past_due`, `canceled`, …); null otherwise. | 
**resubscribe** | **bool** | Past due or lapsed, and the subscription is over: a new checkout gives Team back, not a card in the billing portal. | 
**past_due_since** | Option<**chrono::DateTime<chrono::FixedOffset>**> | When a payment first failed; present while past due or lapsed. | [optional]
**lapses_at** | Option<**chrono::DateTime<chrono::FixedOffset>**> | 14 days after `pastDueSince`, when an unpaid Team gets Free's limits; present with it. | [optional]
**retention_addon_days** | Option<**i64**> | 1.41.0. A paid Team's longer-retention add-on, or a Team at no charge's longer retention (1.46.0), 90 or 365 days (`limits.retentionDays` is raised to it while Team's limits apply); null for none. Optional: absent from an older api. | [optional]
**retention_floor** | Option<[**models::RetentionFloor**](RetentionFloor.md)> | 1.41.0. While a shortened retention's floor is in force, traces stored before `changedAt` are kept `days` days, until `until`; null otherwise. Optional: absent from an older api. | [optional]
**days** | [**Vec<models::UsageDay>**](UsageDay.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


