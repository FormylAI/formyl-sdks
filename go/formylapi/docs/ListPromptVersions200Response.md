# ListPromptVersions200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Versions** | [**[]PromptVersion**](PromptVersion.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListPromptVersions200Response

`func NewListPromptVersions200Response(versions []PromptVersion, nextCursor NullableString, ) *ListPromptVersions200Response`

NewListPromptVersions200Response instantiates a new ListPromptVersions200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListPromptVersions200ResponseWithDefaults

`func NewListPromptVersions200ResponseWithDefaults() *ListPromptVersions200Response`

NewListPromptVersions200ResponseWithDefaults instantiates a new ListPromptVersions200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetVersions

`func (o *ListPromptVersions200Response) GetVersions() []PromptVersion`

GetVersions returns the Versions field if non-nil, zero value otherwise.

### GetVersionsOk

`func (o *ListPromptVersions200Response) GetVersionsOk() (*[]PromptVersion, bool)`

GetVersionsOk returns a tuple with the Versions field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersions

`func (o *ListPromptVersions200Response) SetVersions(v []PromptVersion)`

SetVersions sets Versions field to given value.


### GetNextCursor

`func (o *ListPromptVersions200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListPromptVersions200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListPromptVersions200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListPromptVersions200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListPromptVersions200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


