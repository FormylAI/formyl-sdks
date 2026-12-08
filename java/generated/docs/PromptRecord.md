

# PromptRecord


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**projectId** | **UUID** |  |  |
|**createdAt** | **OffsetDateTime** |  |  |
|**latest** | [**PromptSummaryLatest**](PromptSummaryLatest.md) |  |  |
|**labels** | [**List&lt;PromptLabel&gt;**](PromptLabel.md) |  |  |
|**moves** | [**List&lt;PromptLabelMove&gt;**](PromptLabelMove.md) | The last 50 moves of its labels, newest first. |  |



