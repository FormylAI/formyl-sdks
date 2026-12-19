# ComparableRun

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Run** | [**Run**](Run.md) |  | 
**CaseCount** | **int64** | The cases of the run&#39;s dataset version. | 
**Comparable** | **bool** | Whether the run can be compared with the one asked about. | 
**Reasons** | **[]string** | Empty when &#x60;comparable&#x60;. Else &#x60;other_version&#x60; (another version of the dataset), &#x60;other_dataset&#x60;, &#x60;other_project&#x60; or &#x60;failed&#x60; (the run failed). Plain strings, not an enum: show one you don&#39;t know as it is. | 

## Methods

### NewComparableRun

`func NewComparableRun(run Run, caseCount int64, comparable bool, reasons []string, ) *ComparableRun`

NewComparableRun instantiates a new ComparableRun object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewComparableRunWithDefaults

`func NewComparableRunWithDefaults() *ComparableRun`

NewComparableRunWithDefaults instantiates a new ComparableRun object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetRun

`func (o *ComparableRun) GetRun() Run`

GetRun returns the Run field if non-nil, zero value otherwise.

### GetRunOk

`func (o *ComparableRun) GetRunOk() (*Run, bool)`

GetRunOk returns a tuple with the Run field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRun

`func (o *ComparableRun) SetRun(v Run)`

SetRun sets Run field to given value.


### GetCaseCount

`func (o *ComparableRun) GetCaseCount() int64`

GetCaseCount returns the CaseCount field if non-nil, zero value otherwise.

### GetCaseCountOk

`func (o *ComparableRun) GetCaseCountOk() (*int64, bool)`

GetCaseCountOk returns a tuple with the CaseCount field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCaseCount

`func (o *ComparableRun) SetCaseCount(v int64)`

SetCaseCount sets CaseCount field to given value.


### GetComparable

`func (o *ComparableRun) GetComparable() bool`

GetComparable returns the Comparable field if non-nil, zero value otherwise.

### GetComparableOk

`func (o *ComparableRun) GetComparableOk() (*bool, bool)`

GetComparableOk returns a tuple with the Comparable field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetComparable

`func (o *ComparableRun) SetComparable(v bool)`

SetComparable sets Comparable field to given value.


### GetReasons

`func (o *ComparableRun) GetReasons() []string`

GetReasons returns the Reasons field if non-nil, zero value otherwise.

### GetReasonsOk

`func (o *ComparableRun) GetReasonsOk() (*[]string, bool)`

GetReasonsOk returns a tuple with the Reasons field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReasons

`func (o *ComparableRun) SetReasons(v []string)`

SetReasons sets Reasons field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


