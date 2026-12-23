# DecisionClient

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** | The CLI, the GitHub Action, the TypeScript SDK or the Python SDK. | 
**Version** | **string** | The client&#39;s own version. | 
**RulesHash** | **NullableString** | The SHA-256 of the decision rules the client was built with, lowercase hex: two clients with the same hash decide alike. Null from the Python SDK, whose version says it, and from a client run unbundled. | 

## Methods

### NewDecisionClient

`func NewDecisionClient(name string, version string, rulesHash NullableString, ) *DecisionClient`

NewDecisionClient instantiates a new DecisionClient object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionClientWithDefaults

`func NewDecisionClientWithDefaults() *DecisionClient`

NewDecisionClientWithDefaults instantiates a new DecisionClient object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *DecisionClient) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *DecisionClient) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *DecisionClient) SetName(v string)`

SetName sets Name field to given value.


### GetVersion

`func (o *DecisionClient) GetVersion() string`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *DecisionClient) GetVersionOk() (*string, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *DecisionClient) SetVersion(v string)`

SetVersion sets Version field to given value.


### GetRulesHash

`func (o *DecisionClient) GetRulesHash() string`

GetRulesHash returns the RulesHash field if non-nil, zero value otherwise.

### GetRulesHashOk

`func (o *DecisionClient) GetRulesHashOk() (*string, bool)`

GetRulesHashOk returns a tuple with the RulesHash field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRulesHash

`func (o *DecisionClient) SetRulesHash(v string)`

SetRulesHash sets RulesHash field to given value.


### SetRulesHashNil

`func (o *DecisionClient) SetRulesHashNil(b bool)`

 SetRulesHashNil sets the value for RulesHash to be an explicit nil

### UnsetRulesHash
`func (o *DecisionClient) UnsetRulesHash()`

UnsetRulesHash ensures that no value is present for RulesHash, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


