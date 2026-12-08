# Formyl::RunRefused

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **error** | [**RunRefusedError**](RunRefusedError.md) |  |  |
| **limit** | **Integer** |  | [optional] |
| **scorers** | **Array&lt;String&gt;** | For &#x60;unknown_scorer&#x60;, the ids that are not the project&#39;s scorers; for &#x60;scorer_archived&#x60;, the archived ones; for &#x60;pairwise_scorer&#x60; (1.19.0), the pairwise ones; as sent. | [optional] |
| **names** | **Array&lt;String&gt;** | For &#x60;duplicate_scorer_name&#x60;, the names more than one of the scorers sent has. | [optional] |

