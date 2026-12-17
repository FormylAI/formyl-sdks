# ComputeRefusal

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Limit** | Pointer to **int64** |  | [optional] 
**Provider** | Pointer to **string** |  | [optional] 
**Model** | Pointer to **string** |  | [optional] 
**Earliest** | Pointer to **time.Time** |  | [optional] 
**Latest** | Pointer to **time.Time** |  | [optional] 
**PeriodId** | Pointer to **string** |  | [optional] 

## Methods

### NewComputeRefusal

`func NewComputeRefusal(error_ string, ) *ComputeRefusal`

NewComputeRefusal instantiates a new ComputeRefusal object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComputeRefusalWithDefaults

`func NewComputeRefusalWithDefaults() *ComputeRefusal`

NewComputeRefusalWithDefaults instantiates a new ComputeRefusal object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *ComputeRefusal) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *ComputeRefusal) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *ComputeRefusal) SetError(v string)`

SetError sets Error field to given value.


### GetLimit

`func (o *ComputeRefusal) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *ComputeRefusal) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *ComputeRefusal) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *ComputeRefusal) HasLimit() bool`

HasLimit returns a boolean if a field has been set.

### GetProvider

`func (o *ComputeRefusal) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *ComputeRefusal) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *ComputeRefusal) SetProvider(v string)`

SetProvider sets Provider field to given value.

### HasProvider

`func (o *ComputeRefusal) HasProvider() bool`

HasProvider returns a boolean if a field has been set.

### GetModel

`func (o *ComputeRefusal) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *ComputeRefusal) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *ComputeRefusal) SetModel(v string)`

SetModel sets Model field to given value.

### HasModel

`func (o *ComputeRefusal) HasModel() bool`

HasModel returns a boolean if a field has been set.

### GetEarliest

`func (o *ComputeRefusal) GetEarliest() time.Time`

GetEarliest returns the Earliest field if non-nil, zero value otherwise.

### GetEarliestOk

`func (o *ComputeRefusal) GetEarliestOk() (*time.Time, bool)`

GetEarliestOk returns a tuple with the Earliest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEarliest

`func (o *ComputeRefusal) SetEarliest(v time.Time)`

SetEarliest sets Earliest field to given value.

### HasEarliest

`func (o *ComputeRefusal) HasEarliest() bool`

HasEarliest returns a boolean if a field has been set.

### GetLatest

`func (o *ComputeRefusal) GetLatest() time.Time`

GetLatest returns the Latest field if non-nil, zero value otherwise.

### GetLatestOk

`func (o *ComputeRefusal) GetLatestOk() (*time.Time, bool)`

GetLatestOk returns a tuple with the Latest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLatest

`func (o *ComputeRefusal) SetLatest(v time.Time)`

SetLatest sets Latest field to given value.

### HasLatest

`func (o *ComputeRefusal) HasLatest() bool`

HasLatest returns a boolean if a field has been set.

### GetPeriodId

`func (o *ComputeRefusal) GetPeriodId() string`

GetPeriodId returns the PeriodId field if non-nil, zero value otherwise.

### GetPeriodIdOk

`func (o *ComputeRefusal) GetPeriodIdOk() (*string, bool)`

GetPeriodIdOk returns a tuple with the PeriodId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPeriodId

`func (o *ComputeRefusal) SetPeriodId(v string)`

SetPeriodId sets PeriodId field to given value.

### HasPeriodId

`func (o *ComputeRefusal) HasPeriodId() bool`

HasPeriodId returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


