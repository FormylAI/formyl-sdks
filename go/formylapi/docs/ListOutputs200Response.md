# ListOutputs200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Outputs** | [**[]Output**](Output.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListOutputs200Response

`func NewListOutputs200Response(outputs []Output, nextCursor NullableString, ) *ListOutputs200Response`

NewListOutputs200Response instantiates a new ListOutputs200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListOutputs200ResponseWithDefaults

`func NewListOutputs200ResponseWithDefaults() *ListOutputs200Response`

NewListOutputs200ResponseWithDefaults instantiates a new ListOutputs200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetOutputs

`func (o *ListOutputs200Response) GetOutputs() []Output`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *ListOutputs200Response) GetOutputsOk() (*[]Output, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *ListOutputs200Response) SetOutputs(v []Output)`

SetOutputs sets Outputs field to given value.


### GetNextCursor

`func (o *ListOutputs200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListOutputs200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListOutputs200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListOutputs200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListOutputs200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


