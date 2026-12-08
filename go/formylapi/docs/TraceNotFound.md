# TraceNotFound

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**TraceIds** | Pointer to **[]string** | For &#x60;trace_not_found&#x60;, the trace IDs sent that the project doesn&#39;t hold (another project&#39;s or workspace&#39;s, deleted, unknown, or not arrived yet), in the order sent. The same answer whoever holds them. | [optional] 

## Methods

### NewTraceNotFound

`func NewTraceNotFound(error_ string, ) *TraceNotFound`

NewTraceNotFound instantiates a new TraceNotFound object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewTraceNotFoundWithDefaults

`func NewTraceNotFoundWithDefaults() *TraceNotFound`

NewTraceNotFoundWithDefaults instantiates a new TraceNotFound object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *TraceNotFound) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *TraceNotFound) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *TraceNotFound) SetError(v string)`

SetError sets Error field to given value.


### GetTraceIds

`func (o *TraceNotFound) GetTraceIds() []string`

GetTraceIds returns the TraceIds field if non-nil, zero value otherwise.

### GetTraceIdsOk

`func (o *TraceNotFound) GetTraceIdsOk() (*[]string, bool)`

GetTraceIdsOk returns a tuple with the TraceIds field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceIds

`func (o *TraceNotFound) SetTraceIds(v []string)`

SetTraceIds sets TraceIds field to given value.

### HasTraceIds

`func (o *TraceNotFound) HasTraceIds() bool`

HasTraceIds returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


