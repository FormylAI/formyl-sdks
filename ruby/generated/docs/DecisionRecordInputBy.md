# Formyl::DecisionRecordInputBy

## Class instance methods

### `openapi_one_of`

Returns the list of classes defined in oneOf.

#### Example

```ruby
require 'formyl'

Formyl::DecisionRecordInputBy.openapi_one_of
# =>
# [
#   :'AcceptanceByException',
#   :'AcceptanceByLabel'
# ]
```

### build

Find the appropriate object from the `openapi_one_of` list and casts the data into it: `build(data)` answers the first
type `data` matches, cast into it, or `nil` if it matches none.

#### Example

```ruby
require 'formyl'

Formyl::DecisionRecordInputBy.build(nil)
# => nil
```

#### Parameters

| Name | Type | Description |
| ---- | ---- | ----------- |
| **data** | **Mixed** | data to be matched against the list of oneOf items |

#### Return type

- `AcceptanceByException`
- `AcceptanceByLabel`
- `nil` (if no type matches)

