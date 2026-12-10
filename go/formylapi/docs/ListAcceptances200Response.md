# ListAcceptances200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Acceptances** | [**[]Acceptance**](Acceptance.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListAcceptances200Response

`func NewListAcceptances200Response(acceptances []Acceptance, nextCursor NullableString, ) *ListAcceptances200Response`

NewListAcceptances200Response instantiates a new ListAcceptances200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListAcceptances200ResponseWithDefaults

`func NewListAcceptances200ResponseWithDefaults() *ListAcceptances200Response`

NewListAcceptances200ResponseWithDefaults instantiates a new ListAcceptances200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAcceptances

`func (o *ListAcceptances200Response) GetAcceptances() []Acceptance`

GetAcceptances returns the Acceptances field if non-nil, zero value otherwise.

### GetAcceptancesOk

`func (o *ListAcceptances200Response) GetAcceptancesOk() (*[]Acceptance, bool)`

GetAcceptancesOk returns a tuple with the Acceptances field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAcceptances

`func (o *ListAcceptances200Response) SetAcceptances(v []Acceptance)`

SetAcceptances sets Acceptances field to given value.


### GetNextCursor

`func (o *ListAcceptances200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListAcceptances200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListAcceptances200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListAcceptances200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListAcceptances200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


