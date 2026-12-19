# ComparableRuns

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Run** | [**ComparableRunsRun**](ComparableRunsRun.md) |  | 
**Runs** | [**[]ComparableRun**](ComparableRun.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewComparableRuns

`func NewComparableRuns(run ComparableRunsRun, runs []ComparableRun, nextCursor NullableString, ) *ComparableRuns`

NewComparableRuns instantiates a new ComparableRuns object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparableRunsWithDefaults

`func NewComparableRunsWithDefaults() *ComparableRuns`

NewComparableRunsWithDefaults instantiates a new ComparableRuns object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRun

`func (o *ComparableRuns) GetRun() ComparableRunsRun`

GetRun returns the Run field if non-nil, zero value otherwise.

### GetRunOk

`func (o *ComparableRuns) GetRunOk() (*ComparableRunsRun, bool)`

GetRunOk returns a tuple with the Run field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRun

`func (o *ComparableRuns) SetRun(v ComparableRunsRun)`

SetRun sets Run field to given value.


### GetRuns

`func (o *ComparableRuns) GetRuns() []ComparableRun`

GetRuns returns the Runs field if non-nil, zero value otherwise.

### GetRunsOk

`func (o *ComparableRuns) GetRunsOk() (*[]ComparableRun, bool)`

GetRunsOk returns a tuple with the Runs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRuns

`func (o *ComparableRuns) SetRuns(v []ComparableRun)`

SetRuns sets Runs field to given value.


### GetNextCursor

`func (o *ComparableRuns) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ComparableRuns) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ComparableRuns) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ComparableRuns) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ComparableRuns) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


