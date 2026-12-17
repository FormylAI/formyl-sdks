# EstimateCost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Arms** | **string** | &#x60;both&#x60; or &#x60;candidate&#x60;: the runs costed. | 
**PerOutput** | [**NullableEstimateCostPerOutput**](EstimateCostPerOutput.md) |  | 
**TotalMicros** | [**NullableEstimateRange**](EstimateRange.md) | The planned run&#39;s cost, cases × trials × the per-output cost (the judge part only when &#x60;agentMicros&#x60; is null), the low count with the low cost and the high with the high; with &#x60;arms&#x3D;both&#x60; its ends err high, as &#x60;perOutput&#x60;&#39;s do. Null when &#x60;perOutput&#x60; is. | 
**Unpriced** | [**EstimateCostUnpriced**](EstimateCostUnpriced.md) |  | 
**MissingTraces** | [**NullableEstimateCount**](EstimateCount.md) | Agent trials completed &#x60;ok&#x60; with no trace (with &#x60;no_traces&#x60;, every one of the untraced run&#39;s); null when traces couldn&#39;t be read (&#x60;unavailable&#x60;). | 
**Reason** | **NullableString** | Null with the full cost; &#x60;mostly_unpriced&#x60; (no cost), &#x60;no_traces&#x60; or &#x60;unavailable&#x60; (the judge part only; no cost when &#x60;perOutput&#x60; is null). A string, so later values don&#39;t break a client. | 

## Methods

### NewEstimateCost

`func NewEstimateCost(arms string, perOutput NullableEstimateCostPerOutput, totalMicros NullableEstimateRange, unpriced EstimateCostUnpriced, missingTraces NullableEstimateCount, reason NullableString, ) *EstimateCost`

NewEstimateCost instantiates a new EstimateCost object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewEstimateCostWithDefaults

`func NewEstimateCostWithDefaults() *EstimateCost`

NewEstimateCostWithDefaults instantiates a new EstimateCost object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetArms

`func (o *EstimateCost) GetArms() string`

GetArms returns the Arms field if non-nil, zero value otherwise.

### GetArmsOk

`func (o *EstimateCost) GetArmsOk() (*string, bool)`

GetArmsOk returns a tuple with the Arms field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetArms

`func (o *EstimateCost) SetArms(v string)`

SetArms sets Arms field to given value.


### GetPerOutput

`func (o *EstimateCost) GetPerOutput() EstimateCostPerOutput`

GetPerOutput returns the PerOutput field if non-nil, zero value otherwise.

### GetPerOutputOk

`func (o *EstimateCost) GetPerOutputOk() (*EstimateCostPerOutput, bool)`

GetPerOutputOk returns a tuple with the PerOutput field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPerOutput

`func (o *EstimateCost) SetPerOutput(v EstimateCostPerOutput)`

SetPerOutput sets PerOutput field to given value.


### SetPerOutputNil

`func (o *EstimateCost) SetPerOutputNil(b bool)`

 SetPerOutputNil sets the value for PerOutput to be an explicit nil

### UnsetPerOutput
`func (o *EstimateCost) UnsetPerOutput()`

UnsetPerOutput ensures that no value is present for PerOutput, not even an explicit nil
### GetTotalMicros

`func (o *EstimateCost) GetTotalMicros() EstimateRange`

GetTotalMicros returns the TotalMicros field if non-nil, zero value otherwise.

### GetTotalMicrosOk

`func (o *EstimateCost) GetTotalMicrosOk() (*EstimateRange, bool)`

GetTotalMicrosOk returns a tuple with the TotalMicros field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotalMicros

`func (o *EstimateCost) SetTotalMicros(v EstimateRange)`

SetTotalMicros sets TotalMicros field to given value.


### SetTotalMicrosNil

`func (o *EstimateCost) SetTotalMicrosNil(b bool)`

 SetTotalMicrosNil sets the value for TotalMicros to be an explicit nil

### UnsetTotalMicros
`func (o *EstimateCost) UnsetTotalMicros()`

UnsetTotalMicros ensures that no value is present for TotalMicros, not even an explicit nil
### GetUnpriced

`func (o *EstimateCost) GetUnpriced() EstimateCostUnpriced`

GetUnpriced returns the Unpriced field if non-nil, zero value otherwise.

### GetUnpricedOk

`func (o *EstimateCost) GetUnpricedOk() (*EstimateCostUnpriced, bool)`

GetUnpricedOk returns a tuple with the Unpriced field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUnpriced

`func (o *EstimateCost) SetUnpriced(v EstimateCostUnpriced)`

SetUnpriced sets Unpriced field to given value.


### GetMissingTraces

`func (o *EstimateCost) GetMissingTraces() EstimateCount`

GetMissingTraces returns the MissingTraces field if non-nil, zero value otherwise.

### GetMissingTracesOk

`func (o *EstimateCost) GetMissingTracesOk() (*EstimateCount, bool)`

GetMissingTracesOk returns a tuple with the MissingTraces field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMissingTraces

`func (o *EstimateCost) SetMissingTraces(v EstimateCount)`

SetMissingTraces sets MissingTraces field to given value.


### SetMissingTracesNil

`func (o *EstimateCost) SetMissingTracesNil(b bool)`

 SetMissingTracesNil sets the value for MissingTraces to be an explicit nil

### UnsetMissingTraces
`func (o *EstimateCost) UnsetMissingTraces()`

UnsetMissingTraces ensures that no value is present for MissingTraces, not even an explicit nil
### GetReason

`func (o *EstimateCost) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *EstimateCost) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *EstimateCost) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *EstimateCost) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *EstimateCost) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


