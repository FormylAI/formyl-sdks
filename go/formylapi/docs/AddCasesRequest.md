# AddCasesRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Cases** | [**[]CaseInput**](CaseInput.md) |  | 

## Methods

### NewAddCasesRequest

`func NewAddCasesRequest(cases []CaseInput, ) *AddCasesRequest`

NewAddCasesRequest instantiates a new AddCasesRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAddCasesRequestWithDefaults

`func NewAddCasesRequestWithDefaults() *AddCasesRequest`

NewAddCasesRequestWithDefaults instantiates a new AddCasesRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetCases

`func (o *AddCasesRequest) GetCases() []CaseInput`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *AddCasesRequest) GetCasesOk() (*[]CaseInput, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *AddCasesRequest) SetCases(v []CaseInput)`

SetCases sets Cases field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


