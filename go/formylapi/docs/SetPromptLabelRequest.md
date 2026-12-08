# SetPromptLabelRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Version** | **int64** | The version&#39;s number; anything but an integer of at least 1 is 400 &#x60;bad_request&#x60;. | 

## Methods

### NewSetPromptLabelRequest

`func NewSetPromptLabelRequest(version int64, ) *SetPromptLabelRequest`

NewSetPromptLabelRequest instantiates a new SetPromptLabelRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSetPromptLabelRequestWithDefaults

`func NewSetPromptLabelRequestWithDefaults() *SetPromptLabelRequest`

NewSetPromptLabelRequestWithDefaults instantiates a new SetPromptLabelRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetVersion

`func (o *SetPromptLabelRequest) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *SetPromptLabelRequest) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *SetPromptLabelRequest) SetVersion(v int64)`

SetVersion sets Version field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


