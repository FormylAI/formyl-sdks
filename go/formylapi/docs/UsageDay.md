# UsageDay

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Day** | **string** |  | 
**Spans** | **NullableInt64** | Null where not known (a day first counted after its spans&#39; files were gone). | 
**BytesLive** | **NullableInt64** |  | 
**SpansRefused** | **map[string]int64** |  | 
**Runs** | **int64** |  | 
**Outputs** | **int64** |  | 
**Scores** | **int64** |  | 

## Methods

### NewUsageDay

`func NewUsageDay(day string, spans NullableInt64, bytesLive NullableInt64, spansRefused map[string]int64, runs int64, outputs int64, scores int64, ) *UsageDay`

NewUsageDay instantiates a new UsageDay object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewUsageDayWithDefaults

`func NewUsageDayWithDefaults() *UsageDay`

NewUsageDayWithDefaults instantiates a new UsageDay object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDay

`func (o *UsageDay) GetDay() string`

GetDay returns the Day field if non-nil, zero value otherwise.

### GetDayOk

`func (o *UsageDay) GetDayOk() (*string, bool)`

GetDayOk returns a tuple with the Day field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDay

`func (o *UsageDay) SetDay(v string)`

SetDay sets Day field to given value.


### GetSpans

`func (o *UsageDay) GetSpans() int64`

GetSpans returns the Spans field if non-nil, zero value otherwise.

### GetSpansOk

`func (o *UsageDay) GetSpansOk() (*int64, bool)`

GetSpansOk returns a tuple with the Spans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpans

`func (o *UsageDay) SetSpans(v int64)`

SetSpans sets Spans field to given value.


### SetSpansNil

`func (o *UsageDay) SetSpansNil(b bool)`

 SetSpansNil sets the value for Spans to be an explicit nil

### UnsetSpans
`func (o *UsageDay) UnsetSpans()`

UnsetSpans ensures that no value is present for Spans, not even an explicit nil
### GetBytesLive

`func (o *UsageDay) GetBytesLive() int64`

GetBytesLive returns the BytesLive field if non-nil, zero value otherwise.

### GetBytesLiveOk

`func (o *UsageDay) GetBytesLiveOk() (*int64, bool)`

GetBytesLiveOk returns a tuple with the BytesLive field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBytesLive

`func (o *UsageDay) SetBytesLive(v int64)`

SetBytesLive sets BytesLive field to given value.


### SetBytesLiveNil

`func (o *UsageDay) SetBytesLiveNil(b bool)`

 SetBytesLiveNil sets the value for BytesLive to be an explicit nil

### UnsetBytesLive
`func (o *UsageDay) UnsetBytesLive()`

UnsetBytesLive ensures that no value is present for BytesLive, not even an explicit nil
### GetSpansRefused

`func (o *UsageDay) GetSpansRefused() map[string]int64`

GetSpansRefused returns the SpansRefused field if non-nil, zero value otherwise.

### GetSpansRefusedOk

`func (o *UsageDay) GetSpansRefusedOk() (*map[string]int64, bool)`

GetSpansRefusedOk returns a tuple with the SpansRefused field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpansRefused

`func (o *UsageDay) SetSpansRefused(v map[string]int64)`

SetSpansRefused sets SpansRefused field to given value.


### GetRuns

`func (o *UsageDay) GetRuns() int64`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *UsageDay) GetRunsOk() (*int64, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *UsageDay) SetRuns(v int64)`

SetRuns sets Runs field to given value.


### GetOutputs

`func (o *UsageDay) GetOutputs() int64`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *UsageDay) GetOutputsOk() (*int64, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *UsageDay) SetOutputs(v int64)`

SetOutputs sets Outputs field to given value.


### GetScores

`func (o *UsageDay) GetScores() int64`

GetScores returns the Scores field if non-nil, zero value otherwise.

### GetScoresOk

`func (o *UsageDay) GetScoresOk() (*int64, bool)`

GetScoresOk returns a tuple with the Scores field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScores

`func (o *UsageDay) SetScores(v int64)`

SetScores sets Scores field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


