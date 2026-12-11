# WorkspaceUsageLimits

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**IncludedSpans** | **NullableInt64** | Spans a period includes (Team&#39;s are billed past them); null where none are counted. | 
**MonthlyCeiling** | **int64** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. | 
**Projects** | **NullableInt64** | The most projects; null for no limit. | 
**RetentionDays** | **int64** |  | 
**JudgeConcurrency** | **int64** | How many judges score at once. | 

## Methods

### NewWorkspaceUsageLimits

`func NewWorkspaceUsageLimits(includedSpans NullableInt64, monthlyCeiling int64, projects NullableInt64, retentionDays int64, judgeConcurrency int64, ) *WorkspaceUsageLimits`

NewWorkspaceUsageLimits instantiates a new WorkspaceUsageLimits object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewWorkspaceUsageLimitsWithDefaults

`func NewWorkspaceUsageLimitsWithDefaults() *WorkspaceUsageLimits`

NewWorkspaceUsageLimitsWithDefaults instantiates a new WorkspaceUsageLimits object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetIncludedSpans

`func (o *WorkspaceUsageLimits) GetIncludedSpans() int64`

GetIncludedSpans returns the IncludedSpans field if non-nil, zero value otherwise.

### GetIncludedSpansOk

`func (o *WorkspaceUsageLimits) GetIncludedSpansOk() (*int64, bool)`

GetIncludedSpansOk returns a tuple with the IncludedSpans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetIncludedSpans

`func (o *WorkspaceUsageLimits) SetIncludedSpans(v int64)`

SetIncludedSpans sets IncludedSpans field to given value.


### SetIncludedSpansNil

`func (o *WorkspaceUsageLimits) SetIncludedSpansNil(b bool)`

 SetIncludedSpansNil sets the value for IncludedSpans to be an explicit nil

### UnsetIncludedSpans
`func (o *WorkspaceUsageLimits) UnsetIncludedSpans()`

UnsetIncludedSpans ensures that no value is present for IncludedSpans, not even an explicit nil
### GetMonthlyCeiling

`func (o *WorkspaceUsageLimits) GetMonthlyCeiling() int64`

GetMonthlyCeiling returns the MonthlyCeiling field if non-nil, zero value otherwise.

### GetMonthlyCeilingOk

`func (o *WorkspaceUsageLimits) GetMonthlyCeilingOk() (*int64, bool)`

GetMonthlyCeilingOk returns a tuple with the MonthlyCeiling field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMonthlyCeiling

`func (o *WorkspaceUsageLimits) SetMonthlyCeiling(v int64)`

SetMonthlyCeiling sets MonthlyCeiling field to given value.


### GetProjects

`func (o *WorkspaceUsageLimits) GetProjects() int64`

GetProjects returns the Projects field if non-nil, zero value otherwise.

### GetProjectsOk

`func (o *WorkspaceUsageLimits) GetProjectsOk() (*int64, bool)`

GetProjectsOk returns a tuple with the Projects field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjects

`func (o *WorkspaceUsageLimits) SetProjects(v int64)`

SetProjects sets Projects field to given value.


### SetProjectsNil

`func (o *WorkspaceUsageLimits) SetProjectsNil(b bool)`

 SetProjectsNil sets the value for Projects to be an explicit nil

### UnsetProjects
`func (o *WorkspaceUsageLimits) UnsetProjects()`

UnsetProjects ensures that no value is present for Projects, not even an explicit nil
### GetRetentionDays

`func (o *WorkspaceUsageLimits) GetRetentionDays() int64`

GetRetentionDays returns the RetentionDays field if non-nil, zero value otherwise.

### GetRetentionDaysOk

`func (o *WorkspaceUsageLimits) GetRetentionDaysOk() (*int64, bool)`

GetRetentionDaysOk returns a tuple with the RetentionDays field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRetentionDays

`func (o *WorkspaceUsageLimits) SetRetentionDays(v int64)`

SetRetentionDays sets RetentionDays field to given value.


### GetJudgeConcurrency

`func (o *WorkspaceUsageLimits) GetJudgeConcurrency() int64`

GetJudgeConcurrency returns the JudgeConcurrency field if non-nil, zero value otherwise.

### GetJudgeConcurrencyOk

`func (o *WorkspaceUsageLimits) GetJudgeConcurrencyOk() (*int64, bool)`

GetJudgeConcurrencyOk returns a tuple with the JudgeConcurrency field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudgeConcurrency

`func (o *WorkspaceUsageLimits) SetJudgeConcurrency(v int64)`

SetJudgeConcurrency sets JudgeConcurrency field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


