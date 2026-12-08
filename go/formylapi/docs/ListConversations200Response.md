# ListConversations200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Conversations** | [**[]ConversationSummary**](ConversationSummary.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListConversations200Response

`func NewListConversations200Response(conversations []ConversationSummary, nextCursor NullableString, ) *ListConversations200Response`

NewListConversations200Response instantiates a new ListConversations200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListConversations200ResponseWithDefaults

`func NewListConversations200ResponseWithDefaults() *ListConversations200Response`

NewListConversations200ResponseWithDefaults instantiates a new ListConversations200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetConversations

`func (o *ListConversations200Response) GetConversations() []ConversationSummary`

GetConversations returns the Conversations field if non-nil, zero value otherwise.

### GetConversationsOk

`func (o *ListConversations200Response) GetConversationsOk() (*[]ConversationSummary, bool)`

GetConversationsOk returns a tuple with the Conversations field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConversations

`func (o *ListConversations200Response) SetConversations(v []ConversationSummary)`

SetConversations sets Conversations field to given value.


### GetNextCursor

`func (o *ListConversations200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListConversations200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListConversations200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListConversations200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListConversations200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


