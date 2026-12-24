# MetricCaseRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Metric** | Pointer to **string** | For &#x60;unknown_metric&#x60; and &#x60;metric_not_compared&#x60;, the metric asked. | [optional] 
**Parameter** | Pointer to **string** | For &#x60;invalid_threshold&#x60;, &#x60;over&#x60; or &#x60;under&#x60;. | [optional] 
**Candidates** | Pointer to **[]string** | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.candidates&#x60;. | [optional] 
**Runs** | Pointer to [**[]RefusedRun**](RefusedRun.md) | For &#x60;dataset_versions_differ&#x60;, as &#x60;ComparisonRefused.runs&#x60;. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;comparison_too_large&#x60;, the limit. | [optional] 
**Size** | Pointer to **int64** | For &#x60;comparison_too_large&#x60;, what was asked. | [optional] 
**Unit** | Pointer to **string** | For &#x60;comparison_too_large&#x60;, what &#x60;limit&#x60; and &#x60;size&#x60; count. | [optional] 
**NarrowWith** | Pointer to **[]string** | For &#x60;comparison_too_large&#x60;, always empty here: a metric&#39;s cases can&#39;t be narrowed. | [optional] 

## Methods

### NewMetricCaseRefused

`func NewMetricCaseRefused(error_ string, ) *MetricCaseRefused`

NewMetricCaseRefused instantiates a new MetricCaseRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseRefusedWithDefaults

`func NewMetricCaseRefusedWithDefaults() *MetricCaseRefused`

NewMetricCaseRefusedWithDefaults instantiates a new MetricCaseRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *MetricCaseRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *MetricCaseRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *MetricCaseRefused) SetError(v string)`

SetError sets Error field to given value.


### GetMetric

`func (o *MetricCaseRefused) GetMetric() string`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *MetricCaseRefused) GetMetricOk() (*string, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *MetricCaseRefused) SetMetric(v string)`

SetMetric sets Metric field to given value.

### HasMetric

`func (o *MetricCaseRefused) HasMetric() bool`

HasMetric returns a boolean if a field has been set.

### GetParameter

`func (o *MetricCaseRefused) GetParameter() string`

GetParameter returns the Parameter field if non-nil, zero value otherwise.

### GetParameterOk

`func (o *MetricCaseRefused) GetParameterOk() (*string, bool)`

GetParameterOk returns a tuple with the Parameter field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParameter

`func (o *MetricCaseRefused) SetParameter(v string)`

SetParameter sets Parameter field to given value.

### HasParameter

`func (o *MetricCaseRefused) HasParameter() bool`

HasParameter returns a boolean if a field has been set.

### GetCandidates

`func (o *MetricCaseRefused) GetCandidates() []string`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *MetricCaseRefused) GetCandidatesOk() (*[]string, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *MetricCaseRefused) SetCandidates(v []string)`

SetCandidates sets Candidates field to given value.

### HasCandidates

`func (o *MetricCaseRefused) HasCandidates() bool`

HasCandidates returns a boolean if a field has been set.

### GetRuns

`func (o *MetricCaseRefused) GetRuns() []RefusedRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *MetricCaseRefused) GetRunsOk() (*[]RefusedRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *MetricCaseRefused) SetRuns(v []RefusedRun)`

SetRuns sets Runs field to given value.

### HasRuns

`func (o *MetricCaseRefused) HasRuns() bool`

HasRuns returns a boolean if a field has been set.

### GetLimit

`func (o *MetricCaseRefused) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *MetricCaseRefused) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *MetricCaseRefused) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *MetricCaseRefused) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetSize

`func (o *MetricCaseRefused) GetSize() int64`

GetSize returns the Size field if non-nil, zero value otherwise.

### GetSizeOk

`func (o *MetricCaseRefused) GetSizeOk() (*int64, bool)`

GetSizeOk returns a tuple with the Size field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSize

`func (o *MetricCaseRefused) SetSize(v int64)`

SetSize sets Size field to given value.

### HasSize

`func (o *MetricCaseRefused) HasSize() bool`

HasSize returns a boolean if a field has been set.

### GetUnit

`func (o *MetricCaseRefused) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *MetricCaseRefused) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *MetricCaseRefused) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *MetricCaseRefused) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### GetNarrowWith

`func (o *MetricCaseRefused) GetNarrowWith() []string`

GetNarrowWith returns the NarrowWith field if non-nil, zero value otherwise.

### GetNarrowWithOk

`func (o *MetricCaseRefused) GetNarrowWithOk() (*[]string, bool)`

GetNarrowWithOk returns a tuple with the NarrowWith field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNarrowWith

`func (o *MetricCaseRefused) SetNarrowWith(v []string)`

SetNarrowWith sets NarrowWith field to given value.

### HasNarrowWith

`func (o *MetricCaseRefused) HasNarrowWith() bool`

HasNarrowWith returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


