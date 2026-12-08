

# RepricingListing


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**truncated** | **Boolean** | More repricings than the answer holds (200, pending first). |  |
|**builtinPending** | **Long** | 1.30.0. The workspace&#39;s &#x60;builtin&#x60; repricings pending, which aren&#39;t listed: a client showing the list may read it again until none is, so one that finishes having changed spans shows. 0 for a key limited to a project. Absent from an older api. |  [optional] |
|**repricings** | [**List&lt;Repricing&gt;**](Repricing.md) |  |  |



