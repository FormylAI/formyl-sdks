# ReviewItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Input** | **interface{}** | The case&#39;s input. | 
**Expected** | **interface{}** | The case&#39;s expected value, or null. | 
**Output** | **interface{}** | The output&#39;s outcome. | 
**A** | **interface{}** | One run&#39;s outcome, shown as A. | 
**B** | **interface{}** | The other run&#39;s outcome, shown as B. | 

## Methods

### NewReviewItem

`func NewReviewItem(id string, input interface{}, expected interface{}, output interface{}, a interface{}, b interface{}, ) *ReviewItem`

NewReviewItem instantiates a new ReviewItem object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewItemWithDefaults

`func NewReviewItemWithDefaults() *ReviewItem`

NewReviewItemWithDefaults instantiates a new ReviewItem object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ReviewItem) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ReviewItem) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ReviewItem) SetId(v string)`

SetId sets Id field to given value.


### GetInput

`func (o *ReviewItem) GetInput() interface{}`

GetInput returns the Input field if non-nil, zero value otherwise.

### GetInputOk

`func (o *ReviewItem) GetInputOk() (*interface{}, bool)`

GetInputOk returns a tuple with the Input field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInput

`func (o *ReviewItem) SetInput(v interface{})`

SetInput sets Input field to given value.


### SetInputNil

`func (o *ReviewItem) SetInputNil(b bool)`

 SetInputNil sets the value for Input to be an explicit nil

### UnsetInput
`func (o *ReviewItem) UnsetInput()`

UnsetInput ensures that no value is present for Input, not even an explicit nil
### GetExpected

`func (o *ReviewItem) GetExpected() interface{}`

GetExpected returns the Expected field if non-nil, zero value otherwise.

### GetExpectedOk

`func (o *ReviewItem) GetExpectedOk() (*interface{}, bool)`

GetExpectedOk returns a tuple with the Expected field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetExpected

`func (o *ReviewItem) SetExpected(v interface{})`

SetExpected sets Expected field to given value.


### SetExpectedNil

`func (o *ReviewItem) SetExpectedNil(b bool)`

 SetExpectedNil sets the value for Expected to be an explicit nil

### UnsetExpected
`func (o *ReviewItem) UnsetExpected()`

UnsetExpected ensures that no value is present for Expected, not even an explicit nil
### GetOutput

`func (o *ReviewItem) GetOutput() interface{}`

GetOutput returns the Output field if non-nil, zero value otherwise.

### GetOutputOk

`func (o *ReviewItem) GetOutputOk() (*interface{}, bool)`

GetOutputOk returns a tuple with the Output field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutput

`func (o *ReviewItem) SetOutput(v interface{})`

SetOutput sets Output field to given value.


### SetOutputNil

`func (o *ReviewItem) SetOutputNil(b bool)`

 SetOutputNil sets the value for Output to be an explicit nil

### UnsetOutput
`func (o *ReviewItem) UnsetOutput()`

UnsetOutput ensures that no value is present for Output, not even an explicit nil
### GetA

`func (o *ReviewItem) GetA() interface{}`

GetA returns the A field if non-nil, zero value otherwise.

### GetAOk

`func (o *ReviewItem) GetAOk() (*interface{}, bool)`

GetAOk returns a tuple with the A field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetA

`func (o *ReviewItem) SetA(v interface{})`

SetA sets A field to given value.


### SetANil

`func (o *ReviewItem) SetANil(b bool)`

 SetANil sets the value for A to be an explicit nil

### UnsetA
`func (o *ReviewItem) UnsetA()`

UnsetA ensures that no value is present for A, not even an explicit nil
### GetB

`func (o *ReviewItem) GetB() interface{}`

GetB returns the B field if non-nil, zero value otherwise.

### GetBOk

`func (o *ReviewItem) GetBOk() (*interface{}, bool)`

GetBOk returns a tuple with the B field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetB

`func (o *ReviewItem) SetB(v interface{})`

SetB sets B field to given value.


### SetBNil

`func (o *ReviewItem) SetBNil(b bool)`

 SetBNil sets the value for B to be an explicit nil

### UnsetB
`func (o *ReviewItem) UnsetB()`

UnsetB ensures that no value is present for B, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


