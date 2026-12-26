# CaseChangeList

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**NullableCaseChangeListScorer**](CaseChangeListScorer.md) |  | 
**Metric** | [**NullableCaseChangeListMetric**](CaseChangeListMetric.md) |  | 
**Share** | [**NullableCaseChangeListShare**](CaseChangeListShare.md) |  | 
**Counts** | [**CaseChangeListCounts**](CaseChangeListCounts.md) |  | 
**Cases** | [**[]CaseChange**](CaseChange.md) | Every case (of &#x60;side&#x60;, when asked), in the case lists&#39; order. | 

## Methods

### NewCaseChangeList

`func NewCaseChangeList(scorer NullableCaseChangeListScorer, metric NullableCaseChangeListMetric, share NullableCaseChangeListShare, counts CaseChangeListCounts, cases []CaseChange, ) *CaseChangeList`

NewCaseChangeList instantiates a new CaseChangeList object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseChangeListWithDefaults

`func NewCaseChangeListWithDefaults() *CaseChangeList`

NewCaseChangeListWithDefaults instantiates a new CaseChangeList object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *CaseChangeList) GetScorer() CaseChangeListScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *CaseChangeList) GetScorerOk() (*CaseChangeListScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *CaseChangeList) SetScorer(v CaseChangeListScorer)`

SetScorer sets Scorer field to given value.


### SetScorerNil

`func (o *CaseChangeList) SetScorerNil(b bool)`

 SetScorerNil sets the value for Scorer to be an explicit nil

### UnsetScorer
`func (o *CaseChangeList) UnsetScorer()`

UnsetScorer ensures that no value is present for Scorer, not even an explicit nil
### GetMetric

`func (o *CaseChangeList) GetMetric() CaseChangeListMetric`

GetMetric returns the Metric field if non-nil, zero value otherwise.

### GetMetricOk

`func (o *CaseChangeList) GetMetricOk() (*CaseChangeListMetric, bool)`

GetMetricOk returns a tuple with the Metric field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetric

`func (o *CaseChangeList) SetMetric(v CaseChangeListMetric)`

SetMetric sets Metric field to given value.


### SetMetricNil

`func (o *CaseChangeList) SetMetricNil(b bool)`

 SetMetricNil sets the value for Metric to be an explicit nil

### UnsetMetric
`func (o *CaseChangeList) UnsetMetric()`

UnsetMetric ensures that no value is present for Metric, not even an explicit nil
### GetShare

`func (o *CaseChangeList) GetShare() CaseChangeListShare`

GetShare returns the Share field if non-nil, zero value otherwise.

### GetShareOk

`func (o *CaseChangeList) GetShareOk() (*CaseChangeListShare, bool)`

GetShareOk returns a tuple with the Share field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetShare

`func (o *CaseChangeList) SetShare(v CaseChangeListShare)`

SetShare sets Share field to given value.


### SetShareNil

`func (o *CaseChangeList) SetShareNil(b bool)`

 SetShareNil sets the value for Share to be an explicit nil

### UnsetShare
`func (o *CaseChangeList) UnsetShare()`

UnsetShare ensures that no value is present for Share, not even an explicit nil
### GetCounts

`func (o *CaseChangeList) GetCounts() CaseChangeListCounts`

GetCounts returns the Counts field if non-nil, zero value otherwise.

### GetCountsOk

`func (o *CaseChangeList) GetCountsOk() (*CaseChangeListCounts, bool)`

GetCountsOk returns a tuple with the Counts field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCounts

`func (o *CaseChangeList) SetCounts(v CaseChangeListCounts)`

SetCounts sets Counts field to given value.


### GetCases

`func (o *CaseChangeList) GetCases() []CaseChange`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *CaseChangeList) GetCasesOk() (*[]CaseChange, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *CaseChangeList) SetCases(v []CaseChange)`

SetCases sets Cases field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


