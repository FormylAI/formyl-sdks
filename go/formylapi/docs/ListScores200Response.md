# ListScores200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scores** | [**[]Score**](Score.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListScores200Response

`func NewListScores200Response(scores []Score, nextCursor NullableString, ) *ListScores200Response`

NewListScores200Response instantiates a new ListScores200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListScores200ResponseWithDefaults

`func NewListScores200ResponseWithDefaults() *ListScores200Response`

NewListScores200ResponseWithDefaults instantiates a new ListScores200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScores

`func (o *ListScores200Response) GetScores() []Score`

GetScores returns the Scores field if non-nil, zero value otherwise.

### GetScoresOk

`func (o *ListScores200Response) GetScoresOk() (*[]Score, bool)`

GetScoresOk returns a tuple with the Scores field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScores

`func (o *ListScores200Response) SetScores(v []Score)`

SetScores sets Scores field to given value.


### GetNextCursor

`func (o *ListScores200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListScores200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListScores200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListScores200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListScores200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


