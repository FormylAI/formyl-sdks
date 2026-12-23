# DecisionComparisonInput

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Text** | **NullableString** | The comparison&#39;s body, exactly as getComparison answered it; null when it was left out (&#x60;leftOut&#x60;, which is then set; it is null exactly when the text is sent). | 
**Sha256** | **string** | The body&#39;s SHA-256 (of its UTF-8), lowercase hex: kept when its text is left out. | 
**Request** | **map[string][]string** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). | 
**Signature** | **NullableString** | The &#x60;Formyl-Signature&#x60; header getComparison answered with the body, as received; null without one. | 
**LeftOut** | **NullableString** | &#x60;too_large&#x60;: the record would have passed 4 MiB with the comparison&#39;s text, so the text was left out and its SHA-256 kept. &#x60;from_record&#x60;: the comparison is the one already recorded on this run against the same baseline with this &#x60;sha256&#x60;; its text isn&#39;t sent again. Null when it is there. | 

## Methods

### NewDecisionComparisonInput

`func NewDecisionComparisonInput(text NullableString, sha256 string, request map[string][]string, signature NullableString, leftOut NullableString, ) *DecisionComparisonInput`

NewDecisionComparisonInput instantiates a new DecisionComparisonInput object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionComparisonInputWithDefaults

`func NewDecisionComparisonInputWithDefaults() *DecisionComparisonInput`

NewDecisionComparisonInputWithDefaults instantiates a new DecisionComparisonInput object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetText

`func (o *DecisionComparisonInput) GetText() string`

GetText returns the Text field if non-nil, zero value otherwise.

### GetTextOk

`func (o *DecisionComparisonInput) GetTextOk() (*string, bool)`

GetTextOk returns a tuple with the Text field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetText

`func (o *DecisionComparisonInput) SetText(v string)`

SetText sets Text field to given value.


### SetTextNil

`func (o *DecisionComparisonInput) SetTextNil(b bool)`

 SetTextNil sets the value for Text to be an explicit nil

### UnsetText
`func (o *DecisionComparisonInput) UnsetText()`

UnsetText ensures that no value is present for Text, not even an explicit nil
### GetSha256

`func (o *DecisionComparisonInput) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionComparisonInput) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionComparisonInput) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### GetRequest

`func (o *DecisionComparisonInput) GetRequest() map[string][]string`

GetRequest returns the Request field if non-nil, zero value otherwise.

### GetRequestOk

`func (o *DecisionComparisonInput) GetRequestOk() (*map[string][]string, bool)`

GetRequestOk returns a tuple with the Request field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRequest

`func (o *DecisionComparisonInput) SetRequest(v map[string][]string)`

SetRequest sets Request field to given value.


### GetSignature

`func (o *DecisionComparisonInput) GetSignature() string`

GetSignature returns the Signature field if non-nil, zero value otherwise.

### GetSignatureOk

`func (o *DecisionComparisonInput) GetSignatureOk() (*string, bool)`

GetSignatureOk returns a tuple with the Signature field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSignature

`func (o *DecisionComparisonInput) SetSignature(v string)`

SetSignature sets Signature field to given value.


### SetSignatureNil

`func (o *DecisionComparisonInput) SetSignatureNil(b bool)`

 SetSignatureNil sets the value for Signature to be an explicit nil

### UnsetSignature
`func (o *DecisionComparisonInput) UnsetSignature()`

UnsetSignature ensures that no value is present for Signature, not even an explicit nil
### GetLeftOut

`func (o *DecisionComparisonInput) GetLeftOut() string`

GetLeftOut returns the LeftOut field if non-nil, zero value otherwise.

### GetLeftOutOk

`func (o *DecisionComparisonInput) GetLeftOutOk() (*string, bool)`

GetLeftOutOk returns a tuple with the LeftOut field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLeftOut

`func (o *DecisionComparisonInput) SetLeftOut(v string)`

SetLeftOut sets LeftOut field to given value.


### SetLeftOutNil

`func (o *DecisionComparisonInput) SetLeftOutNil(b bool)`

 SetLeftOutNil sets the value for LeftOut to be an explicit nil

### UnsetLeftOut
`func (o *DecisionComparisonInput) UnsetLeftOut()`

UnsetLeftOut ensures that no value is present for LeftOut, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


