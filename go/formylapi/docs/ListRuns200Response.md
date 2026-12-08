# ListRuns200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Runs** | [**[]Run**](Run.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListRuns200Response

`func NewListRuns200Response(runs []Run, nextCursor NullableString, ) *ListRuns200Response`

NewListRuns200Response instantiates a new ListRuns200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListRuns200ResponseWithDefaults

`func NewListRuns200ResponseWithDefaults() *ListRuns200Response`

NewListRuns200ResponseWithDefaults instantiates a new ListRuns200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRuns

`func (o *ListRuns200Response) GetRuns() []Run`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *ListRuns200Response) GetRunsOk() (*[]Run, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *ListRuns200Response) SetRuns(v []Run)`

SetRuns sets Runs field to given value.


### GetNextCursor

`func (o *ListRuns200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListRuns200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListRuns200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListRuns200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListRuns200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


