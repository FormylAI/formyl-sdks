# GetTrace200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Summary** | [**TraceSummary**](TraceSummary.md) |  | 
**Spans** | [**[]SpanView**](SpanView.md) | The trace&#39;s root spans, each with its descendants nested in &#x60;children&#x60;. Usually one root; a span whose parent is missing is shown as a root too. To count spans, use &#x60;summary.spanCount&#x60;; don&#39;t count this array. | 
**SpansPending** | Pointer to **int64** | (1.3.0) How many spans formyl knows the trace has that this answer does not show yet; they usually show within a minute. While formyl holds a record of the spans it acknowledged for the trace in the last 15 minutes, it is those of them the tree lacks. After that, it is the spans the trace&#39;s stored per-batch summaries count beyond the spans shown (a span an exporter sent twice can be counted twice there until the summaries are compacted, within about 1.5 hours). 0 when nothing is missing; absent (an answer from before 1.3.0) means 0. &#x60;summary&#x60; counts only the spans shown. | [optional] 

## Methods

### NewGetTrace200Response

`func NewGetTrace200Response(summary TraceSummary, spans []SpanView, ) *GetTrace200Response`

NewGetTrace200Response instantiates a new GetTrace200Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGetTrace200ResponseWithDefaults

`func NewGetTrace200ResponseWithDefaults() *GetTrace200Response`

NewGetTrace200ResponseWithDefaults instantiates a new GetTrace200Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetSummary

`func (o *GetTrace200Response) GetSummary() TraceSummary`

GetSummary returns the Summary field if non-nil, zero value otherwise.

### GetSummaryOk

`func (o *GetTrace200Response) GetSummaryOk() (*TraceSummary, bool)`

GetSummaryOk returns a tuple with the Summary field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSummary

`func (o *GetTrace200Response) SetSummary(v TraceSummary)`

SetSummary sets Summary field to given value.


### GetSpans

`func (o *GetTrace200Response) GetSpans() []SpanView`

GetSpans returns the Spans field if non-nil, zero value otherwise.

### GetSpansOk

`func (o *GetTrace200Response) GetSpansOk() (*[]SpanView, bool)`

GetSpansOk returns a tuple with the Spans field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpans

`func (o *GetTrace200Response) SetSpans(v []SpanView)`

SetSpans sets Spans field to given value.


### GetSpansPending

`func (o *GetTrace200Response) GetSpansPending() int64`

GetSpansPending returns the SpansPending field if non-nil, zero value otherwise.

### GetSpansPendingOk

`func (o *GetTrace200Response) GetSpansPendingOk() (*int64, bool)`

GetSpansPendingOk returns a tuple with the SpansPending field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSpansPending

`func (o *GetTrace200Response) SetSpansPending(v int64)`

SetSpansPending sets SpansPending field to given value.

### HasSpansPending

`func (o *GetTrace200Response) HasSpansPending() bool`

HasSpansPending returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


