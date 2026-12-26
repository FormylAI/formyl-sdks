# CaseChangesRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorer as sent. | [optional] 
**Metric** | Pointer to **string** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. | [optional] 
**Parameter** | Pointer to **string** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. | [optional] 
**Candidates** | Pointer to **[]string** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. | [optional] 
**Runs** | Pointer to [**[]RefusedRun**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;comparison_too_large&#x60;, the limit. | [optional] 
**Size** | Pointer to **int64** | For &#x60;comparison_too_large&#x60;, what was asked. | [optional] 
**Unit** | Pointer to **string** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count: &#x60;trial_values&#x60;, or &#x60;case_changes_bytes&#x60;, the answer&#39;s bytes. A plain string, not an enum. | [optional] 
**NarrowWith** | Pointer to **[]string** | For &#x60;comparison_too_large&#x60;, as &#x60;ComparisonRefused.narrowWith&#x60;; empty for a metric&#39;s cases or the byte budget. | [optional] 

## Methods

### NewCaseChangesRefused

`func NewCaseChangesRefused(error_ string, ) *CaseChangesRefused`

NewCaseChangesRefused instantiates a new CaseChangesRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseChangesRefusedWithDefaults

`func NewCaseChangesRefusedWithDefaults() *CaseChangesRefused`

NewCaseChangesRefusedWithDefaults instantiates a new CaseChangesRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *CaseChangesRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CaseChangesRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CaseChangesRefused) SetError(v string)`

SetError sets Error field to given value.


### GetScorers

`func (o *CaseChangesRefused) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *CaseChangesRefused) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *CaseChangesRefused) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *CaseChangesRefused) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetMetric

`func (o *CaseChangesRefused) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *CaseChangesRefused) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *CaseChangesRefused) SetMetric(v string)`

SetMetric sets Metric field to given value.

### HasMetric

`func (o *CaseChangesRefused) HasMetric() bool`

HasMetric returns a boolean if a field has been set.

### GetParameter

`func (o *CaseChangesRefused) GetParameter() string`

GetParameter returns the Parameter field if non-nil, zero value otherwise.

### GetParameterOk

`func (o *CaseChangesRefused) GetParameterOk() (*string, bool)`

GetParameterOk returns a tuple with the Parameter field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParameter

`func (o *CaseChangesRefused) SetParameter(v string)`

SetParameter sets Parameter field to given value.

### HasParameter

`func (o *CaseChangesRefused) HasParameter() bool`

HasParameter returns a boolean if a field has been set.

### GetCandidates

`func (o *CaseChangesRefused) GetCandidates() []string`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *CaseChangesRefused) GetCandidatesOk() (*[]string, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *CaseChangesRefused) SetCandidates(v []string)`

SetCandidates sets Candidates field to given value.

### HasCandidates

`func (o *CaseChangesRefused) HasCandidates() bool`

HasCandidates returns a boolean if a field has been set.

### GetRuns

`func (o *CaseChangesRefused) GetRuns() []RefusedRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *CaseChangesRefused) GetRunsOk() (*[]RefusedRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *CaseChangesRefused) SetRuns(v []RefusedRun)`

SetRuns sets Runs field to given value.

### HasRuns

`func (o *CaseChangesRefused) HasRuns() bool`

HasRuns returns a boolean if a field has been set.

### GetLimit

`func (o *CaseChangesRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *CaseChangesRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *CaseChangesRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *CaseChangesRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetSize

`func (o *CaseChangesRefused) GetSize() int64`

GetSize returns the Size field if non-nil, zero value otherwise.

### GetSizeOk

`func (o *CaseChangesRefused) GetSizeOk() (*int64, bool)`

GetSizeOk returns a tuple with the Size field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSize

`func (o *CaseChangesRefused) SetSize(v int64)`

SetSize sets Size field to given value.

### HasSize

`func (o *CaseChangesRefused) HasSize() bool`

HasSize returns a boolean if a field has been set.

### GetUnit

`func (o *CaseChangesRefused) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *CaseChangesRefused) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *CaseChangesRefused) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *CaseChangesRefused) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### GetNarrowWith

`func (o *CaseChangesRefused) GetNarrowWith() []string`

GetNarrowWith returns the NarrowWith field if non-nil, zero value otherwise.

### GetNarrowWithOk

`func (o *CaseChangesRefused) GetNarrowWithOk() (*[]string, bool)`

GetNarrowWithOk returns a tuple with the NarrowWith field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNarrowWith

`func (o *CaseChangesRefused) SetNarrowWith(v []string)`

SetNarrowWith sets NarrowWith field to given value.

### HasNarrowWith

`func (o *CaseChangesRefused) HasNarrowWith() bool`

HasNarrowWith returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


