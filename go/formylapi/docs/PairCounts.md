# PairCounts

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Pairs** | **int64** | Pairs to judge, each trial t of a case where both runs&#39; outputs are &#x60;ok&#x60;. | 
**Judged** | **int64** | Pairs with an outcome. | 
**Errored** | **int64** | Pairs whose judgements are all in, none giving an outcome (each an error). | 
**NotJudged** | **int64** | Cases that give no pair, counted and never judged (in one run only, or with no trial &#x60;ok&#x60; in both). | 

## Methods

### NewPairCounts

`func NewPairCounts(pairs int64, judged int64, errored int64, notJudged int64, ) *PairCounts`

NewPairCounts instantiates a new PairCounts object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPairCountsWithDefaults

`func NewPairCountsWithDefaults() *PairCounts`

NewPairCountsWithDefaults instantiates a new PairCounts object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPairs

`func (o *PairCounts) GetPairs() int64`

GetPairs returns the Pairs field if non-nil, zero value otherwise.

### GetPairsOk

`func (o *PairCounts) GetPairsOk() (*int64, bool)`

GetPairsOk returns a tuple with the Pairs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairs

`func (o *PairCounts) SetPairs(v int64)`

SetPairs sets Pairs field to given value.


### GetJudged

`func (o *PairCounts) GetJudged() int64`

GetJudged returns the Judged field if non-nil, zero value otherwise.

### GetJudgedOk

`func (o *PairCounts) GetJudgedOk() (*int64, bool)`

GetJudgedOk returns a tuple with the Judged field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetJudged

`func (o *PairCounts) SetJudged(v int64)`

SetJudged sets Judged field to given value.


### GetErrored

`func (o *PairCounts) GetErrored() int64`

GetErrored returns the Errored field if non-nil, zero value otherwise.

### GetErroredOk

`func (o *PairCounts) GetErroredOk() (*int64, bool)`

GetErroredOk returns a tuple with the Errored field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetErrored

`func (o *PairCounts) SetErrored(v int64)`

SetErrored sets Errored field to given value.


### GetNotJudged

`func (o *PairCounts) GetNotJudged() int64`

GetNotJudged returns the NotJudged field if non-nil, zero value otherwise.

### GetNotJudgedOk

`func (o *PairCounts) GetNotJudgedOk() (*int64, bool)`

GetNotJudgedOk returns a tuple with the NotJudged field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNotJudged

`func (o *PairCounts) SetNotJudged(v int64)`

SetNotJudged sets NotJudged field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


