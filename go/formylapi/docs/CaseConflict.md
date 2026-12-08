# CaseConflict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Keys** | Pointer to **[]string** | For &#x60;duplicate_key&#x60;, the keys the version holds or that were sent twice. | [optional] 
**TraceIds** | Pointer to **[]string** | For addCasesFromTraces&#39; &#x60;duplicate_key&#x60; (1.10.0), the traces whose cases would have those keys. | [optional] 

## Methods

### NewCaseConflict

`func NewCaseConflict(error_ string, ) *CaseConflict`

NewCaseConflict instantiates a new CaseConflict object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseConflictWithDefaults

`func NewCaseConflictWithDefaults() *CaseConflict`

NewCaseConflictWithDefaults instantiates a new CaseConflict object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *CaseConflict) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *CaseConflict) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *CaseConflict) SetError(v string)`

SetError sets Error field to given value.


### GetKeys

`func (o *CaseConflict) GetKeys() []string`

GetKeys returns the Keys field if non-nil, zero value otherwise.

### GetKeysOk

`func (o *CaseConflict) GetKeysOk() (*[]string, bool)`

GetKeysOk returns a tuple with the Keys field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeys

`func (o *CaseConflict) SetKeys(v []string)`

SetKeys sets Keys field to given value.

### HasKeys

`func (o *CaseConflict) HasKeys() bool`

HasKeys returns a boolean if a field has been set.

### GetTraceIds

`func (o *CaseConflict) GetTraceIds() []string`

GetTraceIds returns the TraceIds field if non-nil, zero value otherwise.

### GetTraceIdsOk

`func (o *CaseConflict) GetTraceIdsOk() (*[]string, bool)`

GetTraceIdsOk returns a tuple with the TraceIds field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceIds

`func (o *CaseConflict) SetTraceIds(v []string)`

SetTraceIds sets TraceIds field to given value.

### HasTraceIds

`func (o *CaseConflict) HasTraceIds() bool`

HasTraceIds returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


