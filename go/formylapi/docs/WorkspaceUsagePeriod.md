# WorkspaceUsagePeriod

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Start** | **time.Time** |  | 
**End** | **time.Time** | The next period&#39;s start. | 

## Methods

### NewWorkspaceUsagePeriod

`func NewWorkspaceUsagePeriod(start time.Time, end time.Time, ) *WorkspaceUsagePeriod`

NewWorkspaceUsagePeriod instantiates a new WorkspaceUsagePeriod object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewWorkspaceUsagePeriodWithDefaults

`func NewWorkspaceUsagePeriodWithDefaults() *WorkspaceUsagePeriod`

NewWorkspaceUsagePeriodWithDefaults instantiates a new WorkspaceUsagePeriod object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetStart

`func (o *WorkspaceUsagePeriod) GetStart() time.Time`

GetStart returns the Start field if non-nil, zero value otherwise.

### GetStartOk

`func (o *WorkspaceUsagePeriod) GetStartOk() (*time.Time, bool)`

GetStartOk returns a tuple with the Start field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetStart

`func (o *WorkspaceUsagePeriod) SetStart(v time.Time)`

SetStart sets Start field to given value.


### GetEnd

`func (o *WorkspaceUsagePeriod) GetEnd() time.Time`

GetEnd returns the End field if non-nil, zero value otherwise.

### GetEndOk

`func (o *WorkspaceUsagePeriod) GetEndOk() (*time.Time, bool)`

GetEndOk returns a tuple with the End field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetEnd

`func (o *WorkspaceUsagePeriod) SetEnd(v time.Time)`

SetEnd sets End field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


