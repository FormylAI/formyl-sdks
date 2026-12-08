# ReviewQueueMade

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Queue** | [**ReviewQueue**](ReviewQueue.md) |  | 
**Made** | **bool** | Whether this request made it (201); false for the live one made before (200). | 

## Methods

### NewReviewQueueMade

`func NewReviewQueueMade(queue ReviewQueue, made bool, ) *ReviewQueueMade`

NewReviewQueueMade instantiates a new ReviewQueueMade object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewQueueMadeWithDefaults

`func NewReviewQueueMadeWithDefaults() *ReviewQueueMade`

NewReviewQueueMadeWithDefaults instantiates a new ReviewQueueMade object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetQueue

`func (o *ReviewQueueMade) GetQueue() ReviewQueue`

GetQueue returns the Queue field if non-nil, zero value otherwise.

### GetQueueOk

`func (o *ReviewQueueMade) GetQueueOk() (*ReviewQueue, bool)`

GetQueueOk returns a tuple with the Queue field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetQueue

`func (o *ReviewQueueMade) SetQueue(v ReviewQueue)`

SetQueue sets Queue field to given value.


### GetMade

`func (o *ReviewQueueMade) GetMade() bool`

GetMade returns the Made field if non-nil, zero value otherwise.

### GetMadeOk

`func (o *ReviewQueueMade) GetMadeOk() (*bool, bool)`

GetMadeOk returns a tuple with the Made field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMade

`func (o *ReviewQueueMade) SetMade(v bool)`

SetMade sets Made field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


