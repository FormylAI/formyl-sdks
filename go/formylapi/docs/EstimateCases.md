# EstimateCases

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Low** | **int64** |  | 
**High** | **int64** |  | 
**DatasetCases** | **int64** | The dataset version&#39;s cases. | 
**ToAdd** | [**EstimateCount**](EstimateCount.md) |  | 

## Methods

### NewEstimateCases

`func NewEstimateCases(low int64, high int64, datasetCases int64, toAdd EstimateCount, ) *EstimateCases`

NewEstimateCases instantiates a new EstimateCases object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateCasesWithDefaults

`func NewEstimateCasesWithDefaults() *EstimateCases`

NewEstimateCasesWithDefaults instantiates a new EstimateCases object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLow

`func (o *EstimateCases) GetLow() int64`

GetLow returns the Low field if non-nil, zero value otherwise.

### GetLowOk

`func (o *EstimateCases) GetLowOk() (*int64, bool)`

GetLowOk returns a tuple with the Low field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLow

`func (o *EstimateCases) SetLow(v int64)`

SetLow sets Low field to given value.


### GetHigh

`func (o *EstimateCases) GetHigh() int64`

GetHigh returns the High field if non-nil, zero value otherwise.

### GetHighOk

`func (o *EstimateCases) GetHighOk() (*int64, bool)`

GetHighOk returns a tuple with the High field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHigh

`func (o *EstimateCases) SetHigh(v int64)`

SetHigh sets High field to given value.


### GetDatasetCases

`func (o *EstimateCases) GetDatasetCases() int64`

GetDatasetCases returns the DatasetCases field if non-nil, zero value otherwise.

### GetDatasetCasesOk

`func (o *EstimateCases) GetDatasetCasesOk() (*int64, bool)`

GetDatasetCasesOk returns a tuple with the DatasetCases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDatasetCases

`func (o *EstimateCases) SetDatasetCases(v int64)`

SetDatasetCases sets DatasetCases field to given value.


### GetToAdd

`func (o *EstimateCases) GetToAdd() EstimateCount`

GetToAdd returns the ToAdd field if non-nil, zero value otherwise.

### GetToAddOk

`func (o *EstimateCases) GetToAddOk() (*EstimateCount, bool)`

GetToAddOk returns a tuple with the ToAdd field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetToAdd

`func (o *EstimateCases) SetToAdd(v EstimateCount)`

SetToAdd sets ToAdd field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


