# SpanView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**SpanId** | **string** |  | 
**ParentSpanId** | **NullableString** |  | 
**Name** | **string** |  | 
**Kind** | **string** |  | 
**StartUs** | **int64** |  | 
**EndUs** | **int64** |  | 
**DurationUs** | **int64** |  | 
**Status** | **string** |  | 
**StatusMessage** | **NullableString** |  | 
**Provider** | **NullableString** |  | 
**Model** | **NullableString** |  | 
**InputTokens** | **NullableInt64** |  | 
**CachedInputTokens** | **NullableInt64** |  | 
**OutputTokens** | **NullableInt64** |  | 
**CostMicros** | **NullableInt64** | Null exactly when the call is unpriced. | 
**Priced** | **bool** |  | 
**PriceSource** | Pointer to **NullableString** | (1.11.0) How the span&#39;s cost was priced: the cost its sender reported (&#x60;formyl.cost_usd&#x60;, or its instrumentation&#39;s own cost attribute), the workspace&#39;s own price, the built-in table, or &#x60;none&#x60;, exactly when the span is unpriced (only model calls are priced, so every other span is &#x60;none&#x60;). Null for a span stored before formyl recorded it. | [optional] 
**PriceVersion** | Pointer to **NullableInt64** | (1.13.0) The version of the price that priced it: a workspace price&#39;s version (listPrices, setPrice), or a built-in price&#39;s. Null for a reported cost, an unpriced span, or a span stored before formyl recorded it. | [optional] 
**ToolName** | **NullableString** |  | 
**ConversationId** | **NullableString** |  | 
**FormylRun** | **NullableString** |  | 
**FormylOutput** | **NullableString** |  | 
**FormylCaseKey** | **NullableString** |  | 
**PromptVersionId** | **NullableString** | 1.24.0. The prompt version the span names: its attribute &#x60;formyl.prompt_version&#x60;, else its resource&#39;s, when that is a UUID (lower case); else null. Never checked against api: the version may since have been deleted. | 
**Attributes** | **map[string]interface{}** |  | 
**Events** | **[]interface{}** |  | 
**Resource** | **map[string]interface{}** |  | 
**Cut** | **bool** | A value over 256 KiB was cut; attribute formyl.cut says which. | 
**CutOriginalBytes** | **NullableInt64** |  | 
**Dialect** | **string** |  | 
**Orphan** | **bool** | Its parent is not among the trace&#39;s spans; it is shown at the root. | 
**Compute** | Pointer to [**SpanCompute**](SpanCompute.md) |  | [optional] 
**Children** | [**[]SpanView**](SpanView.md) |  | 

## Methods

### NewSpanView

`func NewSpanView(spanId string, parentSpanId NullableString, name string, kind string, startUs int64, endUs int64, durationUs int64, status string, statusMessage NullableString, provider NullableString, model NullableString, inputTokens NullableInt64, cachedInputTokens NullableInt64, outputTokens NullableInt64, costMicros NullableInt64, priced bool, toolName NullableString, conversationId NullableString, formylRun NullableString, formylOutput NullableString, formylCaseKey NullableString, promptVersionId NullableString, attributes map[string]interface{}, events []interface{}, resource map[string]interface{}, cut bool, cutOriginalBytes NullableInt64, dialect string, orphan bool, children []SpanView, ) *SpanView`

NewSpanView instantiates a new SpanView object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSpanViewWithDefaults

`func NewSpanViewWithDefaults() *SpanView`

NewSpanViewWithDefaults instantiates a new SpanView object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSpanId

`func (o *SpanView) GetSpanId() string`

GetSpanId returns the SpanId field if non-nil, zero value otherwise.

### GetSpanIdOk

`func (o *SpanView) GetSpanIdOk() (*string, bool)`

GetSpanIdOk returns a tuple with the SpanId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpanId

`func (o *SpanView) SetSpanId(v string)`

