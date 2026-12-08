# CaseInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Key** | **string** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. | 
**Input** | **interface{}** | What the agent is given: any JSON value. | 
**Expected** | Pointer to **interface{}** | What it should answer, when known: any JSON value. Null or left out when not. | [optional] 
**Metadata** | Pointer to **map[string]interface{}** |  | [optional] 
**Source** | Pointer to **string** | &#x60;written&#x60; for a case a person or a coding agent wrote; &#x60;upload&#x60; for one sent from elsewhere. | [optional] [default to "upload"]

## Methods

### NewCaseInput

`func NewCaseInput(key string, input interface{}, ) *CaseInput`

NewCaseInput instantiates a new CaseInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseInputWithDefaults

`func NewCaseInputWithDefaults() *CaseInput`

NewCaseInputWithDefaults instantiates a new CaseInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKey

`func (o *CaseInput) GetKey() string`

GetKey returns the Key field if non-nil, zero value otherwise.

### GetKeyOk

`func (o *CaseInput) GetKeyOk() (*string, bool)`

GetKeyOk returns a tuple with the Key field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKey

`func (o *CaseInput) SetKey(v string)`

SetKey sets Key field to given value.


### GetInput

`func (o *CaseInput) GetInput() interface{}`

GetInput returns the Input field if non-nil, zero value otherwise.

### GetInputOk

`func (o *CaseInput) GetInputOk() (*interface{}, bool)`

GetInputOk returns a tuple with the Input field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInput

`func (o *CaseInput) SetInput(v interface{})`

SetInput sets Input field to given value.


### SetInputNil

`func (o *CaseInput) SetInputNil(b bool)`

 SetInputNil sets the value for Input to be an explicit nil

### UnsetInput
`func (o *CaseInput) UnsetInput()`

UnsetInput ensures that no value is present for Input, not even an explicit nil
### GetExpected

`func (o *CaseInput) GetExpected() interface{}`

GetExpected returns the Expected field if non-nil, zero value otherwise.

### GetExpectedOk

`func (o *CaseInput) GetExpectedOk() (*interface{}, bool)`

GetExpectedOk returns a tuple with the Expected field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetExpected

`func (o *CaseInput) SetExpected(v interface{})`

SetExpected sets Expected field to given value.

### HasExpected

`func (o *CaseInput) HasExpected() bool`

HasExpected returns a boolean if a field has been set.

### SetExpectedNil

`func (o *CaseInput) SetExpectedNil(b bool)`

 SetExpectedNil sets the value for Expected to be an explicit nil

### UnsetExpected
`func (o *CaseInput) UnsetExpected()`

UnsetExpected ensures that no value is present for Expected, not even an explicit nil
### GetMetadata

`func (o *CaseInput) GetMetadata() map[string]interface{}`

GetMetadata returns the Metadata field if non-nil, zero value otherwise.

### GetMetadataOk

`func (o *CaseInput) GetMetadataOk() (*map[string]interface{}, bool)`

GetMetadataOk returns a tuple with the Metadata field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMetadata

`func (o *CaseInput) SetMetadata(v map[string]interface{})`

SetMetadata sets Metadata field to given value.

### HasMetadata

`func (o *CaseInput) HasMetadata() bool`

HasMetadata returns a boolean if a field has been set.

### GetSource

`func (o *CaseInput) GetSource() string`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *CaseInput) GetSourceOk() (*string, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *CaseInput) SetSource(v string)`

SetSource sets Source field to given value.

### HasSource

`func (o *CaseInput) HasSource() bool`

HasSource returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


