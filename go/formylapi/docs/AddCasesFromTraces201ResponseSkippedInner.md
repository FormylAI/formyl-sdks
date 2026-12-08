# AddCasesFromTraces201ResponseSkippedInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**TraceId** | **string** |  | 
**Reason** | **string** | &#x60;no_input&#x60;: the root records no input, or has not arrived, or an empty one (a blank string, &#x60;[]&#x60; or &#x60;{}&#x60;); &#x60;input_cut&#x60;: ingest cut the input (a value over 256 KiB), or dropped the root&#39;s attributes whole; &#x60;input_unstorable&#x60;: the input holds what can&#39;t be stored (a U+0000 or a lone surrogate in a string or key, or nesting over 1,000 levels); &#x60;no_key&#x60;: with &#x60;keyFrom&#x60;, the trace has no such metadata value that can be a key (a control character can&#39;t); &#x60;already_in_version&#x60;: the trace already has a case in the version. | 

## Methods

### NewAddCasesFromTraces201ResponseSkippedInner

`func NewAddCasesFromTraces201ResponseSkippedInner(traceId string, reason string, ) *AddCasesFromTraces201ResponseSkippedInner`

NewAddCasesFromTraces201ResponseSkippedInner instantiates a new AddCasesFromTraces201ResponseSkippedInner object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAddCasesFromTraces201ResponseSkippedInnerWithDefaults

`func NewAddCasesFromTraces201ResponseSkippedInnerWithDefaults() *AddCasesFromTraces201ResponseSkippedInner`

NewAddCasesFromTraces201ResponseSkippedInnerWithDefaults instantiates a new AddCasesFromTraces201ResponseSkippedInner object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetTraceId

`func (o *AddCasesFromTraces201ResponseSkippedInner) GetTraceId() string`

GetTraceId returns the TraceId field if non-nil, zero value otherwise.

### GetTraceIdOk

`func (o *AddCasesFromTraces201ResponseSkippedInner) GetTraceIdOk() (*string, bool)`

GetTraceIdOk returns a tuple with the TraceId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTraceId

`func (o *AddCasesFromTraces201ResponseSkippedInner) SetTraceId(v string)`

SetTraceId sets TraceId field to given value.


### GetReason

`func (o *AddCasesFromTraces201ResponseSkippedInner) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *AddCasesFromTraces201ResponseSkippedInner) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *AddCasesFromTraces201ResponseSkippedInner) SetReason(v string)`

SetReason sets Reason field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


