# RunIdentity

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Git** | [**RunGit**](RunGit.md) |  | 
**Dataset** | [**RunDataset**](RunDataset.md) |  | 
**Scorers** | [**[]RunIdentityScorersInner**](RunIdentityScorersInner.md) |  | 

## Methods

### NewRunIdentity

`func NewRunIdentity(id string, name string, git RunGit, dataset RunDataset, scorers []RunIdentityScorersInner, ) *RunIdentity`

NewRunIdentity instantiates a new RunIdentity object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunIdentityWithDefaults

`func NewRunIdentityWithDefaults() *RunIdentity`

NewRunIdentityWithDefaults instantiates a new RunIdentity object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *RunIdentity) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *RunIdentity) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *RunIdentity) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *RunIdentity) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *RunIdentity) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *RunIdentity) SetName(v string)`

SetName sets Name field to given value.


### GetGit

`func (o *RunIdentity) GetGit() RunGit`

GetGit returns the Git field if non-nil, zero value otherwise.

### GetGitOk

`func (o *RunIdentity) GetGitOk() (*RunGit, bool)`

GetGitOk returns a tuple with the Git field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGit

`func (o *RunIdentity) SetGit(v RunGit)`

SetGit sets Git field to given value.


### GetDataset

`func (o *RunIdentity) GetDataset() RunDataset`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *RunIdentity) GetDatasetOk() (*RunDataset, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *RunIdentity) SetDataset(v RunDataset)`

SetDataset sets Dataset field to given value.


### GetScorers

`func (o *RunIdentity) GetScorers() []RunIdentityScorersInner`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *RunIdentity) GetScorersOk() (*[]RunIdentityScorersInner, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *RunIdentity) SetScorers(v []RunIdentityScorersInner)`

SetScorers sets Scorers field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


