# AddCasesFromTracesRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Project** | Pointer to **string** | The project&#39;s slug or ID whose traces these are; the dataset&#39;s project when left out. | [optional] 
**TraceIds** | **[]string** |  | 
**KeyFrom** | Pointer to **string** | &#x60;metadata.&lt;k&gt;&#x60;: key each case by the trace&#39;s metadata value of &#x60;k&#x60; (all after the first dot) instead of its trace ID. | [optional] 

## Methods

### NewAddCasesFromTracesRequest

`func NewAddCasesFromTracesRequest(traceIds []string, ) *AddCasesFromTracesRequest`

NewAddCasesFromTracesRequest instantiates a new AddCasesFromTracesRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAddCasesFromTracesRequestWithDefaults

`func NewAddCasesFromTracesRequestWithDefaults() *AddCasesFromTracesRequest`

NewAddCasesFromTracesRequestWithDefaults instantiates a new AddCasesFromTracesRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProject

`func (o *AddCasesFromTracesRequest) GetProject() string`

GetProject returns the Project field if non-nil, zero value otherwise.

### GetProjectOk

`func (o *AddCasesFromTracesRequest) GetProjectOk() (*string, bool)`

GetProjectOk returns a tuple with the Project field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProject

`func (o *AddCasesFromTracesRequest) SetProject(v string)`

SetProject sets Project field to given value.

### HasProject

`func (o *AddCasesFromTracesRequest) HasProject() bool`

HasProject returns a boolean if a field has been set.

### GetTraceIds

`func (o *AddCasesFromTracesRequest) GetTraceIds() []string`

GetTraceIds returns the TraceIds field if non-nil, zero value otherwise.

### GetTraceIdsOk

`func (o *AddCasesFromTracesRequest) GetTraceIdsOk() (*[]string, bool)`

GetTraceIdsOk returns a tuple with the TraceIds field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceIds

`func (o *AddCasesFromTracesRequest) SetTraceIds(v []string)`

SetTraceIds sets TraceIds field to given value.


### GetKeyFrom

`func (o *AddCasesFromTracesRequest) GetKeyFrom() string`

GetKeyFrom returns the KeyFrom field if non-nil, zero value otherwise.

### GetKeyFromOk

`func (o *AddCasesFromTracesRequest) GetKeyFromOk() (*string, bool)`

GetKeyFromOk returns a tuple with the KeyFrom field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyFrom

`func (o *AddCasesFromTracesRequest) SetKeyFrom(v string)`

SetKeyFrom sets KeyFrom field to given value.

### HasKeyFrom

`func (o *AddCasesFromTracesRequest) HasKeyFrom() bool`

HasKeyFrom returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


