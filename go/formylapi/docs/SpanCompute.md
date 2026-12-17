# SpanCompute

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Status** | **string** | A plain string, not an enum, so that it can gain values: an SDK that refuses an unknown enum value would break on a new one. Its values now: &#x60;pending&#x60;: its hour is not settled yet, so it has no cost yet (never an estimate); its hour settles about 2 h 25 min after the hour ends. &#x60;settled&#x60;: its cost is its share of the machine&#39;s running cost, split equally among the calls in flight each moment. &#x60;wrapped&#x60;: cost 0, as the same request is charged on another span of it (the model call inside it, or the reported cost around it). &#x60;too_long&#x60;: a call over an hour on a machine, left unpriced (its time is the machine&#39;s own line). More values may come: read one you don&#39;t know by the span&#39;s &#x60;priced&#x60; and &#x60;costMicros&#x60;. A value this version of formyl does not know is left out of the answer with the whole &#x60;compute&#x60;. | 
**Machines** | [**[]SpanMachine**](SpanMachine.md) | The live machines whose time prices it: those serving its model by the prices rule, and those sharing a pool with them, with a period overlapping the call; the machines serving its model first, then by name. Empty when none does now (a machine deleted or a period changed since, whose calls are settled again) or when formyl could not read them for this answer. | 

## Methods

### NewSpanCompute

`func NewSpanCompute(status string, machines []SpanMachine, ) *SpanCompute`

NewSpanCompute instantiates a new SpanCompute object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewSpanComputeWithDefaults

`func NewSpanComputeWithDefaults() *SpanCompute`

NewSpanComputeWithDefaults instantiates a new SpanCompute object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetStatus

`func (o *SpanCompute) GetStatus() string`

GetStatus returns the Status field if non-nil, zero value otherwise.

### GetStatusOk

`func (o *SpanCompute) GetStatusOk() (*string, bool)`

GetStatusOk returns a tuple with the Status field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStatus

`func (o *SpanCompute) SetStatus(v string)`

SetStatus sets Status field to given value.


### GetMachines

`func (o *SpanCompute) GetMachines() []SpanMachine`

GetMachines returns the Machines field if non-nil, zero value otherwise.

### GetMachinesOk

`func (o *SpanCompute) GetMachinesOk() (*[]SpanMachine, bool)`

GetMachinesOk returns a tuple with the Machines field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMachines

`func (o *SpanCompute) SetMachines(v []SpanMachine)`

SetMachines sets Machines field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