SetSpanId sets SpanId field to given value.


### GetParentSpanId

`func (o *SpanView) GetParentSpanId() string`

GetParentSpanId returns the ParentSpanId field if non-nil, zero value otherwise.

### GetParentSpanIdOk

`func (o *SpanView) GetParentSpanIdOk() (*string, bool)`

GetParentSpanIdOk returns a tuple with the ParentSpanId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetParentSpanId

`func (o *SpanView) SetParentSpanId(v string)`

SetParentSpanId sets ParentSpanId field to given value.


### SetParentSpanIdNil

`func (o *SpanView) SetParentSpanIdNil(b bool)`

 SetParentSpanIdNil sets the value for ParentSpanId to be an explicit nil

### UnsetParentSpanId
`func (o *SpanView) UnsetParentSpanId()`

UnsetParentSpanId ensures that no value is present for ParentSpanId, not even an explicit nil
### GetName

`func (o *SpanView) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *SpanView) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *SpanView) SetName(v string)`

SetName sets Name field to given value.


### GetKind

`func (o *SpanView) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *SpanView) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *SpanView) SetKind(v string)`

SetKind sets Kind field to given value.


### GetStartUs

`func (o *SpanView) GetStartUs() int64`

GetStartUs returns the StartUs field if non-nil, zero value otherwise.

### GetStartUsOk

`func (o *SpanView) GetStartUsOk() (*int64, bool)`

GetStartUsOk returns a tuple with the StartUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStartUs

`func (o *SpanView) SetStartUs(v int64)`

SetStartUs sets StartUs field to given value.


### GetEndUs

`func (o *SpanView) GetEndUs() int64`

GetEndUs returns the EndUs field if non-nil, zero value otherwise.

### GetEndUsOk

`func (o *SpanView) GetEndUsOk() (*int64, bool)`

GetEndUsOk returns a tuple with the EndUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEndUs

`func (o *SpanView) SetEndUs(v int64)`

SetEndUs sets EndUs field to given value.


### GetDurationUs

`func (o *SpanView) GetDurationUs() int64`

GetDurationUs returns the DurationUs field if non-nil, zero value otherwise.

### GetDurationUsOk

`func (o *SpanView) GetDurationUsOk() (*int64, bool)`

GetDurationUsOk returns a tuple with the DurationUs field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDurationUs

`func (o *SpanView) SetDurationUs(v int64)`

SetDurationUs sets DurationUs field to given value.


### GetStatus

