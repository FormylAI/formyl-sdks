# SearchTraces200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Traces** | [**[]TraceSummary**](TraceSummary.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewSearchTraces200Response

`func NewSearchTraces200Response(traces []TraceSummary, nextCursor NullableString, ) *SearchTraces200Response`

NewSearchTraces200Response instantiates a new SearchTraces200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSearchTraces200ResponseWithDefaults

`func NewSearchTraces200ResponseWithDefaults() *SearchTraces200Response`

NewSearchTraces200ResponseWithDefaults instantiates a new SearchTraces200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTraces

`func (o *SearchTraces200Response) GetTraces() []TraceSummary`

GetTraces returns the Traces field if non-nil, zero value otherwise.

### GetTracesOk

`func (o *SearchTraces200Response) GetTracesOk() (*[]TraceSummary, bool)`

GetTracesOk returns a tuple with the Traces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraces

`func (o *SearchTraces200Response) SetTraces(v []TraceSummary)`

SetTraces sets Traces field to given value.


### GetNextCursor

`func (o *SearchTraces200Response) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *SearchTraces200Response) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *SearchTraces200Response) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *SearchTraces200Response) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *SearchTraces200Response) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


