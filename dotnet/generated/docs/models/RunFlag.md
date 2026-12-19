# Formyl.Model.RunFlag
1.57.0. Something a run's outputs' times show, said beside the verdict; it never changes one, and no trial is dropped or reweighted for it.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** | What was seen, a documented string, not an enum (a later kind can&#39;t break a client). &#x60;duration_drift&#x60;: an output&#39;s duration (finishedAt minus startedAt) trends with its start time, Spearman&#39;s ρ with average ranks over the completed outputs with a real duration (finishedAt after startedAt; the zero-duration ones, such as lines stamped by &#x60;formyl upload&#x60; or outputs of a cancelled run, are left out of ρ and of the count), at least 20 of them, |ρ| ≥ 0.5 and two-sided p &lt; 0.01 (the t-approximation with n − 2 degrees of freedom, as scipy.stats.spearmanr). &#x60;trials_overlapped&#x60;: in at least one case, two trials&#39; [startedAt, finishedAt) intervals overlap. &#x60;timing_not_recorded&#x60;: every completed output finished when it started (what &#x60;formyl upload&#x60; writes for a line without times; an agent that answers in under a millisecond on every output reads the same), so drift and overlap can&#39;t be checked; such a run has no other flag. | 
**Message** | **string** | One sentence api writes, for a client to print as is, e.g. \&quot;Trials of the same case ran at the same time in 12 cases, so they may have competed for the same resources; run with - -concurrency 1, or compare as a paired run (- -against-cmd), to rule it out.\&quot; | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

