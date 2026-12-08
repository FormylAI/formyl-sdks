# SubmitVerdictRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Value** | [**SubmitVerdictRequestValue**](SubmitVerdictRequestValue.md) |  | 
**Reason** | Pointer to **NullableString** | Why, at most 16 KiB. | [optional] 

## Methods

### NewSubmitVerdictRequest

`func NewSubmitVerdictRequest(value SubmitVerdictRequestValue, ) *SubmitVerdictRequest`

NewSubmitVerdictRequest instantiates a new SubmitVerdictRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSubmitVerdictRequestWithDefaults

`func NewSubmitVerdictRequestWithDefaults() *SubmitVerdictRequest`

NewSubmitVerdictRequestWithDefaults instantiates a new SubmitVerdictRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetValue

`func (o *SubmitVerdictRequest) GetValue() SubmitVerdictRequestValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *SubmitVerdictRequest) GetValueOk() (*SubmitVerdictRequestValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *SubmitVerdictRequest) SetValue(v SubmitVerdictRequestValue)`

SetValue sets Value field to given value.


### GetReason

`func (o *SubmitVerdictRequest) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *SubmitVerdictRequest) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *SubmitVerdictRequest) SetReason(v string)`

SetReason sets Reason field to given value.

### HasReason

`func (o *SubmitVerdictRequest) HasReason() bool`

HasReason returns a boolean if a field has been set.

### SetReasonNil

`func (o *SubmitVerdictRequest) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *SubmitVerdictRequest) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