`func (o *SpanView) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *SpanView) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *SpanView) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetStatusMessage

`func (o *SpanView) GetStatusMessage() string`

GetStatusMessage returns the StatusMessage field if non-nil, zero value otherwise.

### GetStatusMessageOk

`func (o *SpanView) GetStatusMessageOk() (*string, bool)`

GetStatusMessageOk returns a tuple with the StatusMessage field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatusMessage

`func (o *SpanView) SetStatusMessage(v string)`

SetStatusMessage sets StatusMessage field to given value.


### SetStatusMessageNil

`func (o *SpanView) SetStatusMessageNil(b bool)`

 SetStatusMessageNil sets the value for StatusMessage to be an explicit nil

### UnsetStatusMessage
`func (o *SpanView) UnsetStatusMessage()`

UnsetStatusMessage ensures that no value is present for StatusMessage, not even an explicit nil
### GetProvider

`func (o *SpanView) GetProvider() string`

GetProvider returns the Provider field if non-nil, zero value otherwise.

### GetProviderOk

`func (o *SpanView) GetProviderOk() (*string, bool)`

GetProviderOk returns a tuple with the Provider field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProvider

`func (o *SpanView) SetProvider(v string)`

SetProvider sets Provider field to given value.


### SetProviderNil

`func (o *SpanView) SetProviderNil(b bool)`

 SetProviderNil sets the value for Provider to be an explicit nil

### UnsetProvider
`func (o *SpanView) UnsetProvider()`

UnsetProvider ensures that no value is present for Provider, not even an explicit nil
### GetModel

`func (o *SpanView) GetModel() string`

GetModel returns the Model field if non-nil, zero value otherwise.

### GetModelOk

`func (o *SpanView) GetModelOk() (*string, bool)`

GetModelOk returns a tuple with the Model field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetModel

`func (o *SpanView) SetModel(v string)`

SetModel sets Model field to given value.


### SetModelNil

`func (o *SpanView) SetModelNil(b bool)`

 SetModelNil sets the value for Model to be an explicit nil

### UnsetModel
`func (o *SpanView) UnsetModel()`

UnsetModel ensures that no value is present for Model, not even an explicit nil
### GetInputTokens

`func (o *SpanView) GetInputTokens() int64`

GetInputTokens returns the InputTokens field if non-nil, zero value otherwise.

### GetInputTokensOk

`func (o *SpanView) GetInputTokensOk() (*int64, bool)`

GetInputTokensOk returns a tuple with the InputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetInputTokens

`func (o *SpanView) SetInputTokens(v int64)`

SetInputTokens sets InputTokens field to given value.


### SetInputTokensNil

`func (o *SpanView) SetInputTokensNil(b bool)`

 SetInputTokensNil sets the value for InputTokens to be an explicit nil

### UnsetInputTokens
`func (o *SpanView) UnsetInputTokens()`

UnsetInputTokens ensures that no value is present for InputTokens, not even an explicit nil
### GetCachedInputTokens

`func (o *SpanView) GetCachedInputTokens() int64`

GetCachedInputTokens returns the CachedInputTokens field if non-nil, zero value otherwise.

### GetCachedInputTokensOk

`func (o *SpanView) GetCachedInputTokensOk() (*int64, bool)`

GetCachedInputTokensOk returns a tuple with the CachedInputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCachedInputTokens

`func (o *SpanView) SetCachedInputTokens(v int64)`

SetCachedInputTokens sets CachedInputTokens field to given value.


### SetCachedInputTokensNil

`func (o *SpanView) SetCachedInputTokensNil(b bool)`

 SetCachedInputTokensNil sets the value for CachedInputTokens to be an explicit nil

### UnsetCachedInputTokens
`func (o *SpanView) UnsetCachedInputTokens()`

UnsetCachedInputTokens ensures that no value is present for CachedInputTokens, not even an explicit nil
### GetOutputTokens

`func (o *SpanView) GetOutputTokens() int64`

GetOutputTokens returns the OutputTokens field if non-nil, zero value otherwise.

### GetOutputTokensOk

`func (o *SpanView) GetOutputTokensOk() (*int64, bool)`

GetOutputTokensOk returns a tuple with the OutputTokens field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOutputTokens

`func (o *SpanView) SetOutputTokens(v int64)`

SetOutputTokens sets OutputTokens field to given value.


### SetOutputTokensNil

`func (o *SpanView) SetOutputTokensNil(b bool)`

 SetOutputTokensNil sets the value for OutputTokens to be an explicit nil

### UnsetOutputTokens
`func (o *SpanView) UnsetOutputTokens()`

UnsetOutputTokens ensures that no value is present for OutputTokens, not even an explicit nil
### GetCostMicros

`func (o *SpanView) GetCostMicros() int64`

GetCostMicros returns the CostMicros field if non-nil, zero value otherwise.

### GetCostMicrosOk

`func (o *SpanView) GetCostMicrosOk() (*int64, bool)`

GetCostMicrosOk returns a tuple with the CostMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCostMicros

`func (o *SpanView) SetCostMicros(v int64)`

SetCostMicros sets CostMicros field to given value.


### SetCostMicrosNil

`func (o *SpanView) SetCostMicrosNil(b bool)`

 SetCostMicrosNil sets the value for CostMicros to be an explicit nil

### UnsetCostMicros
`func (o *SpanView) UnsetCostMicros()`

UnsetCostMicros ensures that no value is present for CostMicros, not even an explicit nil
### GetPriced

`func (o *SpanView) GetPriced() bool`

GetPriced returns the Priced field if non-nil, zero value otherwise.

### GetPricedOk

`func (o *SpanView) GetPricedOk() (*bool, bool)`

GetPricedOk returns a tuple with the Priced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPriced

`func (o *SpanView) SetPriced(v bool)`

SetPriced sets Priced field to given value.


### GetPriceSource

`func (o *SpanView) GetPriceSource() string`

GetPriceSource returns the PriceSource field if non-nil, zero value otherwise.

### GetPriceSourceOk

`func (o *SpanView) GetPriceSourceOk() (*string, bool)`

GetPriceSourceOk returns a tuple with the PriceSource field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPriceSource

`func (o *SpanView) SetPriceSource(v string)`

SetPriceSource sets PriceSource field to given value.

### HasPriceSource

`func (o *SpanView) HasPriceSource() bool`

HasPriceSource returns a boolean if a field has been set.

### SetPriceSourceNil

`func (o *SpanView) SetPriceSourceNil(b bool)`

 SetPriceSourceNil sets the value for PriceSource to be an explicit nil

### UnsetPriceSource
`func (o *SpanView) UnsetPriceSource()`

UnsetPriceSource ensures that no value is present for PriceSource, not even an explicit nil
### GetPriceVersion

`func (o *SpanView) GetPriceVersion() int64`

GetPriceVersion returns the PriceVersion field if non-nil, zero value otherwise.

### GetPriceVersionOk

`func (o *SpanView) GetPriceVersionOk() (*int64, bool)`

GetPriceVersionOk returns a tuple with the PriceVersion field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPriceVersion

`func (o *SpanView) SetPriceVersion(v int64)`

SetPriceVersion sets PriceVersion field to given value.

### HasPriceVersion

`func (o *SpanView) HasPriceVersion() bool`

HasPriceVersion returns a boolean if a field has been set.

### SetPriceVersionNil

`func (o *SpanView) SetPriceVersionNil(b bool)`

 SetPriceVersionNil sets the value for PriceVersion to be an explicit nil

### UnsetPriceVersion
`func (o *SpanView) UnsetPriceVersion()`

UnsetPriceVersion ensures that no value is present for PriceVersion, not even an explicit nil
### GetToolName

`func (o *SpanView) GetToolName() string`

GetToolName returns the ToolName field if non-nil, zero value otherwise.

### GetToolNameOk

`func (o *SpanView) GetToolNameOk() (*string, bool)`

GetToolNameOk returns a tuple with the ToolName field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetToolName

`func (o *SpanView) SetToolName(v string)`

SetToolName sets ToolName field to given value.


### SetToolNameNil

`func (o *SpanView) SetToolNameNil(b bool)`

 SetToolNameNil sets the value for ToolName to be an explicit nil

### UnsetToolName
`func (o *SpanView) UnsetToolName()`

UnsetToolName ensures that no value is present for ToolName, not even an explicit nil
### GetConversationId

`func (o *SpanView) GetConversationId() string`

GetConversationId returns the ConversationId field if non-nil, zero value otherwise.

### GetConversationIdOk

`func (o *SpanView) GetConversationIdOk() (*string, bool)`

GetConversationIdOk returns a tuple with the ConversationId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetConversationId

`func (o *SpanView) SetConversationId(v string)`

SetConversationId sets ConversationId field to given value.


### SetConversationIdNil

`func (o *SpanView) SetConversationIdNil(b bool)`

 SetConversationIdNil sets the value for ConversationId to be an explicit nil

### UnsetConversationId
`func (o *SpanView) UnsetConversationId()`

UnsetConversationId ensures that no value is present for ConversationId, not even an explicit nil
### GetFormylRun

`func (o *SpanView) GetFormylRun() string`

GetFormylRun returns the FormylRun field if non-nil, zero value otherwise.

### GetFormylRunOk

`func (o *SpanView) GetFormylRunOk() (*string, bool)`

GetFormylRunOk returns a tuple with the FormylRun field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormylRun

`func (o *SpanView) SetFormylRun(v string)`

SetFormylRun sets FormylRun field to given value.


### SetFormylRunNil

`func (o *SpanView) SetFormylRunNil(b bool)`

 SetFormylRunNil sets the value for FormylRun to be an explicit nil

### UnsetFormylRun
`func (o *SpanView) UnsetFormylRun()`

UnsetFormylRun ensures that no value is present for FormylRun, not even an explicit nil
### GetFormylOutput

`func (o *SpanView) GetFormylOutput() string`

GetFormylOutput returns the FormylOutput field if non-nil, zero value otherwise.

### GetFormylOutputOk

`func (o *SpanView) GetFormylOutputOk() (*string, bool)`

GetFormylOutputOk returns a tuple with the FormylOutput field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormylOutput

`func (o *SpanView) SetFormylOutput(v string)`

SetFormylOutput sets FormylOutput field to given value.


### SetFormylOutputNil

`func (o *SpanView) SetFormylOutputNil(b bool)`

 SetFormylOutputNil sets the value for FormylOutput to be an explicit nil

### UnsetFormylOutput
`func (o *SpanView) UnsetFormylOutput()`

UnsetFormylOutput ensures that no value is present for FormylOutput, not even an explicit nil
### GetFormylCaseKey

`func (o *SpanView) GetFormylCaseKey() string`

GetFormylCaseKey returns the FormylCaseKey field if non-nil, zero value otherwise.

### GetFormylCaseKeyOk

`func (o *SpanView) GetFormylCaseKeyOk() (*string, bool)`

GetFormylCaseKeyOk returns a tuple with the FormylCaseKey field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormylCaseKey

`func (o *SpanView) SetFormylCaseKey(v string)`

SetFormylCaseKey sets FormylCaseKey field to given value.


### SetFormylCaseKeyNil

`func (o *SpanView) SetFormylCaseKeyNil(b bool)`

 SetFormylCaseKeyNil sets the value for FormylCaseKey to be an explicit nil

### UnsetFormylCaseKey
`func (o *SpanView) UnsetFormylCaseKey()`

UnsetFormylCaseKey ensures that no value is present for FormylCaseKey, not even an explicit nil
### GetPromptVersionId

`func (o *SpanView) GetPromptVersionId() string`

GetPromptVersionId returns the PromptVersionId field if non-nil, zero value otherwise.

### GetPromptVersionIdOk

`func (o *SpanView) GetPromptVersionIdOk() (*string, bool)`

GetPromptVersionIdOk returns a tuple with the PromptVersionId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPromptVersionId

`func (o *SpanView) SetPromptVersionId(v string)`

SetPromptVersionId sets PromptVersionId field to given value.


### SetPromptVersionIdNil

`func (o *SpanView) SetPromptVersionIdNil(b bool)`

 SetPromptVersionIdNil sets the value for PromptVersionId to be an explicit nil

### UnsetPromptVersionId
`func (o *SpanView) UnsetPromptVersionId()`

UnsetPromptVersionId ensures that no value is present for PromptVersionId, not even an explicit nil
### GetAttributes

`func (o *SpanView) GetAttributes() map[string]interface{}`

GetAttributes returns the Attributes field if non-nil, zero value otherwise.

### GetAttributesOk

`func (o *SpanView) GetAttributesOk() (*map[string]interface{}, bool)`

GetAttributesOk returns a tuple with the Attributes field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAttributes

`func (o *SpanView) SetAttributes(v map[string]interface{})`

SetAttributes sets Attributes field to given value.


### GetEvents

`func (o *SpanView) GetEvents() []interface{}`

GetEvents returns the Events field if non-nil, zero value otherwise.

### GetEventsOk

`func (o *SpanView) GetEventsOk() (*[]interface{}, bool)`

GetEventsOk returns a tuple with the Events field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEvents

`func (o *SpanView) SetEvents(v []interface{})`

SetEvents sets Events field to given value.


### GetResource

`func (o *SpanView) GetResource() map[string]interface{}`

GetResource returns the Resource field if non-nil, zero value otherwise.

### GetResourceOk

`func (o *SpanView) GetResourceOk() (*map[string]interface{}, bool)`

GetResourceOk returns a tuple with the Resource field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetResource

`func (o *SpanView) SetResource(v map[string]interface{})`

SetResource sets Resource field to given value.


### GetCut

`func (o *SpanView) GetCut() bool`

GetCut returns the Cut field if non-nil, zero value otherwise.

### GetCutOk

`func (o *SpanView) GetCutOk() (*bool, bool)`

GetCutOk returns a tuple with the Cut field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCut

`func (o *SpanView) SetCut(v bool)`

SetCut sets Cut field to given value.


### GetCutOriginalBytes

`func (o *SpanView) GetCutOriginalBytes() int64`

GetCutOriginalBytes returns the CutOriginalBytes field if non-nil, zero value otherwise.

### GetCutOriginalBytesOk

`func (o *SpanView) GetCutOriginalBytesOk() (*int64, bool)`

GetCutOriginalBytesOk returns a tuple with the CutOriginalBytes field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCutOriginalBytes

`func (o *SpanView) SetCutOriginalBytes(v int64)`

SetCutOriginalBytes sets CutOriginalBytes field to given value.


### SetCutOriginalBytesNil

`func (o *SpanView) SetCutOriginalBytesNil(b bool)`

 SetCutOriginalBytesNil sets the value for CutOriginalBytes to be an explicit nil

### UnsetCutOriginalBytes
`func (o *SpanView) UnsetCutOriginalBytes()`

UnsetCutOriginalBytes ensures that no value is present for CutOriginalBytes, not even an explicit nil
### GetDialect

`func (o *SpanView) GetDialect() string`

GetDialect returns the Dialect field if non-nil, zero value otherwise.

### GetDialectOk

`func (o *SpanView) GetDialectOk() (*string, bool)`

GetDialectOk returns a tuple with the Dialect field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDialect

`func (o *SpanView) SetDialect(v string)`

SetDialect sets Dialect field to given value.


### GetOrphan

`func (o *SpanView) GetOrphan() bool`

GetOrphan returns the Orphan field if non-nil, zero value otherwise.

### GetOrphanOk

`func (o *SpanView) GetOrphanOk() (*bool, bool)`

GetOrphanOk returns a tuple with the Orphan field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetOrphan

`func (o *SpanView) SetOrphan(v bool)`

SetOrphan sets Orphan field to given value.


### GetCompute

`func (o *SpanView) GetCompute() SpanCompute`

GetCompute returns the Compute field if non-nil, zero value otherwise.

### GetComputeOk

`func (o *SpanView) GetComputeOk() (*SpanCompute, bool)`

GetComputeOk returns a tuple with the Compute field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCompute

`func (o *SpanView) SetCompute(v SpanCompute)`

SetCompute sets Compute field to given value.

### HasCompute

`func (o *SpanView) HasCompute() bool`

HasCompute returns a boolean if a field has been set.

### GetChildren

`func (o *SpanView) GetChildren() []SpanView`

GetChildren returns the Children field if non-nil, zero value otherwise.

### GetChildrenOk

`func (o *SpanView) GetChildrenOk() (*[]SpanView, bool)`

GetChildrenOk returns a tuple with the Children field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetChildren

`func (o *SpanView) SetChildren(v []SpanView)`

SetChildren sets Children field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


