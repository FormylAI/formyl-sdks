

# WorkspaceUsageLimits


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**includedSpans** | **Long** | Spans a period includes (Team&#39;s are billed past them); null where none are counted. |  |
|**monthlyCeiling** | **Long** | The most spans ingest takes in a calendar month (UTC); past it spans are refused. |  |
|**projects** | **Long** | The most projects; null for no limit. |  |
|**retentionDays** | **Long** |  |  |
|**judgeConcurrency** | **Long** | How many judges score at once. |  |



