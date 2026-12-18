# RunEnvironment

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**V** | **int64** | The record&#39;s version, 1 for this shape. A later version would change the shape. | 
**Formyl** | [**map[string]RunEnvironmentFormylValue**](RunEnvironmentFormylValue.md) |  | 
**Team** | [**map[string]RunEnvironmentTeamValue**](RunEnvironmentTeamValue.md) |  | 

## Methods

### NewRunEnvironment

`func NewRunEnvironment(v int64, formyl map[string]RunEnvironmentFormylValue, team map[string]RunEnvironmentTeamValue, ) *RunEnvironment`

NewRunEnvironment instantiates a new RunEnvironment object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunEnvironmentWithDefaults

`func NewRunEnvironmentWithDefaults() *RunEnvironment`

NewRunEnvironmentWithDefaults instantiates a new RunEnvironment object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetV

`func (o *RunEnvironment) GetV() int64`

GetV returns the V field if non-nil, zero value otherwise.

### GetVOk

`func (o *RunEnvironment) GetVOk() (*int64, bool)`

GetVOk returns a tuple with the V field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetV

`func (o *RunEnvironment) SetV(v int64)`

SetV sets V field to given value.


### GetFormyl

`func (o *RunEnvironment) GetFormyl() map[string]RunEnvironmentFormylValue`

GetFormyl returns the Formyl field if non-nil, zero value otherwise.

### GetFormylOk

`func (o *RunEnvironment) GetFormylOk() (*map[string]RunEnvironmentFormylValue, bool)`

GetFormylOk returns a tuple with the Formyl field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFormyl

`func (o *RunEnvironment) SetFormyl(v map[string]RunEnvironmentFormylValue)`

SetFormyl sets Formyl field to given value.


### GetTeam

`func (o *RunEnvironment) GetTeam() map[string]RunEnvironmentTeamValue`

GetTeam returns the Team field if non-nil, zero value otherwise.

### GetTeamOk

`func (o *RunEnvironment) GetTeamOk() (*map[string]RunEnvironmentTeamValue, bool)`

GetTeamOk returns a tuple with the Team field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTeam

`func (o *RunEnvironment) SetTeam(v map[string]RunEnvironmentTeamValue)`

SetTeam sets Team field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


