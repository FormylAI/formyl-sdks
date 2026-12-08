# CaseSide

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Score** | **NullableFloat64** | The mean of the case&#39;s usable trials (yes as 1); null for a label scorer or with none usable. | 
**Trials** | [**[]CaseSideTrialsInner**](CaseSideTrialsInner.md) | Each completed trial, by trial. | 

## Methods

### NewCaseSide

`func NewCaseSide(score NullableFloat64, trials []CaseSideTrialsInner, ) *CaseSide`

NewCaseSide instantiates a new CaseSide object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseSideWithDefaults

`func NewCaseSideWithDefaults() *CaseSide`

NewCaseSideWithDefaults instantiates a new CaseSide object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScore

`func (o *CaseSide) GetScore() float64`

GetScore returns the Score field if non-nil, zero value otherwise.

### GetScoreOk

`func (o *CaseSide) GetScoreOk() (*float64, bool)`

GetScoreOk returns a tuple with the Score field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScore

`func (o *CaseSide) SetScore(v float64)`

SetScore sets Score field to given value.


### SetScoreNil

`func (o *CaseSide) SetScoreNil(b bool)`

 SetScoreNil sets the value for Score to be an explicit nil

### UnsetScore
`func (o *CaseSide) UnsetScore()`

UnsetScore ensures that no value is present for Score, not even an explicit nil
### GetTrials

`func (o *CaseSide) GetTrials() []CaseSideTrialsInner`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *CaseSide) GetTrialsOk() (*[]CaseSideTrialsInner, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *CaseSide) SetTrials(v []CaseSideTrialsInner)`

SetTrials sets Trials field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


