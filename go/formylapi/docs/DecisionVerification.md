# DecisionVerification

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**State** | **string** |  | 
**ServedAt** | **NullableTime** | When formyl served the comparison, for &#x60;verified&#x60;; null otherwise. | 
**Reason** | **NullableString** | Why it &#x60;failed&#x60;; null otherwise. | 

## Methods

### NewDecisionVerification

`func NewDecisionVerification(state string, servedAt NullableTime, reason NullableString, ) *DecisionVerification`

NewDecisionVerification instantiates a new DecisionVerification object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionVerificationWithDefaults

`func NewDecisionVerificationWithDefaults() *DecisionVerification`

NewDecisionVerificationWithDefaults instantiates a new DecisionVerification object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetState

`func (o *DecisionVerification) GetState() string`

GetState returns the State field if non-nil, zero value otherwise.

### GetStateOk

`func (o *DecisionVerification) GetStateOk() (*string, bool)`

GetStateOk returns a tuple with the State field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetState

`func (o *DecisionVerification) SetState(v string)`

SetState sets State field to given value.


### GetServedAt

`func (o *DecisionVerification) GetServedAt() time.Time`

GetServedAt returns the ServedAt field if non-nil, zero value otherwise.

### GetServedAtOk

`func (o *DecisionVerification) GetServedAtOk() (*time.Time, bool)`

GetServedAtOk returns a tuple with the ServedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetServedAt

`func (o *DecisionVerification) SetServedAt(v time.Time)`

SetServedAt sets ServedAt field to given value.


### SetServedAtNil

`func (o *DecisionVerification) SetServedAtNil(b bool)`

 SetServedAtNil sets the value for ServedAt to be an explicit nil

### UnsetServedAt
`func (o *DecisionVerification) UnsetServedAt()`

UnsetServedAt ensures that no value is present for ServedAt, not even an explicit nil
### GetReason

`func (o *DecisionVerification) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *DecisionVerification) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *DecisionVerification) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *DecisionVerification) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *DecisionVerification) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


