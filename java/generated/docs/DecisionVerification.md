

# DecisionVerification

1.64.0. Whether the comparison's `Formyl-Signature` checked out when the record was stored: `verified`, served by formyl for these runs and this request at `servedAt`, unchanged (not that it was the latest); `unsigned`, it had no signature (or no comparison); `failed`, its signature didn't match (`reason`).

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**state** | [**StateEnum**](#StateEnum) |  |  |
|**servedAt** | **OffsetDateTime** | When formyl served the comparison, for &#x60;verified&#x60;; null otherwise. |  |
|**reason** | [**ReasonEnum**](#ReasonEnum) | Why it &#x60;failed&#x60;; null otherwise. |  |



## Enum: StateEnum

| Name | Value |
|---- | -----|
| VERIFIED | &quot;verified&quot; |
| UNSIGNED | &quot;unsigned&quot; |
| FAILED | &quot;failed&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



## Enum: ReasonEnum

| Name | Value |
|---- | -----|
| BAD_SIGNATURE | &quot;bad_signature&quot; |
| UNKNOWN_KEY | &quot;unknown_key&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



