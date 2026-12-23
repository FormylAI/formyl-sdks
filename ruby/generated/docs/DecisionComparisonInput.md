# Formyl::DecisionComparisonInput

## Properties

| Name | Type | Description | Notes |
| ---- | ---- | ----------- | ----- |
| **text** | **String** | The comparison&#39;s body, exactly as getComparison answered it; null when it was left out (&#x60;leftOut&#x60;, which is then set; it is null exactly when the text is sent). |  |
| **sha256** | **String** | The body&#39;s SHA-256 (of its UTF-8), lowercase hex: kept when its text is left out. |  |
| **request** | **Hash&lt;String, Array&lt;String&gt;&gt;** | 1.64.0. The getComparison request the comparison answered: each query parameter with its values in order (&#x60;baseline&#x60;, &#x60;candidate&#x60;, &#x60;scorer&#x60;, &#x60;metrics&#x60;, &#x60;level&#x60;, &#x60;over&#x60;, &#x60;under&#x60;). |  |
| **signature** | **String** | The &#x60;Formyl-Signature&#x60; header getComparison answered with the body, as received; null without one. |  |
| **left_out** | [**DecisionComparisonInputLeftOut**](DecisionComparisonInputLeftOut.md) |  |  |

