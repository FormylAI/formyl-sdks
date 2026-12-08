

# ModelPrice


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**provider** | **String** | As the calls named it; null when they named none. |  |
|**model** | **String** |  |  |
|**calls** | **Long** | Its calls in the last &#x60;days&#x60; days; 0 for a workspace price not used. |  |
|**unpricedCalls** | **Long** | Of those, the calls priced by nothing when they arrived. |  |
|**lastSeenUs** | **Long** | The latest start of a trace part that called it (UTC microseconds); null when not used. |  |
|**source** | **PriceSource** |  |  |
|**price** | [**Price**](Price.md) | The price a call of it would be priced by now; null when none applies. |  |
|**upcoming** | [**List&lt;Price&gt;**](Price.md) | The workspace&#39;s own versions set for a later date that will price a call of the model, each from its &#x60;effectiveFrom&#x60;, soonest first. |  |



