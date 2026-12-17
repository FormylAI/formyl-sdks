# ListComputePeriods200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Periods** | [**[]ComputePeriod**](ComputePeriod.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewListComputePeriods200Response

`func NewListComputePeriods200Response(periods []ComputePeriod, nextCursor NullableString, ) *ListComputePeriods200Response`

NewListComputePeriods200Response instantiates a new ListComputePeriods200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewListComputePeriods200ResponseWithDefaults

`func NewListComputePeriods200ResponseWithDefaults() *ListComputePeriods200Response`

NewListComputePeriods200ResponseWithDefaults instantiates a new ListComputePeriods200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPeriods

`func (o *ListComputePeriods200Response) GetPeriods() []ComputePeriod`

GetPeriods returns the Periods field if non-nil, zero value otherwise.

### GetPeriodsOk

`func (o *ListComputePeriods200Response) GetPeriodsOk() (*[]ComputePeriod, bool)`

GetPeriodsOk returns a tuple with the Periods field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriods

`func (o *ListComputePeriods200Response) SetPeriods(v []ComputePeriod)`

SetPeriods sets Periods field to given value.


### GetNextCursor

`func (o *ListComputePeriods200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *ListComputePeriods200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *ListComputePeriods200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *ListComputePeriods200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *ListComputePeriods200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


