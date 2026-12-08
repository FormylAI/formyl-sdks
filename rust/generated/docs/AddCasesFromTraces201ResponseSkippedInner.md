# AddCasesFromTraces201ResponseSkippedInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trace_id** | **String** |  | 
**reason** | **Reason** | `no_input`: the root records no input, or has not arrived, or an empty one (a blank string, `[]` or `{}`); `input_cut`: ingest cut the input (a value over 256 KiB), or dropped the root's attributes whole; `input_unstorable`: the input holds what can't be stored (a U+0000 or a lone surrogate in a string or key, or nesting over 1,000 levels); `no_key`: with `keyFrom`, the trace has no such metadata value that can be a key (a control character can't); `already_in_version`: the trace already has a case in the version. (enum: no_input, input_cut, input_unstorable, no_key, already_in_version) | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


