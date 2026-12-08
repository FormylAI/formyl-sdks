# AddCasesFromTraces201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Added** | **int64** |  | 
**Version** | [**DatasetVersion**](DatasetVersion.md) |  | 
**Cases** | [**[]AddCasesFromTraces201ResponseCasesInner**](AddCasesFromTraces201ResponseCasesInner.md) | The cases made, in the order their traces were sent. | 
**Skipped** | [**[]AddCasesFromTraces201ResponseSkippedInner**](AddCasesFromTraces201ResponseSkippedInner.md) | The traces no case was made of, in the order sent, and why. | 

## Methods

### NewAddCasesFromTraces201Response

`func NewAddCasesFromTraces201Response(added int64, version DatasetVersion, cases []AddCasesFromTraces201ResponseCasesInner, skipped []AddCasesFromTraces201ResponseSkippedInner, ) *AddCasesFromTraces201Response`

NewAddCasesFromTraces201Response instantiates a new AddCasesFromTraces201Response object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewAddCasesFromTraces201ResponseWithDefaults

`func NewAddCasesFromTraces201ResponseWithDefaults() *AddCasesFromTraces201Response`

NewAddCasesFromTraces201ResponseWithDefaults instantiates a new AddCasesFromTraces201Response object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetAdded

`func (o *AddCasesFromTraces201Response) GetAdded() int64`

GetAdded returns the Added field if non-nil, zero value otherwise.

### GetAddedOk

`func (o *AddCasesFromTraces201Response) GetAddedOk() (*int64, bool)`

GetAddedOk returns a tuple with the Added field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAdded

`func (o *AddCasesFromTraces201Response) SetAdded(v int64)`

SetAdded sets Added field to given value.


### GetVersion

`func (o *AddCasesFromTraces201Response) GetVersion() DatasetVersion`

GetVersion returns the Version field if non-nil, zero value otherwise.

### GetVersionOk

`func (o *AddCasesFromTraces201Response) GetVersionOk() (*DatasetVersion, bool)`

GetVersionOk returns a tuple with the Version field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetVersion

`func (o *AddCasesFromTraces201Response) SetVersion(v DatasetVersion)`

SetVersion sets Version field to given value.


### GetCases

`func (o *AddCasesFromTraces201Response) GetCases() []AddCasesFromTraces201ResponseCasesInner`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *AddCasesFromTraces201Response) GetCasesOk() (*[]AddCasesFromTraces201ResponseCasesInner, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *AddCasesFromTraces201Response) SetCases(v []AddCasesFromTraces201ResponseCasesInner)`

SetCases sets Cases field to given value.


### GetSkipped

`func (o *AddCasesFromTraces201Response) GetSkipped() []AddCasesFromTraces201ResponseSkippedInner`

GetSkipped returns the Skipped field if non-nil, zero value otherwise.

### GetSkippedOk

`func (o *AddCasesFromTraces201Response) GetSkippedOk() (*[]AddCasesFromTraces201ResponseSkippedInner, bool)`

GetSkippedOk returns a tuple with the Skipped field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSkipped

`func (o *AddCasesFromTraces201Response) SetSkipped(v []AddCasesFromTraces201ResponseSkippedInner)`

SetSkipped sets Skipped field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


