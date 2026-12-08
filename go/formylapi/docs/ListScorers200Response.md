# ListScorers200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorers** | [**[]Scorer**](Scorer.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListScorers200Response

`func NewListScorers200Response(scorers []Scorer, nextCursor NullableString, ) *ListScorers200Response`

NewListScorers200Response instantiates a new ListScorers200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListScorers200ResponseWithDefaults

`func NewListScorers200ResponseWithDefaults() *ListScorers200Response`

NewListScorers200ResponseWithDefaults instantiates a new ListScorers200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorers

`func (o *ListScorers200Response) GetScorers() []Scorer`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *ListScorers200Response) GetScorersOk() (*[]Scorer, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *ListScorers200Response) SetScorers(v []Scorer)`

SetScorers sets Scorers field to given value.


### GetNextCursor

`func (o *ListScorers200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListScorers200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListScorers200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListScorers200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListScorers200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


