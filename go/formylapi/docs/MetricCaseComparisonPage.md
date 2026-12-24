# MetricCaseComparisonPage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Metric** | [**MetricCaseComparisonPageMetric**](MetricCaseComparisonPageMetric.md) |  | 
**Share** | [**NullableMetricCaseComparisonPageShare**](MetricCaseComparisonPageShare.md) |  | 
**Cases** | [**[]MetricCaseComparison**](MetricCaseComparison.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewMetricCaseComparisonPage

`func NewMetricCaseComparisonPage(metric MetricCaseComparisonPageMetric, share NullableMetricCaseComparisonPageShare, cases []MetricCaseComparison, nextCursor NullableString, ) *MetricCaseComparisonPage`

NewMetricCaseComparisonPage instantiates a new MetricCaseComparisonPage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricCaseComparisonPageWithDefaults

`func NewMetricCaseComparisonPageWithDefaults() *MetricCaseComparisonPage`

NewMetricCaseComparisonPageWithDefaults instantiates a new MetricCaseComparisonPage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetMetric

`func (o *MetricCaseComparisonPage) GetMetric() MetricCaseComparisonPageMetric`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *MetricCaseComparisonPage) GetMetricOk() (*MetricCaseComparisonPageMetric, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *MetricCaseComparisonPage) SetMetric(v MetricCaseComparisonPageMetric)`

SetMetric sets Metric field to given value.


### GetShare

`func (o *MetricCaseComparisonPage) GetShare() MetricCaseComparisonPageShare`

GetShare returns the Share field if non-nil, zero value otherwise.

### GetShareOk

`func (o *MetricCaseComparisonPage) GetShareOk() (*MetricCaseComparisonPageShare, bool)`

GetShareOk returns a tuple with the Share field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetShare

`func (o *MetricCaseComparisonPage) SetShare(v MetricCaseComparisonPageShare)`

SetShare sets Share field to given value.


### SetShareNil

`func (o *MetricCaseComparisonPage) SetShareNil(b bool)`

 SetShareNil sets the value for Share to be an explicit nil

### UnsetShare
`func (o *MetricCaseComparisonPage) UnsetShare()`

UnsetShare ensures that no value is present for Share, not even an explicit nil
### GetCases

`func (o *MetricCaseComparisonPage) GetCases() []MetricCaseComparison`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *MetricCaseComparisonPage) GetCasesOk() (*[]MetricCaseComparison, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *MetricCaseComparisonPage) SetCases(v []MetricCaseComparison)`

SetCases sets Cases field to given value.


### GetNextCursor

`func (o *MetricCaseComparisonPage) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *MetricCaseComparisonPage) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *MetricCaseComparisonPage) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *MetricCaseComparisonPage) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *MetricCaseComparisonPage) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


