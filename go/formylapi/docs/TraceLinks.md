# TraceLinks

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**LinkedThrough** | **NullableTime** | Links are complete through at least this time: every trace stored by then is linked. It is the start of the latest linking pass that succeeded, or, for a run finished over an hour ago with no pass left, at least its finish plus an hour. Null before either. A run finished before trace links were made (1.9.0) had no pass and never will: its outputs stay unlinked, and the value is only the time past which no pass comes. | 
**NextPassAt** | **NullableTime** | When the next linking pass is due; null when none is. | 

## Methods

### NewTraceLinks

`func NewTraceLinks(linkedThrough NullableTime, nextPassAt NullableTime, ) *TraceLinks`

NewTraceLinks instantiates a new TraceLinks object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewTraceLinksWithDefaults

`func NewTraceLinksWithDefaults() *TraceLinks`

NewTraceLinksWithDefaults instantiates a new TraceLinks object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetLinkedThrough

`func (o *TraceLinks) GetLinkedThrough() time.Time`

GetLinkedThrough returns the LinkedThrough field if non-nil, zero value otherwise.

### GetLinkedThroughOk

`func (o *TraceLinks) GetLinkedThroughOk() (*time.Time, bool)`

GetLinkedThroughOk returns a tuple with the LinkedThrough field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLinkedThrough

`func (o *TraceLinks) SetLinkedThrough(v time.Time)`

SetLinkedThrough sets LinkedThrough field to given value.


### SetLinkedThroughNil

`func (o *TraceLinks) SetLinkedThroughNil(b bool)`

 SetLinkedThroughNil sets the value for LinkedThrough to be an explicit nil

### UnsetLinkedThrough
`func (o *TraceLinks) UnsetLinkedThrough()`

UnsetLinkedThrough ensures that no value is present for LinkedThrough, not even an explicit nil
### GetNextPassAt

`func (o *TraceLinks) GetNextPassAt() time.Time`

GetNextPassAt returns the NextPassAt field if non-nil, zero value otherwise.

### GetNextPassAtOk

`func (o *TraceLinks) GetNextPassAtOk() (*time.Time, bool)`

GetNextPassAtOk returns a tuple with the NextPassAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextPassAt

`func (o *TraceLinks) SetNextPassAt(v time.Time)`

SetNextPassAt sets NextPassAt field to given value.


### SetNextPassAtNil

`func (o *TraceLinks) SetNextPassAtNil(b bool)`

 SetNextPassAtNil sets the value for NextPassAt to be an explicit nil

### UnsetNextPassAt
`func (o *TraceLinks) UnsetNextPassAt()`

UnsetNextPassAt ensures that no value is present for NextPassAt, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


