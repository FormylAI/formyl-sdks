# ListReviewQueues200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Queues** | [**[]ReviewQueue**](ReviewQueue.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListReviewQueues200Response

`func NewListReviewQueues200Response(queues []ReviewQueue, nextCursor NullableString, ) *ListReviewQueues200Response`

NewListReviewQueues200Response instantiates a new ListReviewQueues200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListReviewQueues200ResponseWithDefaults

`func NewListReviewQueues200ResponseWithDefaults() *ListReviewQueues200Response`

NewListReviewQueues200ResponseWithDefaults instantiates a new ListReviewQueues200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetQueues

`func (o *ListReviewQueues200Response) GetQueues() []ReviewQueue`

GetQueues returns the Queues field if non-nil, zero value otherwise.

### GetQueuesOk

`func (o *ListReviewQueues200Response) GetQueuesOk() (*[]ReviewQueue, bool)`

GetQueuesOk returns a tuple with the Queues field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetQueues

`func (o *ListReviewQueues200Response) SetQueues(v []ReviewQueue)`

SetQueues sets Queues field to given value.


### GetNextCursor

`func (o *ListReviewQueues200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListReviewQueues200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListReviewQueues200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListReviewQueues200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListReviewQueues200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


