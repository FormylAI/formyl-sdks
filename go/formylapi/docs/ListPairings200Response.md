# ListPairings200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Pairings** | [**[]Pairing**](Pairing.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListPairings200Response

`func NewListPairings200Response(pairings []Pairing, nextCursor NullableString, ) *ListPairings200Response`

NewListPairings200Response instantiates a new ListPairings200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListPairings200ResponseWithDefaults

`func NewListPairings200ResponseWithDefaults() *ListPairings200Response`

NewListPairings200ResponseWithDefaults instantiates a new ListPairings200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPairings

`func (o *ListPairings200Response) GetPairings() []Pairing`

GetPairings returns the Pairings field if non-nil, zero value otherwise.

### GetPairingsOk

`func (o *ListPairings200Response) GetPairingsOk() (*[]Pairing, bool)`

GetPairingsOk returns a tuple with the Pairings field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairings

`func (o *ListPairings200Response) SetPairings(v []Pairing)`

SetPairings sets Pairings field to given value.


### GetNextCursor

`func (o *ListPairings200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListPairings200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListPairings200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListPairings200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListPairings200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


