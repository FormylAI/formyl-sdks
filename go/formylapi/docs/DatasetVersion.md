# DatasetVersion

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Number** | **int64** |  | 
**CreatedAt** | **time.Time** |  | 
**FrozenAt** | **NullableTime** | When a run first used it; from then on its cases never change. Null for a draft. | 
**CaseCount** | **int64** |  | 

## Methods

### NewDatasetVersion

`func NewDatasetVersion(number int64, createdAt time.Time, frozenAt NullableTime, caseCount int64, ) *DatasetVersion`

NewDatasetVersion instantiates a new DatasetVersion object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDatasetVersionWithDefaults

`func NewDatasetVersionWithDefaults() *DatasetVersion`

NewDatasetVersionWithDefaults instantiates a new DatasetVersion object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetNumber

`func (o *DatasetVersion) GetNumber() int64`

GetNumber returns the Number field if non-nil, zero value otherwise.

### GetNumberOk

`func (o *DatasetVersion) GetNumberOk() (*int64, bool)`

GetNumberOk returns a tuple with the Number field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNumber

`func (o *DatasetVersion) SetNumber(v int64)`

SetNumber sets Number field to given value.


### GetCreatedAt

`func (o *DatasetVersion) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *DatasetVersion) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *DatasetVersion) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetFrozenAt

`func (o *DatasetVersion) GetFrozenAt() time.Time`

GetFrozenAt returns the FrozenAt field if non-nil, zero value otherwise.

### GetFrozenAtOk

`func (o *DatasetVersion) GetFrozenAtOk() (*time.Time, bool)`

GetFrozenAtOk returns a tuple with the FrozenAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFrozenAt

`func (o *DatasetVersion) SetFrozenAt(v time.Time)`

SetFrozenAt sets FrozenAt field to given value.


### SetFrozenAtNil

`func (o *DatasetVersion) SetFrozenAtNil(b bool)`

 SetFrozenAtNil sets the value for FrozenAt to be an explicit nil

### UnsetFrozenAt
`func (o *DatasetVersion) UnsetFrozenAt()`

UnsetFrozenAt ensures that no value is present for FrozenAt, not even an explicit nil
### GetCaseCount

`func (o *DatasetVersion) GetCaseCount() int64`

GetCaseCount returns the CaseCount field if non-nil, zero value otherwise.

### GetCaseCountOk

`func (o *DatasetVersion) GetCaseCountOk() (*int64, bool)`

GetCaseCountOk returns a tuple with the CaseCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseCount

`func (o *DatasetVersion) SetCaseCount(v int64)`

SetCaseCount sets CaseCount field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


