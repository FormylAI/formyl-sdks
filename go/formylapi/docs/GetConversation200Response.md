# GetConversation200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Conversation** | [**ConversationSummary**](ConversationSummary.md) |  | 
**Traces** | [**[]TraceSummary**](TraceSummary.md) |  | 

## Methods

### NewGetConversation200Response

`func NewGetConversation200Response(conversation ConversationSummary, traces []TraceSummary, ) *GetConversation200Response`

NewGetConversation200Response instantiates a new GetConversation200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGetConversation200ResponseWithDefaults

`func NewGetConversation200ResponseWithDefaults() *GetConversation200Response`

NewGetConversation200ResponseWithDefaults instantiates a new GetConversation200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetConversation

`func (o *GetConversation200Response) GetConversation() ConversationSummary`

GetConversation returns the Conversation field if non-nil, zero value otherwise.

### GetConversationOk

`func (o *GetConversation200Response) GetConversationOk() (*ConversationSummary, bool)`

GetConversationOk returns a tuple with the Conversation field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConversation

`func (o *GetConversation200Response) SetConversation(v ConversationSummary)`

SetConversation sets Conversation field to given value.


### GetTraces

`func (o *GetConversation200Response) GetTraces() []TraceSummary`

GetTraces returns the Traces field if non-nil, zero value otherwise.

### GetTracesOk

`func (o *GetConversation200Response) GetTracesOk() (*[]TraceSummary, bool)`

GetTracesOk returns a tuple with the Traces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraces

`func (o *GetConversation200Response) SetTraces(v []TraceSummary)`

SetTraces sets Traces field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


