# CreatePlaygroundEvaluationRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Project** | Pointer to **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**PromptVersion** | **string** | The prompt version&#39;s ID, one of the project&#39;s prompts&#39; versions. | 
**ProviderKeyId** | **string** | The workspace&#39;s provider key the outputs are generated with. | 
**Dataset** | **string** | The dataset&#39;s name or id. | 
**Version** | **int64** | The version&#39;s number. | 
**Trials** | Pointer to **int64** | How many times each case is generated. At most 5 (422 &#x60;too_many_trials&#x60;). | [optional] [default to 1]
**Scorers** | Pointer to **[]string** | The project&#39;s scorers the run is scored by, as &#x60;createRun&#x60; takes them. | [optional] 
**Name** | Pointer to **string** |  | [optional] 
**UserMessage** | Pointer to **string** | The test setup&#39;s user turn: a template filled from each case&#39;s input and sent after the prompt version, as streamPlayground&#39;s &#x60;userMessage&#x60;. Recorded in the run&#39;s &#x60;metadata&#x60;. Empty is none; over 64 KiB (65,536 UTF-8 bytes, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;) is 413 &#x60;user_message_too_large&#x60;, with &#x60;limit&#x60;. | [optional] 
**ParseAnswer** | Pointer to **string** | 1.28.0, \&quot;Answer is JSON\&quot;: each &#x60;ok&#x60; output&#39;s answer is stored as its JSON value (the text trimmed and one surrounding code fence stripped), or as that text when it isn&#39;t JSON. Absent is text. Recorded in the run&#39;s &#x60;metadata&#x60;. | [optional] 

## Methods

### NewCreatePlaygroundEvaluationRequest

`func NewCreatePlaygroundEvaluationRequest(promptVersion string, providerKeyId string, dataset string, version int64, ) *CreatePlaygroundEvaluationRequest`

NewCreatePlaygroundEvaluationRequest instantiates a new CreatePlaygroundEvaluationRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreatePlaygroundEvaluationRequestWithDefaults

`func NewCreatePlaygroundEvaluationRequestWithDefaults() *CreatePlaygroundEvaluationRequest`

NewCreatePlaygroundEvaluationRequestWithDefaults instantiates a new CreatePlaygroundEvaluationRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProject

`func (o *CreatePlaygroundEvaluationRequest) GetProject() string`

GetProject returns the Project field if non-nil, zero value otherwise.

### GetProjectOk

`func (o *CreatePlaygroundEvaluationRequest) GetProjectOk() (*string, bool)`

GetProjectOk returns a tuple with the Project field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProject

`func (o *CreatePlaygroundEvaluationRequest) SetProject(v string)`

SetProject sets Project field to given value.

### HasProject

`func (o *CreatePlaygroundEvaluationRequest) HasProject() bool`

HasProject returns a boolean if a field has been set.

### GetPromptVersion

`func (o *CreatePlaygroundEvaluationRequest) GetPromptVersion() string`

GetPromptVersion returns the PromptVersion field if non-nil, zero value otherwise.

### GetPromptVersionOk

`func (o *CreatePlaygroundEvaluationRequest) GetPromptVersionOk() (*string, bool)`

GetPromptVersionOk returns a tuple with the PromptVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersion

`func (o *CreatePlaygroundEvaluationRequest) SetPromptVersion(v string)`

SetPromptVersion sets PromptVersion field to given value.


### GetProviderKeyId

`func (o *CreatePlaygroundEvaluationRequest) GetProviderKeyId() string`

GetProviderKeyId returns the ProviderKeyId field if non-nil, zero value otherwise.

### GetProviderKeyIdOk

`func (o *CreatePlaygroundEvaluationRequest) GetProviderKeyIdOk() (*string, bool)`

GetProviderKeyIdOk returns a tuple with the ProviderKeyId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProviderKeyId

`func (o *CreatePlaygroundEvaluationRequest) SetProviderKeyId(v string)`

SetProviderKeyId sets ProviderKeyId field to given value.


### GetDataset

`func (o *CreatePlaygroundEvaluationRequest) GetDataset() string`

GetDataset returns the Dataset field if non-nil, zero value otherwise.

### GetDatasetOk

`func (o *CreatePlaygroundEvaluationRequest) GetDatasetOk() (*string, bool)`

GetDatasetOk returns a tuple with the Dataset field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDataset

`func (o *CreatePlaygroundEvaluationRequest) SetDataset(v string)`

SetDataset sets Dataset field to given value.


### GetVersion

`func (o *CreatePlaygroundEvaluationRequest) GetVersion() int64`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *CreatePlaygroundEvaluationRequest) GetVersionOk() (*int64, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *CreatePlaygroundEvaluationRequest) SetVersion(v int64)`

SetVersion sets Version field to given value.


### GetTrials

`func (o *CreatePlaygroundEvaluationRequest) GetTrials() int64`

GetTrials returns the Trials field if non-nil, zero value otherwise.

### GetTrialsOk

`func (o *CreatePlaygroundEvaluationRequest) GetTrialsOk() (*int64, bool)`

GetTrialsOk returns a tuple with the Trials field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTrials

`func (o *CreatePlaygroundEvaluationRequest) SetTrials(v int64)`

SetTrials sets Trials field to given value.

### HasTrials

`func (o *CreatePlaygroundEvaluationRequest) HasTrials() bool`

HasTrials returns a boolean if a field has been set.

### GetScorers

`func (o *CreatePlaygroundEvaluationRequest) GetScorers() []string`

GetScorers returns the Scorers field if non-nil, zero value otherwise.

### GetScorersOk

`func (o *CreatePlaygroundEvaluationRequest) GetScorersOk() (*[]string, bool)`

GetScorersOk returns a tuple with the Scorers field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorers

`func (o *CreatePlaygroundEvaluationRequest) SetScorers(v []string)`

SetScorers sets Scorers field to given value.

### HasScorers

`func (o *CreatePlaygroundEvaluationRequest) HasScorers() bool`

HasScorers returns a boolean if a field has been set.

### GetName

`func (o *CreatePlaygroundEvaluationRequest) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *CreatePlaygroundEvaluationRequest) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *CreatePlaygroundEvaluationRequest) SetName(v string)`

SetName sets Name field to given value.

### HasName

`func (o *CreatePlaygroundEvaluationRequest) HasName() bool`

HasName returns a boolean if a field has been set.

### GetUserMessage

`func (o *CreatePlaygroundEvaluationRequest) GetUserMessage() string`

GetUserMessage returns the UserMessage field if non-nil, zero value otherwise.

### GetUserMessageOk

`func (o *CreatePlaygroundEvaluationRequest) GetUserMessageOk() (*string, bool)`

GetUserMessageOk returns a tuple with the UserMessage field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUserMessage

`func (o *CreatePlaygroundEvaluationRequest) SetUserMessage(v string)`

SetUserMessage sets UserMessage field to given value.

### HasUserMessage

`func (o *CreatePlaygroundEvaluationRequest) HasUserMessage() bool`

HasUserMessage returns a boolean if a field has been set.

### GetParseAnswer

`func (o *CreatePlaygroundEvaluationRequest) GetParseAnswer() string`

GetParseAnswer returns the ParseAnswer field if non-nil, zero value otherwise.

### GetParseAnswerOk

`func (o *CreatePlaygroundEvaluationRequest) GetParseAnswerOk() (*string, bool)`

GetParseAnswerOk returns a tuple with the ParseAnswer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParseAnswer

`func (o *CreatePlaygroundEvaluationRequest) SetParseAnswer(v string)`

SetParseAnswer sets ParseAnswer field to given value.

### HasParseAnswer

`func (o *CreatePlaygroundEvaluationRequest) HasParseAnswer() bool`

HasParseAnswer returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


