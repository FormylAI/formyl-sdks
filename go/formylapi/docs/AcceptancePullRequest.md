# AcceptancePullRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Repository** | **string** | &#x60;owner/name&#x60;. | 
**Number** | **int64** |  | 
**HeadSha** | **string** | The pull request&#39;s head commit. | 

## Methods

### NewAcceptancePullRequest

`func NewAcceptancePullRequest(repository string, number int64, headSha string, ) *AcceptancePullRequest`

NewAcceptancePullRequest instantiates a new AcceptancePullRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAcceptancePullRequestWithDefaults

`func NewAcceptancePullRequestWithDefaults() *AcceptancePullRequest`

NewAcceptancePullRequestWithDefaults instantiates a new AcceptancePullRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRepository

`func (o *AcceptancePullRequest) GetRepository() string`

GetRepository returns the Repository field if non-nil, zero value otherwise.

### GetRepositoryOk

`func (o *AcceptancePullRequest) GetRepositoryOk() (*string, bool)`

GetRepositoryOk returns a tuple with the Repository field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRepository

`func (o *AcceptancePullRequest) SetRepository(v string)`

SetRepository sets Repository field to given value.


### GetNumber

`func (o *AcceptancePullRequest) GetNumber() int64`

GetNumber returns the Number field if non-nil, zero value otherwise.

### GetNumberOk

`func (o *AcceptancePullRequest) GetNumberOk() (*int64, bool)`

GetNumberOk returns a tuple with the Number field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNumber

`func (o *AcceptancePullRequest) SetNumber(v int64)`

SetNumber sets Number field to given value.


### GetHeadSha

`func (o *AcceptancePullRequest) GetHeadSha() string`

GetHeadSha returns the HeadSha field if non-nil, zero value otherwise.

### GetHeadShaOk

`func (o *AcceptancePullRequest) GetHeadShaOk() (*string, bool)`

GetHeadShaOk returns a tuple with the HeadSha field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHeadSha

`func (o *AcceptancePullRequest) SetHeadSha(v string)`

SetHeadSha sets HeadSha field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


