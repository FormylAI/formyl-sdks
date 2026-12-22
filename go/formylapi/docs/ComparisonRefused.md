# ComparisonRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Candidates** | Pointer to **[]string** | For &#x60;dataset_versions_differ&#x60;, the candidates whose version is not the baseline&#39;s. | [optional] 
**Runs** | Pointer to [**[]RefusedRun**](RefusedRun.md) | 1.58.0. For &#x60;dataset_versions_differ&#x60;, the baseline first, then each candidate whose version is not the baseline&#39;s, each with its dataset, version, case count and &#x60;reasons&#x60;. | [optional] 
**Limit** | Pointer to **int64** | The limit, for the limits. | [optional] 
**Size** | Pointer to **int64** | For &#x60;comparison_too_large&#x60; and &#x60;too_many_metrics&#x60;, what was asked; for &#x60;case_verdicts&#x60;, the count when the limit was passed, so at least that many. | [optional] 
**Unit** | Pointer to **string** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count. | [optional] 
**NarrowWith** | Pointer to **[]string** | For the limits, the ways to ask for less: fewer &#x60;candidate&#x60;s, only some &#x60;scorer&#x60;s, or &#x60;metrics&#x3D;none&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; asked (1.63.0), never &#x60;metrics&#x3D;none&#x60;, which is a 400 with them: &#x60;too_many_metrics&#x60; then offers none. | [optional] 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorers as sent that are not the runs&#39;. | [optional] 

## Methods

### NewComparisonRefused

`func NewComparisonRefused(error_ string, ) *ComparisonRefused`

NewComparisonRefused instantiates a new ComparisonRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonRefusedWithDefaults

`func NewComparisonRefusedWithDefaults() *ComparisonRefused`

NewComparisonRefusedWithDefaults instantiates a new ComparisonRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ComparisonRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ComparisonRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ComparisonRefused) SetError(v string)`

SetError sets Error field to given value.


### GetCandidates

`func (o *ComparisonRefused) GetCandidates() []string`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *ComparisonRefused) GetCandidatesOk() (*[]string, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *ComparisonRefused) SetCandidates(v []string)`

SetCandidates sets Candidates field to given value.

### HasCandidates

`func (o *ComparisonRefused) HasCandidates() bool`

HasCandidates returns a boolean if a field has been set.

### GetRuns

`func (o *ComparisonRefused) GetRuns() []RefusedRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *ComparisonRefused) GetRunsOk() (*[]RefusedRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *ComparisonRefused) SetRuns(v []RefusedRun)`

SetRuns sets Runs field to given value.

### HasRuns

`func (o *ComparisonRefused) HasRuns() bool`

HasRuns returns a boolean if a field has been set.

### GetLimit

`func (o *ComparisonRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ComparisonRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ComparisonRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *ComparisonRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetSize

`func (o *ComparisonRefused) GetSize() int64`

GetSize returns the Size field if non-nil, zero value otherwise.

### GetSizeOk

`func (o *ComparisonRefused) GetSizeOk() (*int64, bool)`

GetSizeOk returns a tuple with the Size field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSize

`func (o *ComparisonRefused) SetSize(v int64)`

SetSize sets Size field to given value.

### HasSize

`func (o *ComparisonRefused) HasSize() bool`

HasSize returns a boolean if a field has been set.

### GetUnit

`func (o *ComparisonRefused) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *ComparisonRefused) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *ComparisonRefused) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *ComparisonRefused) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### GetNarrowWith

`func (o *ComparisonRefused) GetNarrowWith() []string`

GetNarrowWith returns the NarrowWith field if non-nil, zero value otherwise.

### GetNarrowWithOk

`func (o *ComparisonRefused) GetNarrowWithOk() (*[]string, bool)`

GetNarrowWithOk returns a tuple with the NarrowWith field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNarrowWith

`func (o *ComparisonRefused) SetNarrowWith(v []string)`

SetNarrowWith sets NarrowWith field to given value.

### HasNarrowWith

`func (o *ComparisonRefused) HasNarrowWith() bool`

HasNarrowWith returns a boolean if a field has been set.

### GetScorers

`func (o *ComparisonRefused) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *ComparisonRefused) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *ComparisonRefused) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *ComparisonRefused) HasScorers() bool`

HasScorers returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


