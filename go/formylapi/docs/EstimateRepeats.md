# EstimateRepeats

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Available** | **bool** |  | 
**Reason** | **NullableString** | Why repeats are unavailable: &#x60;single_trial&#x60; (fewer than 10 cases with 2 or more usable trials on a side). A string; null when available. | 
**Options** | [**[]EstimateRepeat**](EstimateRepeat.md) | Trials 1 to 10 a case, each with the cases needed and the cost; empty when unavailable. | 
**RepeatingStopsHelpingAt** | **NullableInt64** | The first trial count past which one more trial cuts the cases needed by less than 10% (10 if none). | 

## Methods

### NewEstimateRepeats

`func NewEstimateRepeats(available bool, reason NullableString, options []EstimateRepeat, repeatingStopsHelpingAt NullableInt64, ) *EstimateRepeats`

NewEstimateRepeats instantiates a new EstimateRepeats object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateRepeatsWithDefaults

`func NewEstimateRepeatsWithDefaults() *EstimateRepeats`

NewEstimateRepeatsWithDefaults instantiates a new EstimateRepeats object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAvailable

`func (o *EstimateRepeats) GetAvailable() bool`

GetAvailable returns the Available field if non-nil, zero value otherwise.

### GetAvailableOk

`func (o *EstimateRepeats) GetAvailableOk() (*bool, bool)`

GetAvailableOk returns a tuple with the Available field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAvailable

`func (o *EstimateRepeats) SetAvailable(v bool)`

SetAvailable sets Available field to given value.


### GetReason

`func (o *EstimateRepeats) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *EstimateRepeats) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *EstimateRepeats) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *EstimateRepeats) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *EstimateRepeats) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil
### GetOptions

`func (o *EstimateRepeats) GetOptions() []EstimateRepeat`

GetOptions returns the Options field if non-nil, zero value otherwise.

### GetOptionsOk

`func (o *EstimateRepeats) GetOptionsOk() (*[]EstimateRepeat, bool)`

GetOptionsOk returns a tuple with the Options field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOptions

`func (o *EstimateRepeats) SetOptions(v []EstimateRepeat)`

SetOptions sets Options field to given value.


### GetRepeatingStopsHelpingAt

`func (o *EstimateRepeats) GetRepeatingStopsHelpingAt() int64`

GetRepeatingStopsHelpingAt returns the RepeatingStopsHelpingAt field if non-nil, zero value otherwise.

### GetRepeatingStopsHelpingAtOk

`func (o *EstimateRepeats) GetRepeatingStopsHelpingAtOk() (*int64, bool)`

GetRepeatingStopsHelpingAtOk returns a tuple with the RepeatingStopsHelpingAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRepeatingStopsHelpingAt

`func (o *EstimateRepeats) SetRepeatingStopsHelpingAt(v int64)`

SetRepeatingStopsHelpingAt sets RepeatingStopsHelpingAt field to given value.


### SetRepeatingStopsHelpingAtNil

`func (o *EstimateRepeats) SetRepeatingStopsHelpingAtNil(b bool)`

 SetRepeatingStopsHelpingAtNil sets the value for RepeatingStopsHelpingAt to be an explicit nil

### UnsetRepeatingStopsHelpingAt
`func (o *EstimateRepeats) UnsetRepeatingStopsHelpingAt()`

UnsetRepeatingStopsHelpingAt ensures that no value is present for RepeatingStopsHelpingAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


