# ListCases200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | [**[]Case**](Case.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListCases200Response

`func NewListCases200Response(cases []Case, nextCursor NullableString, ) *ListCases200Response`

NewListCases200Response instantiates a new ListCases200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListCases200ResponseWithDefaults

`func NewListCases200ResponseWithDefaults() *ListCases200Response`

NewListCases200ResponseWithDefaults instantiates a new ListCases200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCases

`func (o *ListCases200Response) GetCases() []Case`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *ListCases200Response) GetCasesOk() (*[]Case, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *ListCases200Response) SetCases(v []Case)`

SetCases sets Cases field to given value.


### GetNextCursor

`func (o *ListCases200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListCases200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListCases200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListCases200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListCases200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


