# Formyl::DecisionClient

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **name** | [**DecisionClientName**](DecisionClientName.md) |  |  |
| **version** | **String** | The client&#39;s own version. |  |
| **rules_hash** | **String** | The SHA-256 of the decision rules the client was built with, lowercase hex: two clients with the same hash decide alike. Null from the Python SDK, whose version says it, and from a client run unbundled. |  |

