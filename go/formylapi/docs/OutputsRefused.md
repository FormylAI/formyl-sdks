# OutputsRefused

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Error** | **string** |  | 
**Keys** | Pointer to **[]string** | For &#x60;unknown_case&#x60;, the keys the run&#39;s version doesn&#39;t hold. | [optional] 
**Trials** | Pointer to **int64** | For &#x60;trial_out_of_range&#x60;, the run&#39;s trials. | [optional] 
**Outputs** | Pointer to [**[]OutputsRefusedOutputsInner**](OutputsRefusedOutputsInner.md) | The outputs refused; for &#x60;metric_not_finite&#x60;, with the metric. | [optional] 

## Methods

### NewOutputsRefused

`func NewOutputsRefused(error_ string, ) *OutputsRefused`

NewOutputsRefused instantiates a new OutputsRefused object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOutputsRefusedWithDefaults

`func NewOutputsRefusedWithDefaults() *OutputsRefused`

NewOutputsRefusedWithDefaults instantiates a new OutputsRefused object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetError

`func (o *OutputsRefused) GetError() string`

GetError returns the Error field if non-nil, zero value otherwise.

### GetErrorOk

`func (o *OutputsRefused) GetErrorOk() (*string, bool)`

GetErrorOk returns a tuple with the Error field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetError

`func (o *OutputsRefused) SetError(v string)`

SetError sets Error field to given value.


### GetKeys

`func (o *OutputsRefused) GetKeys() []string`

GetKeys returns the Keys field if non-nil, zero value otherwise.

### GetKeysOk

`func (o *OutputsRefused) GetKeysOk() (*[]string, bool)`

GetKeysOk returns a tuple with the Keys field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeys

`func (o *OutputsRefused) SetKeys(v []string)`

SetKeys sets Keys field to given value.

### HasKeys

`func (o *OutputsRefused) HasKeys() bool`

HasKeys returns a boolean if a field has been set.

### GetTrials

`func (o *OutputsRefused) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *OutputsRefused) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *OutputsRefused) SetTrials(v int64)`

SetTrials sets Trials field to given value.

### HasTrials

`func (o *OutputsRefused) HasTrials() bool`

HasTrials returns a boolean if a field has been set.

### GetOutputs

`func (o *OutputsRefused) GetOutputs() []OutputsRefusedOutputsInner`

GetOutputs returns the Outputs field if non-nil, zero value otherwise.

### GetOutputsOk

`func (o *OutputsRefused) GetOutputsOk() (*[]OutputsRefusedOutputsInner, bool)`

GetOutputsOk returns a tuple with the Outputs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputs

`func (o *OutputsRefused) SetOutputs(v []OutputsRefusedOutputsInner)`

SetOutputs sets Outputs field to given value.

### HasOutputs

`func (o *OutputsRefused) HasOutputs() bool`

HasOutputs returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


