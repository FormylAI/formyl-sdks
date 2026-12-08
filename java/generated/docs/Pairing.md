

# Pairing

1.19.0. A pairwise judge's judgement of `candidate` against `baseline`, two runs of one dataset version of the project, case by case.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**projectId** | **UUID** |  |  |
|**status** | [**StatusEnum**](#StatusEnum) | Derived when read, as a comparison&#39;s pairwise &#x60;state&#x60;: &#x60;done&#x60; once every pair has all its judgements (each judge trial in both orders, a verdict or an error each) and neither run is &#x60;running&#x60;; &#x60;judging&#x60; otherwise. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again (the runbook), and a run cut off partway (never finished) until it is finished or deleted. |  |
|**scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  |  |
|**baseline** | [**PairingRun**](PairingRun.md) |  |  |
|**candidate** | [**PairingRun**](PairingRun.md) |  |  |
|**counts** | [**PairCounts**](PairCounts.md) |  |  |
|**judgeCost** | [**JudgeCost**](JudgeCost.md) |  |  |
|**createdAt** | **OffsetDateTime** |  |  |



## Enum: StatusEnum

| Name | Value |
|---- | -----|
| JUDGING | &quot;judging&quot; |
| DONE | &quot;done&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



