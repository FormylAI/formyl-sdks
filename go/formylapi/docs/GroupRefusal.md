# GroupRefusal

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**GroupBy** | Pointer to **string** | For &#x60;unknown_group_key&#x60;, the key as sent. | [optional] 
**Limit** | Pointer to **int64** | For &#x60;too_many_groups&#x60;, the most groups of values. | [optional] 

## Methods

### NewGroupRefusal

`func NewGroupRefusal(error_ string, ) *GroupRefusal`

NewGroupRefusal instantiates a new GroupRefusal object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGroupRefusalWithDefaults

`func NewGroupRefusalWithDefaults() *GroupRefusal`

NewGroupRefusalWithDefaults instantiates a new GroupRefusal object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *GroupRefusal) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *GroupRefusal) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *GroupRefusal) SetError(v string)`

SetError sets Error field to given value.


### GetGroupBy

`func (o *GroupRefusal) GetGroupBy() string`

GetGroupBy returns the GroupBy field if non-nil, zero value otherwise.

### GetGroupByOk

`func (o *GroupRefusal) GetGroupByOk() (*string, bool)`

GetGroupByOk returns a tuple with the GroupBy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGroupBy

`func (o *GroupRefusal) SetGroupBy(v string)`

SetGroupBy sets GroupBy field to given value.

### HasGroupBy

`func (o *GroupRefusal) HasGroupBy() bool`

HasGroupBy returns a boolean if a field has been set.

### GetLimit

`func (o *GroupRefusal) GetLimit() int64`

GetLimit returns the Limit field if non-nil, zero value otherwise.

### GetLimitOk

`func (o *GroupRefusal) GetLimitOk() (*int64, bool)`

GetLimitOk returns a tuple with the Limit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLimit

`func (o *GroupRefusal) SetLimit(v int64)`

SetLimit sets Limit field to given value.

### HasLimit

`func (o *GroupRefusal) HasLimit() bool`

HasLimit returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


