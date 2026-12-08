# GetSetup200ResponseSteps

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**KeyMade** | **NullableTime** |  | 
**ExporterSeen** | Pointer to **NullableTime** | When ingest first heard a request with a valid key of the workspace holding the &#x60;ingest&#x60; scope, accepted or refused (a missing, wrong or forbidden project header too), before any trace is searchable (1.32.0). | [optional] 
**FirstTrace** | **NullableTime** |  | 
**FirstCases** | Pointer to **NullableTime** | When the workspace&#39;s first case was added, by any path (1.14.0). | [optional] 
**FirstScorer** | Pointer to **NullableTime** | When the workspace&#39;s first scorer was made, of any kind; archiving it later changes nothing (1.32.0). | [optional] 
**FirstEvaluation** | Pointer to **NullableTime** | When the workspace&#39;s first run finished (1.14.0). | [optional] 

## Methods

### NewGetSetup200ResponseSteps

`func NewGetSetup200ResponseSteps(keyMade NullableTime, firstTrace NullableTime, ) *GetSetup200ResponseSteps`

NewGetSetup200ResponseSteps instantiates a new GetSetup200ResponseSteps object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewGetSetup200ResponseStepsWithDefaults

`func NewGetSetup200ResponseStepsWithDefaults() *GetSetup200ResponseSteps`

NewGetSetup200ResponseStepsWithDefaults instantiates a new GetSetup200ResponseSteps object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKeyMade

`func (o *GetSetup200ResponseSteps) GetKeyMade() time.Time`

GetKeyMade returns the KeyMade field if non-nil, zero value otherwise.

### GetKeyMadeOk

`func (o *GetSetup200ResponseSteps) GetKeyMadeOk() (*time.Time, bool)`

GetKeyMadeOk returns a tuple with the KeyMade field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKeyMade

`func (o *GetSetup200ResponseSteps) SetKeyMade(v time.Time)`

SetKeyMade sets KeyMade field to given value.


### SetKeyMadeNil

`func (o *GetSetup200ResponseSteps) SetKeyMadeNil(b bool)`

 SetKeyMadeNil sets the value for KeyMade to be an explicit nil

### UnsetKeyMade
`func (o *GetSetup200ResponseSteps) UnsetKeyMade()`

UnsetKeyMade ensures that no value is present for KeyMade, not even an explicit nil
### GetExporterSeen

`func (o *GetSetup200ResponseSteps) GetExporterSeen() time.Time`

GetExporterSeen returns the ExporterSeen field if non-nil, zero value otherwise.

### GetExporterSeenOk

`func (o *GetSetup200ResponseSteps) GetExporterSeenOk() (*time.Time, bool)`

GetExporterSeenOk returns a tuple with the ExporterSeen field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetExporterSeen

`func (o *GetSetup200ResponseSteps) SetExporterSeen(v time.Time)`

SetExporterSeen sets ExporterSeen field to given value.

### HasExporterSeen

`func (o *GetSetup200ResponseSteps) HasExporterSeen() bool`

HasExporterSeen returns a boolean if a field has been set.

### SetExporterSeenNil

`func (o *GetSetup200ResponseSteps) SetExporterSeenNil(b bool)`

 SetExporterSeenNil sets the value for ExporterSeen to be an explicit nil

### UnsetExporterSeen
`func (o *GetSetup200ResponseSteps) UnsetExporterSeen()`

UnsetExporterSeen ensures that no value is present for ExporterSeen, not even an explicit nil
### GetFirstTrace

`func (o *GetSetup200ResponseSteps) GetFirstTrace() time.Time`

GetFirstTrace returns the FirstTrace field if non-nil, zero value otherwise.

### GetFirstTraceOk

`func (o *GetSetup200ResponseSteps) GetFirstTraceOk() (*time.Time, bool)`

GetFirstTraceOk returns a tuple with the FirstTrace field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFirstTrace

