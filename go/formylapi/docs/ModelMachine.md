# ModelMachine

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**HourlyUsd** | **NullableFloat64** | The rate of its period running now, else of its latest period; null when it has none. | 
**HourlyMicros** | **NullableInt64** | The same rate in micros an hour. | 
**Running** | **bool** | A period of it runs now. | 

## Methods

### NewModelMachine

`func NewModelMachine(id string, name string, hourlyUsd NullableFloat64, hourlyMicros NullableInt64, running bool, ) *ModelMachine`

NewModelMachine instantiates a new ModelMachine object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewModelMachineWithDefaults

`func NewModelMachineWithDefaults() *ModelMachine`

NewModelMachineWithDefaults instantiates a new ModelMachine object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ModelMachine) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ModelMachine) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ModelMachine) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *ModelMachine) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ModelMachine) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ModelMachine) SetName(v string)`

SetName sets Name field to given value.


### GetHourlyUsd

`func (o *ModelMachine) GetHourlyUsd() float64`

GetHourlyUsd returns the HourlyUsd field if non-nil, zero value otherwise.

### GetHourlyUsdOk

`func (o *ModelMachine) GetHourlyUsdOk() (*float64, bool)`

GetHourlyUsdOk returns a tuple with the HourlyUsd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyUsd

`func (o *ModelMachine) SetHourlyUsd(v float64)`

SetHourlyUsd sets HourlyUsd field to given value.


### SetHourlyUsdNil

`func (o *ModelMachine) SetHourlyUsdNil(b bool)`

 SetHourlyUsdNil sets the value for HourlyUsd to be an explicit nil

### UnsetHourlyUsd
`func (o *ModelMachine) UnsetHourlyUsd()`

UnsetHourlyUsd ensures that no value is present for HourlyUsd, not even an explicit nil
### GetHourlyMicros

`func (o *ModelMachine) GetHourlyMicros() int64`

GetHourlyMicros returns the HourlyMicros field if non-nil, zero value otherwise.

### GetHourlyMicrosOk

`func (o *ModelMachine) GetHourlyMicrosOk() (*int64, bool)`

GetHourlyMicrosOk returns a tuple with the HourlyMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHourlyMicros

`func (o *ModelMachine) SetHourlyMicros(v int64)`

SetHourlyMicros sets HourlyMicros field to given value.


### SetHourlyMicrosNil

`func (o *ModelMachine) SetHourlyMicrosNil(b bool)`

 SetHourlyMicrosNil sets the value for HourlyMicros to be an explicit nil

### UnsetHourlyMicros
`func (o *ModelMachine) UnsetHourlyMicros()`

UnsetHourlyMicros ensures that no value is present for HourlyMicros, not even an explicit nil
### GetRunning

`func (o *ModelMachine) GetRunning() bool`

GetRunning returns the Running field if non-nil, zero value otherwise.

### GetRunningOk

`func (o *ModelMachine) GetRunningOk() (*bool, bool)`

GetRunningOk returns a tuple with the Running field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRunning

`func (o *ModelMachine) SetRunning(v bool)`

SetRunning sets Running field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


