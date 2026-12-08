# EmailChoices

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Choices** | [**[]EmailChoice**](EmailChoice.md) | Every kind, in a fixed order. | 
**Suppressed** | **NullableBool** | Whether the member&#39;s address can&#39;t be reached (it bounced, was complained of, or Resend refuses it): no email goes to it. Null when formyl can&#39;t tell now (Clerk didn&#39;t answer, or the member has no verified address). | 

## Methods

### NewEmailChoices

`func NewEmailChoices(choices []EmailChoice, suppressed NullableBool, ) *EmailChoices`

NewEmailChoices instantiates a new EmailChoices object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEmailChoicesWithDefaults

`func NewEmailChoicesWithDefaults() *EmailChoices`

NewEmailChoicesWithDefaults instantiates a new EmailChoices object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetChoices

`func (o *EmailChoices) GetChoices() []EmailChoice`

GetChoices returns the Choices field if non-nil, zero value otherwise.

### GetChoicesOk

`func (o *EmailChoices) GetChoicesOk() (*[]EmailChoice, bool)`

GetChoicesOk returns a tuple with the Choices field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChoices

`func (o *EmailChoices) SetChoices(v []EmailChoice)`

SetChoices sets Choices field to given value.


### GetSuppressed

`func (o *EmailChoices) GetSuppressed() bool`

GetSuppressed returns the Suppressed field if non-nil, zero value otherwise.

### GetSuppressedOk

`func (o *EmailChoices) GetSuppressedOk() (*bool, bool)`

GetSuppressedOk returns a tuple with the Suppressed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSuppressed

`func (o *EmailChoices) SetSuppressed(v bool)`

SetSuppressed sets Suppressed field to given value.


### SetSuppressedNil

`func (o *EmailChoices) SetSuppressedNil(b bool)`

 SetSuppressedNil sets the value for Suppressed to be an explicit nil

### UnsetSuppressed
`func (o *EmailChoices) UnsetSuppressed()`

UnsetSuppressed ensures that no value is present for Suppressed, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


