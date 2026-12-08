# CaseComparisonPage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Scorer** | [**PairwiseComparisonScorer**](PairwiseComparisonScorer.md) |  | 
**ValueType** | [**ScoreValueType**](ScoreValueType.md) |  | 
**Cases** | [**[]CaseComparison**](CaseComparison.md) |  | 
**NextCursor** | **NullableString** |  | 

## Methods

### NewCaseComparisonPage

`func NewCaseComparisonPage(scorer PairwiseComparisonScorer, valueType ScoreValueType, cases []CaseComparison, nextCursor NullableString, ) *CaseComparisonPage`

NewCaseComparisonPage instantiates a new CaseComparisonPage object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCaseComparisonPageWithDefaults

`func NewCaseComparisonPageWithDefaults() *CaseComparisonPage`

NewCaseComparisonPageWithDefaults instantiates a new CaseComparisonPage object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetScorer

`func (o *CaseComparisonPage) GetScorer() PairwiseComparisonScorer`

GetScorer returns the Scorer field if non-nil, zero value otherwise.

### GetScorerOk

`func (o *CaseComparisonPage) GetScorerOk() (*PairwiseComparisonScorer, bool)`

GetScorerOk returns a tuple with the Scorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScorer

`func (o *CaseComparisonPage) SetScorer(v PairwiseComparisonScorer)`

SetScorer sets Scorer field to given value.


### GetValueType

`func (o *CaseComparisonPage) GetValueType() ScoreValueType`

GetValueType returns the ValueType field if non-nil, zero value otherwise.

### GetValueTypeOk

`func (o *CaseComparisonPage) GetValueTypeOk() (*ScoreValueType, bool)`

GetValueTypeOk returns a tuple with the ValueType field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValueType

`func (o *CaseComparisonPage) SetValueType(v ScoreValueType)`

SetValueType sets ValueType field to given value.


### GetCases

`func (o *CaseComparisonPage) GetCases() []CaseComparison`

GetCases returns the Cases field if non-nil, zero value otherwise.

### GetCasesOk

`func (o *CaseComparisonPage) GetCasesOk() (*[]CaseComparison, bool)`

GetCasesOk returns a tuple with the Cases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCases

`func (o *CaseComparisonPage) SetCases(v []CaseComparison)`

SetCases sets Cases field to given value.


### GetNextCursor

`func (o *CaseComparisonPage) GetNextCursor() string`

GetNextCursor returns the NextCursor field if non-nil, zero value otherwise.

### GetNextCursorOk

`func (o *CaseComparisonPage) GetNextCursorOk() (*string, bool)`

GetNextCursorOk returns a tuple with the NextCursor field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetNextCursor

`func (o *CaseComparisonPage) SetNextCursor(v string)`

SetNextCursor sets NextCursor field to given value.


### SetNextCursorNil

`func (o *CaseComparisonPage) SetNextCursorNil(b bool)`

 SetNextCursorNil sets the value for NextCursor to be an explicit nil

### UnsetNextCursor
`func (o *CaseComparisonPage) UnsetNextCursor()`

UnsetNextCursor ensures that no value is present for NextCursor, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


