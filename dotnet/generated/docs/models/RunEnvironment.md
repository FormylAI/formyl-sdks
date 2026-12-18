# Formyl.Model.RunEnvironment
1.53.0. The version 1 record of where a run ran. `formyl` holds formyl's own keys (client, clientVersion, os, arch, cpus, runtime, runtimeVersion, concurrency, trials, uncommitted, machine), each left out when it couldn't be read; `team` holds the team's own keys. An upload's record has an empty `formyl`.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**V** | **long** | The record&#39;s version, 1 for this shape. A later version would change the shape. | 
**Formyl** | [**Dictionary&lt;string, RunEnvironmentFormylValue&gt;**](RunEnvironmentFormylValue.md) |  | 
**Team** | [**Dictionary&lt;string, RunEnvironmentTeamValue&gt;**](RunEnvironmentTeamValue.md) |  | 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

