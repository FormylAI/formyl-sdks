# Formyl.Model.AddCasesFromTraces201ResponseSkippedInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**TraceId** | **string** |  | 
**Reason** | **string** | &#x60;no_input&#x60;: the root records no input, or has not arrived, or an empty one (a blank string, &#x60;[]&#x60; or &#x60;{}&#x60;); &#x60;input_cut&#x60;: ingest cut the input (a value over 256 KiB), or dropped the root&#39;s attributes whole; &#x60;input_unstorable&#x60;: the input holds what can&#39;t be stored (a U+0000 or a lone surrogate in a string or key, or nesting over 1,000 levels); &#x60;no_key&#x60;: with &#x60;keyFrom&#x60;, the trace has no such metadata value that can be a key (a control character can&#39;t); &#x60;already_in_version&#x60;: the trace already has a case in the version. | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

