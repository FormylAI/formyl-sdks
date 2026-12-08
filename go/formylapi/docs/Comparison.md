# Comparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Dataset** | [**ComparisonDataset**](ComparisonDataset.md) |  | 
**Baseline** | [**RunRef**](RunRef.md) |  | 
**Candidates** | [**[]CandidateComparison**](CandidateComparison.md) |  | 

## Methods

### NewComparison

`func NewComparison(dataset ComparisonDataset, baseline RunRef, candidates []CandidateComparison, ) *Comparison`

NewComparison instantiates a new Comparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparisonWithDefaults

`func NewComparisonWithDefaults() *Comparison`

NewComparisonWithDefaults instantiates a new Comparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDataset

`func (o *Comparison) GetDataset() ComparisonDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *Comparison) GetDatasetOk() (*ComparisonDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *Comparison) SetDataset(v ComparisonDataset)`

SetDataset sets Dataset field to given value.


### GetBaseline

`func (o *Comparison) GetBaseline() RunRef`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *Comparison) GetBaselineOk() (*RunRef, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *Comparison) SetBaseline(v RunRef)`

SetBaseline sets Baseline field to given value.


### GetCandidates

`func (o *Comparison) GetCandidates() []CandidateComparison`

GetCandidates returns the Candidates field if non-nil, zero value otherwise.

### GetCandidatesOk

`func (o *Comparison) GetCandidatesOk() (*[]CandidateComparison, bool)`

GetCandidatesOk returns a tuple with the Candidates field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidates

`func (o *Comparison) SetCandidates(v []CandidateComparison)`

SetCandidates sets Candidates field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


