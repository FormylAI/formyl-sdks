# EnvironmentDifference

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** |  | 
**Baseline** | [**NullableEnvironmentDifferenceBaseline**](EnvironmentDifferenceBaseline.md) |  | 
**Candidate** | [**NullableEnvironmentDifferenceBaseline**](EnvironmentDifferenceBaseline.md) |  | 
**Warns** | **bool** | True for every team key and for formyl&#39;s &#x60;concurrency&#x60;; false for the other formyl keys. | 

## Methods

### NewEnvironmentDifference

`func NewEnvironmentDifference(key string, baseline NullableEnvironmentDifferenceBaseline, candidate NullableEnvironmentDifferenceBaseline, warns bool, ) *EnvironmentDifference`

NewEnvironmentDifference instantiates a new EnvironmentDifference object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEnvironmentDifferenceWithDefaults

`func NewEnvironmentDifferenceWithDefaults() *EnvironmentDifference`

NewEnvironmentDifferenceWithDefaults instantiates a new EnvironmentDifference object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKey

`func (o *EnvironmentDifference) GetKey() string`

GetKey returns the Key field if non-nil, zero value otherwise.

### GetKeyOk

`func (o *EnvironmentDifference) GetKeyOk() (*string, bool)`

GetKeyOk returns a tuple with the Key field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKey

`func (o *EnvironmentDifference) SetKey(v string)`

SetKey sets Key field to given value.


### GetBaseline

`func (o *EnvironmentDifference) GetBaseline() EnvironmentDifferenceBaseline`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *EnvironmentDifference) GetBaselineOk() (*EnvironmentDifferenceBaseline, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *EnvironmentDifference) SetBaseline(v EnvironmentDifferenceBaseline)`

SetBaseline sets Baseline field to given value.


### SetBaselineNil

`func (o *EnvironmentDifference) SetBaselineNil(b bool)`

 SetBaselineNil sets the value for Baseline to be an explicit nil

### UnsetBaseline
`func (o *EnvironmentDifference) UnsetBaseline()`

UnsetBaseline ensures that no value is present for Baseline, not even an explicit nil
### GetCandidate

`func (o *EnvironmentDifference) GetCandidate() EnvironmentDifferenceBaseline`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *EnvironmentDifference) GetCandidateOk() (*EnvironmentDifferenceBaseline, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *EnvironmentDifference) SetCandidate(v EnvironmentDifferenceBaseline)`

SetCandidate sets Candidate field to given value.


### SetCandidateNil

`func (o *EnvironmentDifference) SetCandidateNil(b bool)`

 SetCandidateNil sets the value for Candidate to be an explicit nil

### UnsetCandidate
`func (o *EnvironmentDifference) UnsetCandidate()`

UnsetCandidate ensures that no value is present for Candidate, not even an explicit nil
### GetWarns

`func (o *EnvironmentDifference) GetWarns() bool`

GetWarns returns the Warns field if non-nil, zero value otherwise.

### GetWarnsOk

`func (o *EnvironmentDifference) GetWarnsOk() (*bool, bool)`

GetWarnsOk returns a tuple with the Warns field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWarns

`func (o *EnvironmentDifference) SetWarns(v bool)`

SetWarns sets Warns field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


