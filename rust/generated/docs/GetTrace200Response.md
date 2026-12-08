# GetTrace200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**summary** | [**models::TraceSummary**](TraceSummary.md) |  | 
**spans** | [**Vec<models::SpanView>**](SpanView.md) | The trace's root spans, each with its descendants nested in `children`. Usually one root; a span whose parent is missing is shown as a root too. To count spans, use `summary.spanCount`; don't count this array. | 
**spans_pending** | Option<**i64**> | (1.3.0) How many spans formyl knows the trace has that this answer does not show yet; they usually show within a minute. While formyl holds a record of the spans it acknowledged for the trace in the last 15 minutes, it is those of them the tree lacks. After that, it is the spans the trace's stored per-batch summaries count beyond the spans shown (a span an exporter sent twice can be counted twice there until the summaries are compacted, within about 1.5 hours). 0 when nothing is missing; absent (an answer from before 1.3.0) means 0. `summary` counts only the spans shown. | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


