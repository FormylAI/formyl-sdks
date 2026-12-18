

# RunEnvironment

1.53.0. The version 1 record of where a run ran. `formyl` holds formyl's own keys (client, clientVersion, os, arch, cpus, runtime, runtimeVersion, concurrency, trials, uncommitted, machine), each left out when it couldn't be read; `team` holds the team's own keys. An upload's record has an empty `formyl`.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**v** | **Long** | The record&#39;s version, 1 for this shape. A later version would change the shape. |  |
|**formyl** | [**Map&lt;String, RunEnvironmentFormylValue&gt;**](RunEnvironmentFormylValue.md) |  |  |
|**team** | [**Map&lt;String, RunEnvironmentTeamValue&gt;**](RunEnvironmentTeamValue.md) |  |  |



