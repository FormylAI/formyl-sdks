# RunFlag

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**kind** | **String** | What was seen, a documented string, not an enum (a later kind can't break a client). `duration_drift`: an output's duration (finishedAt minus startedAt) trends with its start time, Spearman's ρ with average ranks over the completed outputs with a real duration (finishedAt after startedAt; the zero-duration ones, such as lines stamped by `formyl upload` or outputs of a cancelled run, are left out of ρ and of the count), at least 20 of them, |ρ| ≥ 0.5 and two-sided p < 0.01 (the t-approximation with n − 2 degrees of freedom, as scipy.stats.spearmanr). `trials_overlapped`: in at least one case, two trials' [startedAt, finishedAt) intervals overlap. `timing_not_recorded`: every completed output finished when it started (what `formyl upload` writes for a line without times; an agent that answers in under a millisecond on every output reads the same), so drift and overlap can't be checked; such a run has no other flag. | 
**message** | **String** | One sentence api writes, for a client to print as is, e.g. \"Trials of the same case ran at the same time in 12 cases, so they may have competed for the same resources; run with --concurrency 1, or compare as a paired run (--against-cmd), to rule it out.\" | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


