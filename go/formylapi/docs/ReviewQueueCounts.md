# ReviewQueueCounts

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Pending** | **int64** | Items without a verdict (held or not). | 
**Done** | **int64** | Items with a verdict. | 
**Mine** | **int64** | Items the caller gave the verdict of. | 

## Methods

### NewReviewQueueCounts

`func NewReviewQueueCounts(pending int64, done int64, mine int64, ) *ReviewQueueCounts`

NewReviewQueueCounts instantiates a new ReviewQueueCounts object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewQueueCountsWithDefaults

`func NewReviewQueueCountsWithDefaults() *ReviewQueueCounts`

NewReviewQueueCountsWithDefaults instantiates a new ReviewQueueCounts object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPending

`func (o *ReviewQueueCounts) GetPending() int64`

GetPending returns the Pending field if non-nil, zero value otherwise.

### GetPendingOk

`func (o *ReviewQueueCounts) GetPendingOk() (*int64, bool)`

GetPendingOk returns a tuple with the Pending field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPending

`func (o *ReviewQueueCounts) SetPending(v int64)`

SetPending sets Pending field to given value.


### GetDone

`func (o *ReviewQueueCounts) GetDone() int64`

GetDone returns the Done field if non-nil, zero value otherwise.

### GetDoneOk

`func (o *ReviewQueueCounts) GetDoneOk() (*int64, bool)`

GetDoneOk returns a tuple with the Done field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDone

`func (o *ReviewQueueCounts) SetDone(v int64)`

SetDone sets Done field to given value.


### GetMine

`func (o *ReviewQueueCounts) GetMine() int64`

GetMine returns the Mine field if non-nil, zero value otherwise.

### GetMineOk

`func (o *ReviewQueueCounts) GetMineOk() (*int64, bool)`

GetMineOk returns a tuple with the Mine field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMine

`func (o *ReviewQueueCounts) SetMine(v int64)`

SetMine sets Mine field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


