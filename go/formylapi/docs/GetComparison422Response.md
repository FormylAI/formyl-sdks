# GetComparison422Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Candidates** | Pointer to **[]string** | For &#x60;dataset_versions_differ&#x60;, the candidates whose version is not the baseline&#39;s. | [optional] 
**Runs** | Pointer to [**[]RefusedRun**](RefusedRun.md) | 1.58.0. For &#x60;dataset_versions_differ&#x60;, the baseline first, then each candidate whose version is not the baseline&#39;s, each with its dataset, version, case count and &#x60;reasons&#x60;. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;too_many_shares&#x60;, the most shares. | [optional] 
**Size** | Pointer to **int64** | For &#x60;comparison_too_large&#x60; and &#x60;too_many_metrics&#x60;, what was asked; for &#x60;case_verdicts&#x60;, the count when the limit was passed, so at least that many. | [optional] 
**Unit** | Pointer to **string** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count. | [optional] 
**NarrowWith** | Pointer to **[]string** | For the limits, the ways to ask for less: fewer &#x60;candidate&#x60;s, only some &#x60;scorer&#x60;s, or &#x60;metrics&#x3D;none&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; asked (1.63.0), never &#x60;metrics&#x3D;none&#x60;, which is a 400 with them: &#x60;too_many_metrics&#x60; then offers none. | [optional] 
**Scorers** | Pointer to **[]string** | For &#x60;unknown_scorer&#x60; and &#x60;scorer_not_compared&#x60;, the scorers as sent that are not the runs&#39;. | [optional] 
**GroupBy** | Pointer to **string** | For &#x60;unknown_group_key&#x60;, the key as sent. | [optional] 
**Parameter** | Pointer to **string** | For &#x60;invalid_threshold&#x60;, the parameter: &#x60;over&#x60; or &#x60;under&#x60;. | [optional] 

## Methods

### NewGetComparison422Response

`func NewGetComparison422Response(error_ string, ) *GetComparison422Response`

NewGetComparison422Response instantiates a new GetComparison422Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGetComparison422ResponseWithDefaults

`func NewGetComparison422ResponseWithDefaults() *GetComparison422Response`

NewGetComparison422ResponseWithDefaults instantiates a new GetComparison422Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *GetComparison422Response) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *GetComparison422Response) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *GetComparison422Response) SetError(v string)`

SetError sets Error field to given value.


### GetCandidates

`func (o *GetComparison422Response) GetCandidates() []string`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *GetComparison422Response) GetCandidatesOk() (*[]string, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *GetComparison422Response) SetCandidates(v []string)`

SetCandidates sets Candidates field to given value.

### HasCandidates

`func (o *GetComparison422Response) HasCandidates() bool`

HasCandidates returns a boolean if a field has been set.

### GetRuns

`func (o *GetComparison422Response) GetRuns() []RefusedRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *GetComparison422Response) GetRunsOk() (*[]RefusedRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *GetComparison422Response) SetRuns(v []RefusedRun)`

SetRuns sets Runs field to given value.

### HasRuns

`func (o *GetComparison422Response) HasRuns() bool`

HasRuns returns a boolean if a field has been set.

### GetLimit

`func (o *GetComparison422Response) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *GetComparison422Response) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *GetComparison422Response) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *GetComparison422Response) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetSize

`func (o *GetComparison422Response) GetSize() int64`

GetSize returns the Size field if non-nil, zero value otherwise.

### GetSizeOk

`func (o *GetComparison422Response) GetSizeOk() (*int64, bool)`

GetSizeOk returns a tuple with the Size field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSize

`func (o *GetComparison422Response) SetSize(v int64)`

SetSize sets Size field to given value.

### HasSize

`func (o *GetComparison422Response) HasSize() bool`

HasSize returns a boolean if a field has been set.

### GetUnit

`func (o *GetComparison422Response) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *GetComparison422Response) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *GetComparison422Response) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *GetComparison422Response) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### GetNarrowWith

`func (o *GetComparison422Response) GetNarrowWith() []string`

GetNarrowWith returns the NarrowWith field if non-nil, zero value otherwise.

### GetNarrowWithOk

`func (o *GetComparison422Response) GetNarrowWithOk() (*[]string, bool)`

GetNarrowWithOk returns a tuple with the NarrowWith field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNarrowWith

`func (o *GetComparison422Response) SetNarrowWith(v []string)`

SetNarrowWith sets NarrowWith field to given value.

### HasNarrowWith

`func (o *GetComparison422Response) HasNarrowWith() bool`

HasNarrowWith returns a boolean if a field has been set.

### GetScorers

`func (o *GetComparison422Response) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *GetComparison422Response) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *GetComparison422Response) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *GetComparison422Response) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetGroupBy

`func (o *GetComparison422Response) GetGroupBy() string`

GetGroupBy returns the GroupBy field if non-nil, zero value otherwise.

### GetGroupByOk

`func (o *GetComparison422Response) GetGroupByOk() (*string, bool)`

GetGroupByOk returns a tuple with the GroupBy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGroupBy

`func (o *GetComparison422Response) SetGroupBy(v string)`

SetGroupBy sets GroupBy field to given value.

### HasGroupBy

`func (o *GetComparison422Response) HasGroupBy() bool`

HasGroupBy returns a boolean if a field has been set.

### GetParameter

`func (o *GetComparison422Response) GetParameter() string`

GetParameter returns the Parameter field if non-nil, zero value otherwise.

### GetParameterOk

`func (o *GetComparison422Response) GetParameterOk() (*string, bool)`

GetParameterOk returns a tuple with the Parameter field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParameter

`func (o *GetComparison422Response) SetParameter(v string)`

SetParameter sets Parameter field to given value.

### HasParameter

`func (o *GetComparison422Response) HasParameter() bool`

HasParameter returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


