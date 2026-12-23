# DecisionComparisonSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Sha256** | **string** |  | 
**Request** | **map[string][]string** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). | 
**Signature** | **NullableString** |  | 
**LeftOut** | **NullableString** |  | 

## Methods

### NewDecisionComparisonSummary

`func NewDecisionComparisonSummary(sha256 string, request map[string][]string, signature NullableString, leftOut NullableString, ) *DecisionComparisonSummary`

NewDecisionComparisonSummary instantiates a new DecisionComparisonSummary object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionComparisonSummaryWithDefaults

`func NewDecisionComparisonSummaryWithDefaults() *DecisionComparisonSummary`

NewDecisionComparisonSummaryWithDefaults instantiates a new DecisionComparisonSummary object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSha256

`func (o *DecisionComparisonSummary) GetSha256() string`

GetSha256 returns the Sha256 field if non-nil, zero value otherwise.

### GetSha256Ok

`func (o *DecisionComparisonSummary) GetSha256Ok() (*string, bool)`

GetSha256Ok returns a tuple with the Sha256 field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSha256

`func (o *DecisionComparisonSummary) SetSha256(v string)`

SetSha256 sets Sha256 field to given value.


### GetRequest

`func (o *DecisionComparisonSummary) GetRequest() map[string][]string`

GetRequest returns the Request field if non-nil, zero value otherwise.

### GetRequestOk

`func (o *DecisionComparisonSummary) GetRequestOk() (*map[string][]string, bool)`

GetRequestOk returns a tuple with the Request field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRequest

`func (o *DecisionComparisonSummary) SetRequest(v map[string][]string)`

SetRequest sets Request field to given value.


### GetSignature

`func (o *DecisionComparisonSummary) GetSignature() string`

GetSignature returns the Signature field if non-nil, zero value otherwise.

### GetSignatureOk

`func (o *DecisionComparisonSummary) GetSignatureOk() (*string, bool)`

GetSignatureOk returns a tuple with the Signature field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSignature

`func (o *DecisionComparisonSummary) SetSignature(v string)`

SetSignature sets Signature field to given value.


### SetSignatureNil

`func (o *DecisionComparisonSummary) SetSignatureNil(b bool)`

 SetSignatureNil sets the value for Signature to be an explicit nil

### UnsetSignature
`func (o *DecisionComparisonSummary) UnsetSignature()`

UnsetSignature ensures that no value is present for Signature, not even an explicit nil
### GetLeftOut

`func (o *DecisionComparisonSummary) GetLeftOut() string`

GetLeftOut returns the LeftOut field if non-nil, zero value otherwise.

### GetLeftOutOk

`func (o *DecisionComparisonSummary) GetLeftOutOk() (*string, bool)`

GetLeftOutOk returns a tuple with the LeftOut field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLeftOut

`func (o *DecisionComparisonSummary) SetLeftOut(v string)`

SetLeftOut sets LeftOut field to given value.


### SetLeftOutNil

`func (o *DecisionComparisonSummary) SetLeftOutNil(b bool)`

 SetLeftOutNil sets the value for LeftOut to be an explicit nil

### UnsetLeftOut
`func (o *DecisionComparisonSummary) UnsetLeftOut()`

UnsetLeftOut ensures that no value is present for LeftOut, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


