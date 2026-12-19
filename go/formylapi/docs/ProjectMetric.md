# ProjectMetric

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Name** | **string** |  | 
**Direction** | **NullableString** | The project&#39;s declaration: &#x60;higher&#x60;, &#x60;lower&#x60; or &#x60;informational&#x60;; null when there is none. A plain string, not an enum, so it can gain values. | 
**Unit** | **NullableString** | The declared unit, for display only; null when none. | 
**Ratio** | Pointer to [**NullableMetricRatio**](MetricRatio.md) | 1.56.0. The two output metrics this one is a rate of (&#x60;setMetric&#x60;), or null when it isn&#39;t a ratio. Absent from an older api. | [optional] 
**Source** | **string** | Where a comparison takes the metric&#39;s direction from: &#x60;declared&#x60;, &#x60;name&#x60; (a guess from its name) or &#x60;unset&#x60; (no verdict until one is declared). A plain string, not an enum, as &#x60;MetricComparison.directionSource&#x60;. | 
**Guessed** | **NullableString** | The direction the name alone gives, &#x60;higher_is_better&#x60; or &#x60;lower_is_better&#x60;, or null when the name isn&#39;t clear (getComparison&#39;s description has the rule). | 
**SetBy** | **NullableString** | Who declared it: a Clerk user ID, or &#x60;key:&lt;id&gt;&#x60;; null when none. | 
**SetAt** | **NullableTime** | When it was declared; null when it wasn&#39;t. | 

## Methods

### NewProjectMetric

`func NewProjectMetric(name string, direction NullableString, unit NullableString, source string, guessed NullableString, setBy NullableString, setAt NullableTime, ) *ProjectMetric`

NewProjectMetric instantiates a new ProjectMetric object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewProjectMetricWithDefaults

`func NewProjectMetricWithDefaults() *ProjectMetric`

NewProjectMetricWithDefaults instantiates a new ProjectMetric object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetName

`func (o *ProjectMetric) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ProjectMetric) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ProjectMetric) SetName(v string)`

SetName sets Name field to given value.


### GetDirection

`func (o *ProjectMetric) GetDirection() string`

GetDirection returns the Direction field if non-nil, zero value otherwise.

### GetDirectionOk

`func (o *ProjectMetric) GetDirectionOk() (*string, bool)`

GetDirectionOk returns a tuple with the Direction field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDirection

`func (o *ProjectMetric) SetDirection(v string)`

SetDirection sets Direction field to given value.


### SetDirectionNil

`func (o *ProjectMetric) SetDirectionNil(b bool)`

 SetDirectionNil sets the value for Direction to be an explicit nil

### UnsetDirection
`func (o *ProjectMetric) UnsetDirection()`

UnsetDirection ensures that no value is present for Direction, not even an explicit nil
### GetUnit

`func (o *ProjectMetric) GetUnit() string`

GetUnit returns the Unit field if non-nil, zero value otherwise.

### GetUnitOk

`func (o *ProjectMetric) GetUnitOk() (*string, bool)`

GetUnitOk returns a tuple with the Unit field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnit

`func (o *ProjectMetric) SetUnit(v string)`

SetUnit sets Unit field to given value.


### SetUnitNil

`func (o *ProjectMetric) SetUnitNil(b bool)`

 SetUnitNil sets the value for Unit to be an explicit nil

### UnsetUnit
`func (o *ProjectMetric) UnsetUnit()`

UnsetUnit ensures that no value is present for Unit, not even an explicit nil
### GetRatio

`func (o *ProjectMetric) GetRatio() MetricRatio`

GetRatio returns the Ratio field if non-nil, zero value otherwise.

### GetRatioOk

`func (o *ProjectMetric) GetRatioOk() (*MetricRatio, bool)`

GetRatioOk returns a tuple with the Ratio field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRatio

`func (o *ProjectMetric) SetRatio(v MetricRatio)`

SetRatio sets Ratio field to given value.

### HasRatio

`func (o *ProjectMetric) HasRatio() bool`

HasRatio returns a boolean if a field has been set.

### SetRatioNil

`func (o *ProjectMetric) SetRatioNil(b bool)`

 SetRatioNil sets the value for Ratio to be an explicit nil

### UnsetRatio
`func (o *ProjectMetric) UnsetRatio()`

UnsetRatio ensures that no value is present for Ratio, not even an explicit nil
### GetSource

`func (o *ProjectMetric) GetSource() string`

GetSource returns the Source field if non-nil, zero value otherwise.

### GetSourceOk

`func (o *ProjectMetric) GetSourceOk() (*string, bool)`

GetSourceOk returns a tuple with the Source field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSource

`func (o *ProjectMetric) SetSource(v string)`

SetSource sets Source field to given value.


### GetGuessed

`func (o *ProjectMetric) GetGuessed() string`

GetGuessed returns the Guessed field if non-nil, zero value otherwise.

### GetGuessedOk

`func (o *ProjectMetric) GetGuessedOk() (*string, bool)`

GetGuessedOk returns a tuple with the Guessed field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetGuessed

`func (o *ProjectMetric) SetGuessed(v string)`

SetGuessed sets Guessed field to given value.


### SetGuessedNil

`func (o *ProjectMetric) SetGuessedNil(b bool)`

 SetGuessedNil sets the value for Guessed to be an explicit nil

### UnsetGuessed
`func (o *ProjectMetric) UnsetGuessed()`

UnsetGuessed ensures that no value is present for Guessed, not even an explicit nil
### GetSetBy

`func (o *ProjectMetric) GetSetBy() string`

GetSetBy returns the SetBy field if non-nil, zero value otherwise.

### GetSetByOk

`func (o *ProjectMetric) GetSetByOk() (*string, bool)`

GetSetByOk returns a tuple with the SetBy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSetBy

`func (o *ProjectMetric) SetSetBy(v string)`

SetSetBy sets SetBy field to given value.


### SetSetByNil

`func (o *ProjectMetric) SetSetByNil(b bool)`

 SetSetByNil sets the value for SetBy to be an explicit nil

### UnsetSetBy
`func (o *ProjectMetric) UnsetSetBy()`

UnsetSetBy ensures that no value is present for SetBy, not even an explicit nil
### GetSetAt

`func (o *ProjectMetric) GetSetAt() time.Time`

GetSetAt returns the SetAt field if non-nil, zero value otherwise.

### GetSetAtOk

`func (o *ProjectMetric) GetSetAtOk() (*time.Time, bool)`

GetSetAtOk returns a tuple with the SetAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSetAt

`func (o *ProjectMetric) SetSetAt(v time.Time)`

SetSetAt sets SetAt field to given value.


### SetSetAtNil

`func (o *ProjectMetric) SetSetAtNil(b bool)`

 SetSetAtNil sets the value for SetAt to be an explicit nil

### UnsetSetAt
`func (o *ProjectMetric) UnsetSetAt()`

UnsetSetAt ensures that no value is present for SetAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