`func (o *GetSetup200ResponseSteps) SetFirstTrace(v time.Time)`

SetFirstTrace sets FirstTrace field to given value.


### SetFirstTraceNil

`func (o *GetSetup200ResponseSteps) SetFirstTraceNil(b bool)`

 SetFirstTraceNil sets the value for FirstTrace to be an explicit nil

### UnsetFirstTrace
`func (o *GetSetup200ResponseSteps) UnsetFirstTrace()`

UnsetFirstTrace ensures that no value is present for FirstTrace, not even an explicit nil
### GetFirstCases

`func (o *GetSetup200ResponseSteps) GetFirstCases() time.Time`

GetFirstCases returns the FirstCases field if non-nil, zero value otherwise.

### GetFirstCasesOk

`func (o *GetSetup200ResponseSteps) GetFirstCasesOk() (*time.Time, bool)`

GetFirstCasesOk returns a tuple with the FirstCases field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFirstCases

`func (o *GetSetup200ResponseSteps) SetFirstCases(v time.Time)`

SetFirstCases sets FirstCases field to given value.

### HasFirstCases

`func (o *GetSetup200ResponseSteps) HasFirstCases() bool`

HasFirstCases returns a boolean if a field has been set.

### SetFirstCasesNil

`func (o *GetSetup200ResponseSteps) SetFirstCasesNil(b bool)`

 SetFirstCasesNil sets the value for FirstCases to be an explicit nil

### UnsetFirstCases
`func (o *GetSetup200ResponseSteps) UnsetFirstCases()`

UnsetFirstCases ensures that no value is present for FirstCases, not even an explicit nil
### GetFirstScorer

`func (o *GetSetup200ResponseSteps) GetFirstScorer() time.Time`

GetFirstScorer returns the FirstScorer field if non-nil, zero value otherwise.

### GetFirstScorerOk

`func (o *GetSetup200ResponseSteps) GetFirstScorerOk() (*time.Time, bool)`

GetFirstScorerOk returns a tuple with the FirstScorer field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFirstScorer

`func (o *GetSetup200ResponseSteps) SetFirstScorer(v time.Time)`

SetFirstScorer sets FirstScorer field to given value.

### HasFirstScorer

`func (o *GetSetup200ResponseSteps) HasFirstScorer() bool`

HasFirstScorer returns a boolean if a field has been set.

### SetFirstScorerNil

`func (o *GetSetup200ResponseSteps) SetFirstScorerNil(b bool)`

 SetFirstScorerNil sets the value for FirstScorer to be an explicit nil

### UnsetFirstScorer
`func (o *GetSetup200ResponseSteps) UnsetFirstScorer()`

UnsetFirstScorer ensures that no value is present for FirstScorer, not even an explicit nil
### GetFirstEvaluation

`func (o *GetSetup200ResponseSteps) GetFirstEvaluation() time.Time`

GetFirstEvaluation returns the FirstEvaluation field if non-nil, zero value otherwise.

### GetFirstEvaluationOk

`func (o *GetSetup200ResponseSteps) GetFirstEvaluationOk() (*time.Time, bool)`

GetFirstEvaluationOk returns a tuple with the FirstEvaluation field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFirstEvaluation

`func (o *GetSetup200ResponseSteps) SetFirstEvaluation(v time.Time)`

SetFirstEvaluation sets FirstEvaluation field to given value.

### HasFirstEvaluation

`func (o *GetSetup200ResponseSteps) HasFirstEvaluation() bool`

HasFirstEvaluation returns a boolean if a field has been set.

### SetFirstEvaluationNil

`func (o *GetSetup200ResponseSteps) SetFirstEvaluationNil(b bool)`

 SetFirstEvaluationNil sets the value for FirstEvaluation to be an explicit nil

### UnsetFirstEvaluation
`func (o *GetSetup200ResponseSteps) UnsetFirstEvaluation()`

UnsetFirstEvaluation ensures that no value is present for FirstEvaluation, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


