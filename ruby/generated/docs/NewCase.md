# Formyl::NewCase

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **key** | **String** | Unique in the version; any well-formed Unicode text without control characters. Runs match outputs to cases by it. |  |
| **input** | **Object** | What the agent is given: any JSON value. |  |
| **expected** | **Object** | What it should answer, when known: any JSON value. Null or left out when not. | [optional] |
| **metadata** | **Hash&lt;String, Object&gt;** |  | [optional] |
| **source** | [**NewCaseSource**](NewCaseSource.md) |  | [optional][default to &#39;upload&#39;] |

