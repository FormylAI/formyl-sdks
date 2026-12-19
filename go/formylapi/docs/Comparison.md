# Comparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Dataset** | [**ComparisonDataset**](ComparisonDataset.md) |  | 
**Baseline** | [**RunRef**](RunRef.md) |  | 
**Groupable** | Pointer to **[]string** | 1.56.0, advisory: the metadata keys found in the first 2,000 cases of the baseline&#39;s dataset version; null when they couldn&#39;t be read in time. A version&#39;s cases don&#39;t change, so the list is the same each time it is read. The keys (by case key) hold a string, a number or a boolean in some of those cases, at most 20, in code-unit order. A null never fails the comparison. &#x60;groupBy&#x60; works on any key. Absent from an older api. | [optional] 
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


### GetGroupable

`func (o *Comparison) GetGroupable() []string`

GetGroupable returns the Groupable field if non-nil, zero value otherwise.

### GetGroupableOk

`func (o *Comparison) GetGroupableOk() (*[]string, bool)`

GetGroupableOk returns a tuple with the Groupable field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGroupable

`func (o *Comparison) SetGroupable(v []string)`

SetGroupable sets Groupable field to given value.

### HasGroupable

`func (o *Comparison) HasGroupable() bool`

HasGroupable returns a boolean if a field has been set.

### SetGroupableNil

`func (o *Comparison) SetGroupableNil(b bool)`

 SetGroupableNil sets the value for Groupable to be an explicit nil

### UnsetGroupable
`func (o *Comparison) UnsetGroupable()`

UnsetGroupable ensures that no value is present for Groupable, not even an explicit nil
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


