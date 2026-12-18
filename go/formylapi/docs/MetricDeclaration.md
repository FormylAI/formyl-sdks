# MetricDeclaration

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Direction** | **string** | Anything else is 400 &#x60;invalid_direction&#x60;. | 
**Unit** | Pointer to **NullableString** | Shown beside the numbers (&#x60;ms&#x60;, &#x60;reads&#x60;); display only, never converted. 1 to 24 characters, no control character, else 400 &#x60;invalid_unit&#x60;. Absent or null: none. | [optional] 

## Methods

### NewMetricDeclaration

`func NewMetricDeclaration(direction string, ) *MetricDeclaration`

NewMetricDeclaration instantiates a new MetricDeclaration object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMetricDeclarationWithDefaults

`func NewMetricDeclarationWithDefaults() *MetricDeclaration`

NewMetricDeclarationWithDefaults instantiates a new MetricDeclaration object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDirection

`func (o *MetricDeclaration) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *MetricDeclaration) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *MetricDeclaration) SetDirection(v string)`

SetDirection sets Direction field to given value.


### GetUnit

`func (o *MetricDeclaration) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *MetricDeclaration) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *MetricDeclaration) SetUnit(v string)`

SetUnit sets Unit field to given value.

### HasUnit

`func (o *MetricDeclaration) HasUnit() bool`

HasUnit returns a boolean if a field has been set.

### SetUnitNil

`func (o *MetricDeclaration) SetUnitNil(b bool)`

 SetUnitNil sets the value for Unit to be an explicit nil

### UnsetUnit
`func (o *MetricDeclaration) UnsetUnit()`

UnsetUnit ensures that no value is present for Unit, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


