# AcceptanceFailure

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Target** | [**NullableAcceptanceFailureTarget**](AcceptanceFailureTarget.md) |  | 
**Kind** | **string** |  | 
**Text** | **string** | The failure&#39;s line, at most 1,000 characters (UTF-16 code units). | 

## Methods

### NewAcceptanceFailure

`func NewAcceptanceFailure(target NullableAcceptanceFailureTarget, kind string, text string, ) *AcceptanceFailure`

NewAcceptanceFailure instantiates a new AcceptanceFailure object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptanceFailureWithDefaults

`func NewAcceptanceFailureWithDefaults() *AcceptanceFailure`

NewAcceptanceFailureWithDefaults instantiates a new AcceptanceFailure object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTarget

`func (o *AcceptanceFailure) GetTarget() AcceptanceFailureTarget`

GetTarget returns the Target field if non-nil, zero value otherwise.

### GetTargetOk

`func (o *AcceptanceFailure) GetTargetOk() (*AcceptanceFailureTarget, bool)`

GetTargetOk returns a tuple with the Target field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTarget

`func (o *AcceptanceFailure) SetTarget(v AcceptanceFailureTarget)`

SetTarget sets Target field to given value.


### SetTargetNil

`func (o *AcceptanceFailure) SetTargetNil(b bool)`

 SetTargetNil sets the value for Target to be an explicit nil

### UnsetTarget
`func (o *AcceptanceFailure) UnsetTarget()`

UnsetTarget ensures that no value is present for Target, not even an explicit nil
### GetKind

`func (o *AcceptanceFailure) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *AcceptanceFailure) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *AcceptanceFailure) SetKind(v string)`

SetKind sets Kind field to given value.


### GetText

`func (o *AcceptanceFailure) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *AcceptanceFailure) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *AcceptanceFailure) SetText(v string)`

SetText sets Text field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


