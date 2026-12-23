# DecisionsPage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Decisions** | [**[]DecisionRecordSummary**](DecisionRecordSummary.md) |  | 
**NextCursor** | **NullableString** | The next page&#39;s &#x60;cursor&#x60;; null on the last page. | 

## Methods

### NewDecisionsPage

`func NewDecisionsPage(decisions []DecisionRecordSummary, nextCursor NullableString, ) *DecisionsPage`

NewDecisionsPage instantiates a new DecisionsPage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDecisionsPageWithDefaults

`func NewDecisionsPageWithDefaults() *DecisionsPage`

NewDecisionsPageWithDefaults instantiates a new DecisionsPage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetDecisions

`func (o *DecisionsPage) GetDecisions() []DecisionRecordSummary`

GetDecisions returns the Decisions field if non-nil, zero value otherwise.

### GetDecisionsOk

`func (o *DecisionsPage) GetDecisionsOk() (*[]DecisionRecordSummary, bool)`

GetDecisionsOk returns a tuple with the Decisions field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetDecisions

`func (o *DecisionsPage) SetDecisions(v []DecisionRecordSummary)`

SetDecisions sets Decisions field to given value.


### GetNextCursor

`func (o *DecisionsPage) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *DecisionsPage) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *DecisionsPage) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *DecisionsPage) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *DecisionsPage) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


