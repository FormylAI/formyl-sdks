# DecisionError

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Step** | **string** | &#x60;scores&#x60;: the scores didn&#39;t arrive in time; &#x60;comparison&#x60;: the comparison was refused or failed; &#x60;api&#x60;: formyl didn&#39;t answer. | 
**Message** | **string** | The error&#39;s message, as the client printed it. | 

## Methods

### NewDecisionError

`func NewDecisionError(step string, message string, ) *DecisionError`

NewDecisionError instantiates a new DecisionError object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionErrorWithDefaults

`func NewDecisionErrorWithDefaults() *DecisionError`

NewDecisionErrorWithDefaults instantiates a new DecisionError object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetStep

`func (o *DecisionError) GetStep() string`

GetStep returns the Step field if non-nil, zero value otherwise.

### GetStepOk

`func (o *DecisionError) GetStepOk() (*string, bool)`

GetStepOk returns a tuple with the Step field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStep

`func (o *DecisionError) SetStep(v string)`

SetStep sets Step field to given value.


### GetMessage

`func (o *DecisionError) GetMessage() string`

GetMessage returns the Message field if non-nil, zero value otherwise.

### GetMessageOk

`func (o *DecisionError) GetMessageOk() (*string, bool)`

GetMessageOk returns a tuple with the Message field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessage

`func (o *DecisionError) SetMessage(v string)`

SetMessage sets Message field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


