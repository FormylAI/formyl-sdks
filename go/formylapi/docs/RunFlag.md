# RunFlag

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Kind** | **string** | What was seen, a documented string, not an enum (a later kind can&#39;t break a client). &#x60;duration_drift&#x60;: an output&#39;s duration (finishedAt minus startedAt) trends with its start time, Spearman&#39;s ρ with average ranks over the completed outputs with a real duration (finishedAt after startedAt; the zero-duration ones, such as lines stamped by &#x60;formyl upload&#x60; or outputs of a cancelled run, are left out of ρ and of the count), at least 20 of them, |ρ| ≥ 0.5 and two-sided p &lt; 0.01 (the t-approximation with n − 2 degrees of freedom, as scipy.stats.spearmanr). &#x60;trials_overlapped&#x60;: in at least one case, two trials&#39; [startedAt, finishedAt) intervals overlap. &#x60;timing_not_recorded&#x60;: every completed output finished when it started (what &#x60;formyl upload&#x60; writes for a line without times; an agent that answers in under a millisecond on every output reads the same), so drift and overlap can&#39;t be checked; such a run has no other flag. | 
**Message** | **string** | One sentence api writes, for a client to print as is, e.g. \&quot;Trials of the same case ran at the same time in 12 cases, so they may have competed for the same resources; run with --concurrency 1, or compare as a paired run (--against-cmd), to rule it out.\&quot; | 

## Methods

### NewRunFlag

`func NewRunFlag(kind string, message string, ) *RunFlag`

NewRunFlag instantiates a new RunFlag object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewRunFlagWithDefaults

`func NewRunFlagWithDefaults() *RunFlag`

NewRunFlagWithDefaults instantiates a new RunFlag object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetKind

`func (o *RunFlag) GetKind() string`

GetKind returns the Kind field if non-nil, zero value otherwise.

### GetKindOk

`func (o *RunFlag) GetKindOk() (*string, bool)`

GetKindOk returns a tuple with the Kind field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKind

`func (o *RunFlag) SetKind(v string)`

SetKind sets Kind field to given value.


### GetMessage

`func (o *RunFlag) GetMessage() string`

GetMessage returns the Message field if non-nil, zero value otherwise.

### GetMessageOk

`func (o *RunFlag) GetMessageOk() (*string, bool)`

GetMessageOk returns a tuple with the Message field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMessage

`func (o *RunFlag) SetMessage(v string)`

SetMessage sets Message field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


