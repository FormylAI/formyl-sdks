# CreateScorerRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Project** | Pointer to **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**Name** | **string** |  | 
**Kind** | [**ScorerKind**](ScorerKind.md) |  | 
**Config** | Pointer to **map[string]interface{}** | How it scores: a check&#39;s name and parameters, a judge&#39;s model and prompt. &#x60;{}&#x60; when left out. At most 64 KiB as JSON text (413 &#x60;config_too_large&#x60;). A &#x60;check&#x60; scorer&#39;s config is &#x60;{ check, params? }&#x60; and nothing else (422 &#x60;invalid_check&#x60; otherwise), &#x60;check&#x60; one of &#x60;json_valid&#x60; (no params); &#x60;exact_match&#x60; (&#x60;field&#x60;, a JSON Pointer of at most 1,024 characters into the outcome&#39;s JSON value, never into JSON text inside a string; &#x60;caseSensitive&#x60;, a boolean, true by default); &#x60;regex&#x60; (&#x60;pattern&#x60;, 1 to 1,000 characters, run with RE2, so no lookaround or backreferences; &#x60;flags&#x60;, of &#x60;i&#x60;, &#x60;m&#x60;, &#x60;s&#x60; and &#x60;u&#x60;, each once); &#x60;numeric_tolerance&#x60; (&#x60;field&#x60;; &#x60;absolute&#x60; and &#x60;relative&#x60;, finite numbers of 0 or more). No other params. A &#x60;judge&#x60; scorer&#39;s config (1.17.0) is &#x60;{ providerKeyId, model, prompt, trials?, temperature?, scale?, labels? }&#x60; and nothing else (422 &#x60;invalid_judge&#x60; otherwise): &#x60;providerKeyId&#x60; one of the workspace&#39;s provider keys (422 &#x60;no_provider_key&#x60; otherwise; kept lower-cased); &#x60;model&#x60; the provider&#39;s model name, 1 to 200 characters; &#x60;prompt&#x60; at most 32 KiB, using &#x60;{{output}}&#x60; and optionally &#x60;{{input}}&#x60; and &#x60;{{expected}}&#x60;, exactly so, each value JSON-encoded unless it is a string, any other double-braced name refused; &#x60;trials&#x60; 1 to 5 (default 1), the times each output is judged; &#x60;temperature&#x60; 0 to 1 (when left out, none is sent, the provider&#39;s own default; Claude 5 models refuse any temperature); a &#x60;number&#x60; judge&#39;s &#x60;scale&#x60; &#x60;{ min, max }&#x60; (its verdict a number on it) and a &#x60;label&#x60; judge&#39;s &#x60;labels&#x60; (2 to 20 different, of 1 to 200 characters), and neither for a &#x60;boolean&#x60; judge. The judge&#39;s verdict comes from a forced tool call, never from its text. OpenAI&#39;s reasoning models (the o-series, gpt-5) refuse a temperature other than 1: set &#x60;temperature: 1&#x60; for them, or their scores are &#x60;provider_refused&#x60;. Each call&#39;s tokens and cost are stored with its score, priced by the key&#39;s provider (&#x60;anthropic&#x60;, &#x60;openai&#x60;, &#x60;google&#x60; or &#x60;openai_compatible&#x60;) and the model as spans are, the workspace&#39;s own price first, then formyl&#39;s table; an &#x60;openai_compatible&#x60; judge is priced only by a workspace price set under exactly that provider, and otherwise is unpriced, never zero. A pairwise judge&#39;s config (value type &#x60;preference&#x60;, 1.19.0) is &#x60;{ providerKeyId, model, prompt, trials?, temperature? }&#x60; and nothing else (no &#x60;scale&#x60; or &#x60;labels&#x60;; 422 &#x60;invalid_judge&#x60; otherwise), its &#x60;prompt&#x60; using &#x60;{{output_a}}&#x60; and &#x60;{{output_b}}&#x60; and optionally &#x60;{{input}}&#x60; and &#x60;{{expected}}&#x60; (a single judge&#39;s &#x60;{{output}}&#x60; is refused); each pair is judged in both orders, the baseline&#39;s output in A and then the candidate&#39;s, its verdict A, B or a tie from a forced tool call (&#x60;record_preference&#x60;). An &#x60;upload&#x60; or &#x60;human&#x60; scorer of value type &#x60;number&#x60; may have a &#x60;scale&#x60; &#x60;{ min, max }&#x60; (1.61.0), by a number judge&#39;s rule, and then takes only scores on it (422 &#x60;value_out_of_scale&#x60;); a scale on one of another value type, or one not by the rule, is 422 &#x60;invalid_scale&#x60;. Any other config of theirs is kept as sent. | [optional] 
**ValueType** | [**ScoreValueType**](ScoreValueType.md) |  | 

## Methods

### NewCreateScorerRequest

`func NewCreateScorerRequest(name string, kind ScorerKind, valueType ScoreValueType, ) *CreateScorerRequest`

NewCreateScorerRequest instantiates a new CreateScorerRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateScorerRequestWithDefaults

`func NewCreateScorerRequestWithDefaults() *CreateScorerRequest`

NewCreateScorerRequestWithDefaults instantiates a new CreateScorerRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetProject

`func (o *CreateScorerRequest) GetProject() string`

GetProject returns the Project field if non-nil, zero value otherwise.

### GetProjectOk

`func (o *CreateScorerRequest) GetProjectOk() (*string, bool)`

GetProjectOk returns a tuple with the Project field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProject

`func (o *CreateScorerRequest) SetProject(v string)`

SetProject sets Project field to given value.

### HasProject

`func (o *CreateScorerRequest) HasProject() bool`

HasProject returns a boolean if a field has been set.

### GetName

`func (o *CreateScorerRequest) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *CreateScorerRequest) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *CreateScorerRequest) SetName(v string)`

SetName sets Name field to given value.


### GetKind

`func (o *CreateScorerRequest) GetKind() ScorerKind`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *CreateScorerRequest) GetKindOk() (*ScorerKind, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *CreateScorerRequest) SetKind(v ScorerKind)`

SetKind sets Kind field to given value.


### GetConfig

`func (o *CreateScorerRequest) GetConfig() map[string]interface{}`

GetConfig returns the Config field if non-nil, zero value otherwise.

### GetConfigOk

`func (o *CreateScorerRequest) GetConfigOk() (*map[string]interface{}, bool)`

GetConfigOk returns a tuple with the Config field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConfig

`func (o *CreateScorerRequest) SetConfig(v map[string]interface{})`

SetConfig sets Config field to given value.

### HasConfig

`func (o *CreateScorerRequest) HasConfig() bool`

HasConfig returns a boolean if a field has been set.

### GetValueType

`func (o *CreateScorerRequest) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *CreateScorerRequest) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *CreateScorerRequest) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


