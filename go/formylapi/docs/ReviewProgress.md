# ReviewProgress

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Done** | **int64** | Items with a verdict. | 
**Total** | **int64** | The queue&#39;s items. | 

## Methods

### NewReviewProgress

`func NewReviewProgress(done int64, total int64, ) *ReviewProgress`

NewReviewProgress instantiates a new ReviewProgress object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewProgressWithDefaults

`func NewReviewProgressWithDefaults() *ReviewProgress`

NewReviewProgressWithDefaults instantiates a new ReviewProgress object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDone

`func (o *ReviewProgress) GetDone() int64`

GetDone returns the Done field if non-nil, zero value otherwise.

### GetDoneOk

`func (o *ReviewProgress) GetDoneOk() (*int64, bool)`

GetDoneOk returns a tuple with the Done field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDone

`func (o *ReviewProgress) SetDone(v int64)`

SetDone sets Done field to given value.


### GetTotal

`func (o *ReviewProgress) GetTotal() int64`

GetTotal returns the Total field if non-nil, zero value otherwise.

### GetTotalOk

`func (o *ReviewProgress) GetTotalOk() (*int64, bool)`

GetTotalOk returns a tuple with the Total field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotal

`func (o *ReviewProgress) SetTotal(v int64)`

SetTotal sets Total field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


