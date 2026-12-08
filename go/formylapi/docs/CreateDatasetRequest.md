# CreateDatasetRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Project** | Pointer to **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**Name** | **string** | Unique in the project among the datasets not deleted. | 
**Description** | Pointer to **NullableString** |  | [optional] 

## Methods

### NewCreateDatasetRequest

`func NewCreateDatasetRequest(name string, ) *CreateDatasetRequest`

NewCreateDatasetRequest instantiates a new CreateDatasetRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateDatasetRequestWithDefaults

`func NewCreateDatasetRequestWithDefaults() *CreateDatasetRequest`

NewCreateDatasetRequestWithDefaults instantiates a new CreateDatasetRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProject

`func (o *CreateDatasetRequest) GetProject() string`

GetProject returns the Project field if non-nil, zero value otherwise.

### GetProjectOk

`func (o *CreateDatasetRequest) GetProjectOk() (*string, bool)`

GetProjectOk returns a tuple with the Project field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProject

`func (o *CreateDatasetRequest) SetProject(v string)`

SetProject sets Project field to given value.

### HasProject

`func (o *CreateDatasetRequest) HasProject() bool`

HasProject returns a boolean if a field has been set.

### GetName

`func (o *CreateDatasetRequest) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *CreateDatasetRequest) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *CreateDatasetRequest) SetName(v string)`

SetName sets Name field to given value.


### GetDescription

`func (o *CreateDatasetRequest) GetDescription() string`

GetDescription returns the Description field if non-nil, zero value otherwise.

### GetDescriptionOk

`func (o *CreateDatasetRequest) GetDescriptionOk() (*string, bool)`

GetDescriptionOk returns a tuple with the Description field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDescription

`func (o *CreateDatasetRequest) SetDescription(v string)`

SetDescription sets Description field to given value.

### HasDescription

`func (o *CreateDatasetRequest) HasDescription() bool`

HasDescription returns a boolean if a field has been set.

### SetDescriptionNil

`func (o *CreateDatasetRequest) SetDescriptionNil(b bool)`

 SetDescriptionNil sets the value for Description to be an explicit nil

### UnsetDescription
`func (o *CreateDatasetRequest) UnsetDescription()`

UnsetDescription ensures that no value is present for Description, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


