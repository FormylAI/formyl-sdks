# WinRate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Rate** | **float64** |  | 
**Low** | **float64** | The 95% interval&#39;s low end. | 
**High** | **float64** | The 95% interval&#39;s high end. | 

## Methods

### NewWinRate

`func NewWinRate(rate float64, low float64, high float64, ) *WinRate`

NewWinRate instantiates a new WinRate object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewWinRateWithDefaults

`func NewWinRateWithDefaults() *WinRate`

NewWinRateWithDefaults instantiates a new WinRate object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRate

`func (o *WinRate) GetRate() float64`

GetRate returns the Rate field if non-nil, zero value otherwise.

### GetRateOk

`func (o *WinRate) GetRateOk() (*float64, bool)`

GetRateOk returns a tuple with the Rate field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRate

`func (o *WinRate) SetRate(v float64)`

SetRate sets Rate field to given value.


### GetLow

`func (o *WinRate) GetLow() float64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *WinRate) GetLowOk() (*float64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *WinRate) SetLow(v float64)`

SetLow sets Low field to given value.


### GetHigh

`func (o *WinRate) GetHigh() float64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *WinRate) GetHighOk() (*float64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *WinRate) SetHigh(v float64)`

SetHigh sets High field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


