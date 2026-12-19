# RefusedRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Dataset** | [**RefusedRunDataset**](RefusedRunDataset.md) |  | 
**Reasons** | **[]string** | Empty for the baseline. Else &#x60;other_version&#x60;, &#x60;other_dataset&#x60; or &#x60;other_project&#x60;. Plain strings, not an enum: show one you don&#39;t know as it is. | 

## Methods

### NewRefusedRun

`func NewRefusedRun(id string, name string, dataset RefusedRunDataset, reasons []string, ) *RefusedRun`

NewRefusedRun instantiates a new RefusedRun object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRefusedRunWithDefaults

`func NewRefusedRunWithDefaults() *RefusedRun`

NewRefusedRunWithDefaults instantiates a new RefusedRun object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *RefusedRun) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *RefusedRun) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *RefusedRun) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *RefusedRun) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *RefusedRun) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *RefusedRun) SetName(v string)`

SetName sets Name field to given value.


### GetDataset

`func (o *RefusedRun) GetDataset() RefusedRunDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *RefusedRun) GetDatasetOk() (*RefusedRunDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *RefusedRun) SetDataset(v RefusedRunDataset)`

SetDataset sets Dataset field to given value.


### GetReasons

`func (o *RefusedRun) GetReasons() []string`

GetReasons returns the Reasons field if non-nil, zero value otherwise.

### GetReasonsOk

`func (o *RefusedRun) GetReasonsOk() (*[]string, bool)`

GetReasonsOk returns a tuple with the Reasons field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReasons

`func (o *RefusedRun) SetReasons(v []string)`

SetReasons sets Reasons field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


