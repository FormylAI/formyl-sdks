# ListPrompts200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Prompts** | [**[]PromptSummary**](PromptSummary.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListPrompts200Response

`func NewListPrompts200Response(prompts []PromptSummary, nextCursor NullableString, ) *ListPrompts200Response`

NewListPrompts200Response instantiates a new ListPrompts200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListPrompts200ResponseWithDefaults

`func NewListPrompts200ResponseWithDefaults() *ListPrompts200Response`

NewListPrompts200ResponseWithDefaults instantiates a new ListPrompts200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPrompts

`func (o *ListPrompts200Response) GetPrompts() []PromptSummary`

GetPrompts returns the Prompts field if non-nil, zero value otherwise.

### GetPromptsOk

`func (o *ListPrompts200Response) GetPromptsOk() (*[]PromptSummary, bool)`

GetPromptsOk returns a tuple with the Prompts field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrompts

`func (o *ListPrompts200Response) SetPrompts(v []PromptSummary)`

SetPrompts sets Prompts field to given value.


### GetNextCursor

`func (o *ListPrompts200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListPrompts200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListPrompts200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListPrompts200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListPrompts200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


