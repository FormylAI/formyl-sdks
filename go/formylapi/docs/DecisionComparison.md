# DecisionComparison

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Body** | **map[string]interface{}** | The comparison as getComparison answered it (a &#x60;Comparison&#x60;), each candidate&#39;s &#x60;breakdown&#x60; left out; null when the client left its text out (&#x60;leftOut&#x60;). | 
**Sha256** | **string** | The SHA-256 of the whole body as the client read it, &#x60;breakdown&#x60; included, lowercase hex. | 
**Request** | **map[string][]string** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). | 
**Signature** | **NullableString** | The &#x60;Formyl-Signature&#x60; header the body came with, as the client sent it; for &#x60;from_record&#x60;, the signature of the record that lent the comparison, or null when none did. Null without one. | 
**LeftOut** | **NullableString** | &#x60;too_large&#x60; when the client left the comparison&#39;s text out; &#x60;from_record&#x60; when the comparison is the one already recorded on this run with this &#x60;sha256&#x60;, its text not sent again (its body is that record&#39;s, or null when there was none); null otherwise. | 

## Methods

### NewDecisionComparison

`func NewDecisionComparison(body map[string]interface{}, sha256 string, request map[string][]string, signature NullableString, leftOut NullableString, ) *DecisionComparison`

NewDecisionComparison instantiates a new DecisionComparison object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionComparisonWithDefaults

`func NewDecisionComparisonWithDefaults() *DecisionComparison`

NewDecisionComparisonWithDefaults instantiates a new DecisionComparison object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetBody

`func (o *DecisionComparison) GetBody() map[string]interface{}`

GetBody returns the Body field if non-nil, zero value otherwise.

### GetBodyOk

`func (o *DecisionComparison) GetBodyOk() (*map[string]interface{}, bool)`

GetBodyOk returns a tuple with the Body field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBody

`func (o *DecisionComparison) SetBody(v map[string]interface{})`

SetBody sets Body field to given value.


### SetBodyNil

`func (o *DecisionComparison) SetBodyNil(b bool)`

 SetBodyNil sets the value for Body to be an explicit nil

### UnsetBody
`func (o *DecisionComparison) UnsetBody()`

UnsetBody ensures that no value is present for Body, not even an explicit nil
### GetSha256

`func (o *DecisionComparison) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionComparison) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionComparison) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### GetRequest

`func (o *DecisionComparison) GetRequest() map[string][]string`

GetRequest returns the Request field if non-nil, zero value otherwise.

### GetRequestOk

`func (o *DecisionComparison) GetRequestOk() (*map[string][]string, bool)`

GetRequestOk returns a tuple with the Request field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRequest

`func (o *DecisionComparison) SetRequest(v map[string][]string)`

SetRequest sets Request field to given value.


### GetSignature

`func (o *DecisionComparison) GetSignature() string`

GetSignature returns the Signature field if non-nil, zero value otherwise.

### GetSignatureOk

`func (o *DecisionComparison) GetSignatureOk() (*string, bool)`

GetSignatureOk returns a tuple with the Signature field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSignature

`func (o *DecisionComparison) SetSignature(v string)`

SetSignature sets Signature field to given value.


### SetSignatureNil

`func (o *DecisionComparison) SetSignatureNil(b bool)`

 SetSignatureNil sets the value for Signature to be an explicit nil

### UnsetSignature
`func (o *DecisionComparison) UnsetSignature()`

UnsetSignature ensures that no value is present for Signature, not even an explicit nil
### GetLeftOut

`func (o *DecisionComparison) GetLeftOut() string`

GetLeftOut returns the LeftOut field if non-nil, zero value otherwise.

### GetLeftOutOk

`func (o *DecisionComparison) GetLeftOutOk() (*string, bool)`

GetLeftOutOk returns a tuple with the LeftOut field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLeftOut

`func (o *DecisionComparison) SetLeftOut(v string)`

SetLeftOut sets LeftOut field to given value.


### SetLeftOutNil

`func (o *DecisionComparison) SetLeftOutNil(b bool)`

 SetLeftOutNil sets the value for LeftOut to be an explicit nil

### UnsetLeftOut
`func (o *DecisionComparison) UnsetLeftOut()`

UnsetLeftOut ensures that no value is present for LeftOut, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


