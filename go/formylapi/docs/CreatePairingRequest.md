# CreatePairingRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Baseline** | **string** | The baseline run. | 
**Candidate** | **string** | The candidate run. | 
**Scorer** | **string** | The pairwise judge. | 

## Methods

### NewCreatePairingRequest

`func NewCreatePairingRequest(baseline string, candidate string, scorer string, ) *CreatePairingRequest`

NewCreatePairingRequest instantiates a new CreatePairingRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreatePairingRequestWithDefaults

`func NewCreatePairingRequestWithDefaults() *CreatePairingRequest`

NewCreatePairingRequestWithDefaults instantiates a new CreatePairingRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetBaseline

`func (o *CreatePairingRequest) GetBaseline() string`

GetBaseline returns the Baseline field if non-nil, zero value otherwise.

### GetBaselineOk

`func (o *CreatePairingRequest) GetBaselineOk() (*string, bool)`

GetBaselineOk returns a tuple with the Baseline field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBaseline

`func (o *CreatePairingRequest) SetBaseline(v string)`

SetBaseline sets Baseline field to given value.


### GetCandidate

`func (o *CreatePairingRequest) GetCandidate() string`

GetCandidate returns the Candidate field if non-nil, zero value otherwise.

### GetCandidateOk

`func (o *CreatePairingRequest) GetCandidateOk() (*string, bool)`

GetCandidateOk returns a tuple with the Candidate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCandidate

`func (o *CreatePairingRequest) SetCandidate(v string)`

SetCandidate sets Candidate field to given value.


### GetScorer

`func (o *CreatePairingRequest) GetScorer() string`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *CreatePairingRequest) GetScorerOk() (*string, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *CreatePairingRequest) SetScorer(v string)`

SetScorer sets Scorer field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


