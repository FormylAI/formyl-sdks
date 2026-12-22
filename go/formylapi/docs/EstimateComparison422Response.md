# EstimateComparison422Response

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
**Metric** | **string** | The metric, as sent. | 
**Parameter** | **string** | The parameter: &#x60;over&#x60; or &#x60;under&#x60;. | 

## Methods

### NewEstimateComparison422Response

`func NewEstimateComparison422Response(error_ string, metric string, parameter string, ) *EstimateComparison422Response`

NewEstimateComparison422Response instantiates a new EstimateComparison422Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateComparison422ResponseWithDefaults

`func NewEstimateComparison422ResponseWithDefaults() *EstimateComparison422Response`

NewEstimateComparison422ResponseWithDefaults instantiates a new EstimateComparison422Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *EstimateComparison422Response) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *EstimateComparison422Response) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *EstimateComparison422Response) SetError(v string)`

SetError sets Error field to given value.


### GetCandidates

`func (o *EstimateComparison422Response) GetCandidates() []string`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *EstimateComparison422Response) GetCandidatesOk() (*[]string, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *EstimateComparison422Response) SetCandidates(v []string)`

SetCandidates sets Candidates field to given value.

### HasCandidates

`func (o *EstimateComparison422Response) HasCandidates() bool`

HasCandidates returns a boolean if a field has been set.

### GetRuns

`func (o *EstimateComparison422Response) GetRuns() []RefusedRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *EstimateComparison422Response) GetRunsOk() (*[]RefusedRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *EstimateComparison422Response) SetRuns(v []RefusedRun)`

SetRuns sets Runs field to given value.

### HasRuns

`func (o *EstimateComparison422Response) HasRuns() bool`

HasRuns returns a boolean if a field has been set.

### GetLimit

`func (o *EstimateComparison422Response) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *EstimateComparison422Response) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *EstimateComparison422Response) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *EstimateComparison422Response) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetSize

`func (o *EstimateComparison422Response) GetSize() int64`

GetSize returns the Size field if non-nil, zero value otherwise.

### GetSizeOk

`func (o *EstimateComparison422Response) GetSizeOk() (*int64, bool)`

GetSizeOk returns a tuple with the Size field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSize

`func (o *EstimateComparison422Response) SetSize(v int64)`

SetSize sets Size field to given value.

### HasSize

`func (o *EstimateComparison422Response) HasSize() bool`

HasSize returns a boolean if a field has been set.

### GetUnit

`func (o *EstimateComparison422Response) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *EstimateComparison422Response) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *EstimateComparison422Response) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *EstimateComparison422Response) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### GetNarrowWith

`func (o *EstimateComparison422Response) GetNarrowWith() []string`

GetNarrowWith returns the NarrowWith field if non-nil, zero value otherwise.

### GetNarrowWithOk

`func (o *EstimateComparison422Response) GetNarrowWithOk() (*[]string, bool)`

GetNarrowWithOk returns a tuple with the NarrowWith field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNarrowWith

`func (o *EstimateComparison422Response) SetNarrowWith(v []string)`

SetNarrowWith sets NarrowWith field to given value.

### HasNarrowWith

`func (o *EstimateComparison422Response) HasNarrowWith() bool`

HasNarrowWith returns a boolean if a field has been set.

### GetScorers

`func (o *EstimateComparison422Response) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *EstimateComparison422Response) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *EstimateComparison422Response) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *EstimateComparison422Response) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetMetric

`func (o *EstimateComparison422Response) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *EstimateComparison422Response) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *EstimateComparison422Response) SetMetric(v string)`

SetMetric sets Metric field to given value.


### GetParameter

`func (o *EstimateComparison422Response) GetParameter() string`

GetParameter returns the Parameter field if non-nil, zero value otherwise.

### GetParameterOk

`func (o *EstimateComparison422Response) GetParameterOk() (*string, bool)`

GetParameterOk returns a tuple with the Parameter field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParameter

`func (o *EstimateComparison422Response) SetParameter(v string)`

SetParameter sets Parameter field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


