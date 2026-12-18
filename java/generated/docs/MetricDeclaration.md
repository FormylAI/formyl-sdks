

# MetricDeclaration


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**direction** | [**DirectionEnum**](#DirectionEnum) | Anything else is 400 &#x60;invalid_direction&#x60;. |  |
|**unit** | **String** | Shown beside the numbers (&#x60;ms&#x60;, &#x60;reads&#x60;); display only, never converted. 1 to 24 characters, no control character, else 400 &#x60;invalid_unit&#x60;. Absent or null: none. |  [optional] |



## Enum: DirectionEnum

| Name | Value |
|---- | -----|
| HIGHER | &quot;higher&quot; |
| LOWER | &quot;lower&quot; |
| INFORMATIONAL | &quot;informational&quot; |
| UNKNOWN_DEFAULT_OPEN_API | &quot;unknown_default_open_api&quot; |



