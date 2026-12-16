# WorkspaceUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**WorkspaceId** | **string** | The workspace read, always the caller&#39;s own. | 
**Plan** | [**Plan**](Plan.md) |  | 
**EffectivePlan** | [**Plan**](Plan.md) |  | 
**Standing** | **string** | &#x60;past_due&#x60;: a payment failed, and Team&#39;s limits hold until &#x60;lapsesAt&#x60;. &#x60;lapsed&#x60;: unpaid for 14 days, so the workspace has Free&#39;s limits until it is paid. | 
**Comp** | **bool** | Team at no charge. | 
**UpgradeAvailable** | **bool** | Team can be bought (&#x60;createCheckout&#x60;) now. | 
**Limits** | [**WorkspaceUsageLimits**](WorkspaceUsageLimits.md) |  | 
**Period** | [**WorkspaceUsagePeriod**](WorkspaceUsagePeriod.md) |  | 
**PeriodSpans** | **int64** | The period&#39;s spans so far. | 
**MonthSpans** | **int64** | The calendar month&#39;s spans so far (UTC). | 
**RefusedSpans** | **map[string]int64** | What ingest refused or cut in the period, by reason (&#x60;ceiling&#x60;, &#x60;rate_limited&#x60;, …): spans, or requests for a request refused whole (&#x60;too_large&#x60;, &#x60;bad_request&#x60;). | 
**SubscriptionStatus** | **NullableString** | A paid Team&#39;s subscription, as Stripe last said (&#x60;active&#x60;, &#x60;past_due&#x60;, &#x60;canceled&#x60;, …); null otherwise. | 
**Resubscribe** | **bool** | Past due or lapsed, and the subscription is over: a new checkout gives Team back, not a card in the billing portal. | 
**PastDueSince** | Pointer to **time.Time** | When a payment first failed; present while past due or lapsed. | [optional] 
**LapsesAt** | Pointer to **time.Time** | 14 days after &#x60;pastDueSince&#x60;, when an unpaid Team gets Free&#39;s limits; present with it. | [optional] 
**RetentionAddonDays** | Pointer to **NullableInt64** | 1.41.0. A paid Team&#39;s longer-retention add-on, or a Team at no charge&#39;s longer retention (1.46.0), 90 or 365 days (&#x60;limits.retentionDays&#x60; is raised to it while Team&#39;s limits apply); null for none. Optional: absent from an older api. | [optional] 
**RetentionFloor** | Pointer to [**NullableRetentionFloor**](RetentionFloor.md) | 1.41.0. While a shortened retention&#39;s floor is in force, traces stored before &#x60;changedAt&#x60; are kept &#x60;days&#x60; days, until &#x60;until&#x60;; null otherwise. Optional: absent from an older api. | [optional] 
**Days** | [**[]UsageDay**](UsageDay.md) |  | 

## Methods

### NewWorkspaceUsage

`func NewWorkspaceUsage(workspaceId string, plan Plan, effectivePlan Plan, standing string, comp bool, upgradeAvailable bool, limits WorkspaceUsageLimits, period WorkspaceUsagePeriod, periodSpans int64, monthSpans int64, refusedSpans map[string]int64, subscriptionStatus NullableString, resubscribe bool, days []UsageDay, ) *WorkspaceUsage`

NewWorkspaceUsage instantiates a new WorkspaceUsage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewWorkspaceUsageWithDefaults

`func NewWorkspaceUsageWithDefaults() *WorkspaceUsage`

NewWorkspaceUsageWithDefaults instantiates a new WorkspaceUsage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetWorkspaceId

`func (o *WorkspaceUsage) GetWorkspaceId() string`

GetWorkspaceId returns the WorkspaceId field if non-nil, zero value otherwise.

### GetWorkspaceIdOk

`func (o *WorkspaceUsage) GetWorkspaceIdOk() (*string, bool)`

GetWorkspaceIdOk returns a tuple with the WorkspaceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWorkspaceId

`func (o *WorkspaceUsage) SetWorkspaceId(v string)`

SetWorkspaceId sets WorkspaceId field to given value.


### GetPlan

`func (o *WorkspaceUsage) GetPlan() Plan`

GetPlan returns the Plan field if non-nil, zero value otherwise.

### GetPlanOk

`func (o *WorkspaceUsage) GetPlanOk() (*Plan, bool)`

GetPlanOk returns a tuple with the Plan field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPlan

`func (o *WorkspaceUsage) SetPlan(v Plan)`

SetPlan sets Plan field to given value.


### GetEffectivePlan

`func (o *WorkspaceUsage) GetEffectivePlan() Plan`

GetEffectivePlan returns the EffectivePlan field if non-nil, zero value otherwise.

### GetEffectivePlanOk

`func (o *WorkspaceUsage) GetEffectivePlanOk() (*Plan, bool)`

GetEffectivePlanOk returns a tuple with the EffectivePlan field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEffectivePlan

`func (o *WorkspaceUsage) SetEffectivePlan(v Plan)`

SetEffectivePlan sets EffectivePlan field to given value.


### GetStanding

`func (o *WorkspaceUsage) GetStanding() string`

GetStanding returns the Standing field if non-nil, zero value otherwise.

### GetStandingOk

`func (o *WorkspaceUsage) GetStandingOk() (*string, bool)`

GetStandingOk returns a tuple with the Standing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStanding

`func (o *WorkspaceUsage) SetStanding(v string)`

SetStanding sets Standing field to given value.


### GetComp

`func (o *WorkspaceUsage) GetComp() bool`

GetComp returns the Comp field if non-nil, zero value otherwise.

### GetCompOk

`func (o *WorkspaceUsage) GetCompOk() (*bool, bool)`

GetCompOk returns a tuple with the Comp field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetComp

`func (o *WorkspaceUsage) SetComp(v bool)`

SetComp sets Comp field to given value.


### GetUpgradeAvailable

`func (o *WorkspaceUsage) GetUpgradeAvailable() bool`

GetUpgradeAvailable returns the UpgradeAvailable field if non-nil, zero value otherwise.

### GetUpgradeAvailableOk

`func (o *WorkspaceUsage) GetUpgradeAvailableOk() (*bool, bool)`

GetUpgradeAvailableOk returns a tuple with the UpgradeAvailable field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUpgradeAvailable

`func (o *WorkspaceUsage) SetUpgradeAvailable(v bool)`

SetUpgradeAvailable sets UpgradeAvailable field to given value.


### GetLimits

`func (o *WorkspaceUsage) GetLimits() WorkspaceUsageLimits`

GetLimits returns the Limits field if non-nil, zero value otherwise.

### GetLimitsOk

`func (o *WorkspaceUsage) GetLimitsOk() (*WorkspaceUsageLimits, bool)`

GetLimitsOk returns a tuple with the Limits field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimits

`func (o *WorkspaceUsage) SetLimits(v WorkspaceUsageLimits)`

SetLimits sets Limits field to given value.


### GetPeriod

`func (o *WorkspaceUsage) GetPeriod() WorkspaceUsagePeriod`

GetPeriod returns the Period field if non-nil, zero value otherwise.

### GetPeriodOk

`func (o *WorkspaceUsage) GetPeriodOk() (*WorkspaceUsagePeriod, bool)`

GetPeriodOk returns a tuple with the Period field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriod

`func (o *WorkspaceUsage) SetPeriod(v WorkspaceUsagePeriod)`

SetPeriod sets Period field to given value.


### GetPeriodSpans

`func (o *WorkspaceUsage) GetPeriodSpans() int64`

GetPeriodSpans returns the PeriodSpans field if non-nil, zero value otherwise.

### GetPeriodSpansOk

`func (o *WorkspaceUsage) GetPeriodSpansOk() (*int64, bool)`

GetPeriodSpansOk returns a tuple with the PeriodSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriodSpans

`func (o *WorkspaceUsage) SetPeriodSpans(v int64)`

SetPeriodSpans sets PeriodSpans field to given value.


### GetMonthSpans

`func (o *WorkspaceUsage) GetMonthSpans() int64`

GetMonthSpans returns the MonthSpans field if non-nil, zero value otherwise.

### GetMonthSpansOk

`func (o *WorkspaceUsage) GetMonthSpansOk() (*int64, bool)`

GetMonthSpansOk returns a tuple with the MonthSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMonthSpans

`func (o *WorkspaceUsage) SetMonthSpans(v int64)`

SetMonthSpans sets MonthSpans field to given value.


### GetRefusedSpans

`func (o *WorkspaceUsage) GetRefusedSpans() map[string]int64`

GetRefusedSpans returns the RefusedSpans field if non-nil, zero value otherwise.

### GetRefusedSpansOk

`func (o *WorkspaceUsage) GetRefusedSpansOk() (*map[string]int64, bool)`

GetRefusedSpansOk returns a tuple with the RefusedSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRefusedSpans

`func (o *WorkspaceUsage) SetRefusedSpans(v map[string]int64)`

SetRefusedSpans sets RefusedSpans field to given value.


### GetSubscriptionStatus

`func (o *WorkspaceUsage) GetSubscriptionStatus() string`

GetSubscriptionStatus returns the SubscriptionStatus field if non-nil, zero value otherwise.

### GetSubscriptionStatusOk

`func (o *WorkspaceUsage) GetSubscriptionStatusOk() (*string, bool)`

GetSubscriptionStatusOk returns a tuple with the SubscriptionStatus field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSubscriptionStatus

`func (o *WorkspaceUsage) SetSubscriptionStatus(v string)`

SetSubscriptionStatus sets SubscriptionStatus field to given value.


### SetSubscriptionStatusNil

`func (o *WorkspaceUsage) SetSubscriptionStatusNil(b bool)`

 SetSubscriptionStatusNil sets the value for SubscriptionStatus to be an explicit nil

### UnsetSubscriptionStatus
`func (o *WorkspaceUsage) UnsetSubscriptionStatus()`

UnsetSubscriptionStatus ensures that no value is present for SubscriptionStatus, not even an explicit nil
### GetResubscribe

`func (o *WorkspaceUsage) GetResubscribe() bool`

GetResubscribe returns the Resubscribe field if non-nil, zero value otherwise.

### GetResubscribeOk

`func (o *WorkspaceUsage) GetResubscribeOk() (*bool, bool)`

GetResubscribeOk returns a tuple with the Resubscribe field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResubscribe

`func (o *WorkspaceUsage) SetResubscribe(v bool)`

SetResubscribe sets Resubscribe field to given value.


### GetPastDueSince

`func (o *WorkspaceUsage) GetPastDueSince() time.Time`

GetPastDueSince returns the PastDueSince field if non-nil, zero value otherwise.

### GetPastDueSinceOk

`func (o *WorkspaceUsage) GetPastDueSinceOk() (*time.Time, bool)`

GetPastDueSinceOk returns a tuple with the PastDueSince field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPastDueSince

`func (o *WorkspaceUsage) SetPastDueSince(v time.Time)`

SetPastDueSince sets PastDueSince field to given value.

### HasPastDueSince

`func (o *WorkspaceUsage) HasPastDueSince() bool`

HasPastDueSince returns a boolean if a field has been set.

### GetLapsesAt

`func (o *WorkspaceUsage) GetLapsesAt() time.Time`

GetLapsesAt returns the LapsesAt field if non-nil, zero value otherwise.

### GetLapsesAtOk

`func (o *WorkspaceUsage) GetLapsesAtOk() (*time.Time, bool)`

GetLapsesAtOk returns a tuple with the LapsesAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLapsesAt

`func (o *WorkspaceUsage) SetLapsesAt(v time.Time)`

SetLapsesAt sets LapsesAt field to given value.

### HasLapsesAt

`func (o *WorkspaceUsage) HasLapsesAt() bool`

HasLapsesAt returns a boolean if a field has been set.

### GetRetentionAddonDays

`func (o *WorkspaceUsage) GetRetentionAddonDays() int64`

GetRetentionAddonDays returns the RetentionAddonDays field if non-nil, zero value otherwise.

### GetRetentionAddonDaysOk

`func (o *WorkspaceUsage) GetRetentionAddonDaysOk() (*int64, bool)`

GetRetentionAddonDaysOk returns a tuple with the RetentionAddonDays field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRetentionAddonDays

`func (o *WorkspaceUsage) SetRetentionAddonDays(v int64)`

SetRetentionAddonDays sets RetentionAddonDays field to given value.

### HasRetentionAddonDays

`func (o *WorkspaceUsage) HasRetentionAddonDays() bool`

HasRetentionAddonDays returns a boolean if a field has been set.

### SetRetentionAddonDaysNil

`func (o *WorkspaceUsage) SetRetentionAddonDaysNil(b bool)`

 SetRetentionAddonDaysNil sets the value for RetentionAddonDays to be an explicit nil

### UnsetRetentionAddonDays
`func (o *WorkspaceUsage) UnsetRetentionAddonDays()`

UnsetRetentionAddonDays ensures that no value is present for RetentionAddonDays, not even an explicit nil
### GetRetentionFloor

`func (o *WorkspaceUsage) GetRetentionFloor() RetentionFloor`

GetRetentionFloor returns the RetentionFloor field if non-nil, zero value otherwise.

### GetRetentionFloorOk

`func (o *WorkspaceUsage) GetRetentionFloorOk() (*RetentionFloor, bool)`

GetRetentionFloorOk returns a tuple with the RetentionFloor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRetentionFloor

`func (o *WorkspaceUsage) SetRetentionFloor(v RetentionFloor)`

SetRetentionFloor sets RetentionFloor field to given value.

### HasRetentionFloor

`func (o *WorkspaceUsage) HasRetentionFloor() bool`

HasRetentionFloor returns a boolean if a field has been set.

### SetRetentionFloorNil

`func (o *WorkspaceUsage) SetRetentionFloorNil(b bool)`

 SetRetentionFloorNil sets the value for RetentionFloor to be an explicit nil

### UnsetRetentionFloor
`func (o *WorkspaceUsage) UnsetRetentionFloor()`

UnsetRetentionFloor ensures that no value is present for RetentionFloor, not even an explicit nil
### GetDays

`func (o *WorkspaceUsage) GetDays() []UsageDay`

GetDays returns the Days field if non-nil, zero value otherwise.

### GetDaysOk

`func (o *WorkspaceUsage) GetDaysOk() (*[]UsageDay, bool)`

GetDaysOk returns a tuple with the Days field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDays

`func (o *WorkspaceUsage) SetDays(v []UsageDay)`

SetDays sets Days field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


