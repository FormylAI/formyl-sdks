# CreateDatasetVersionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**From** | Pointer to **int64** | The version whose cases the new one starts with (frozen or not). Empty when left out. | [optional] 

## Methods

### NewCreateDatasetVersionRequest

`func NewCreateDatasetVersionRequest() *CreateDatasetVersionRequest`

NewCreateDatasetVersionRequest instantiates a new CreateDatasetVersionRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateDatasetVersionRequestWithDefaults

`func NewCreateDatasetVersionRequestWithDefaults() *CreateDatasetVersionRequest`

NewCreateDatasetVersionRequestWithDefaults instantiates a new CreateDatasetVersionRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetFrom

`func (o *CreateDatasetVersionRequest) GetFrom() int64`

GetFrom returns the From field if non-nil, zero value otherwise.

### GetFromOk

`func (o *CreateDatasetVersionRequest) GetFromOk() (*int64, bool)`

GetFromOk returns a tuple with the From field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrom

`func (o *CreateDatasetVersionRequest) SetFrom(v int64)`

SetFrom sets From field to given value.

### HasFrom

`func (o *CreateDatasetVersionRequest) HasFrom() bool`

HasFrom returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


