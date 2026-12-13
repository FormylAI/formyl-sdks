# DeletionSteps

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Files** | [**DeletionStep**](DeletionStep.md) |  | 
**Hot** | [**DeletionStep**](DeletionStep.md) |  | 
**Billing** | Pointer to [**DeletionStep**](DeletionStep.md) |  | [optional] 
**Records** | [**DeletionStep**](DeletionStep.md) |  | 
**Clerk** | Pointer to [**DeletionStep**](DeletionStep.md) |  | [optional] 
**Analytics** | Pointer to [**DeletionStep**](DeletionStep.md) |  | [optional] 

## Methods

### NewDeletionSteps

`func NewDeletionSteps(files DeletionStep, hot DeletionStep, records DeletionStep, ) *DeletionSteps`

NewDeletionSteps instantiates a new DeletionSteps object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewDeletionStepsWithDefaults

`func NewDeletionStepsWithDefaults() *DeletionSteps`

NewDeletionStepsWithDefaults instantiates a new DeletionSteps object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetFiles

`func (o *DeletionSteps) GetFiles() DeletionStep`

GetFiles returns the Files field if non-nil, zero value otherwise.

### GetFilesOk

`func (o *DeletionSteps) GetFilesOk() (*DeletionStep, bool)`

GetFilesOk returns a tuple with the Files field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetFiles

`func (o *DeletionSteps) SetFiles(v DeletionStep)`

SetFiles sets Files field to given value.


### GetHot

`func (o *DeletionSteps) GetHot() DeletionStep`

GetHot returns the Hot field if non-nil, zero value otherwise.

### GetHotOk

`func (o *DeletionSteps) GetHotOk() (*DeletionStep, bool)`

GetHotOk returns a tuple with the Hot field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetHot

`func (o *DeletionSteps) SetHot(v DeletionStep)`

SetHot sets Hot field to given value.


### GetBilling

`func (o *DeletionSteps) GetBilling() DeletionStep`

GetBilling returns the Billing field if non-nil, zero value otherwise.

### GetBillingOk

`func (o *DeletionSteps) GetBillingOk() (*DeletionStep, bool)`

GetBillingOk returns a tuple with the Billing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBilling

`func (o *DeletionSteps) SetBilling(v DeletionStep)`

SetBilling sets Billing field to given value.

### HasBilling

`func (o *DeletionSteps) HasBilling() bool`

HasBilling returns a boolean if a field has been set.

### GetRecords

`func (o *DeletionSteps) GetRecords() DeletionStep`

GetRecords returns the Records field if non-nil, zero value otherwise.

### GetRecordsOk

`func (o *DeletionSteps) GetRecordsOk() (*DeletionStep, bool)`

GetRecordsOk returns a tuple with the Records field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRecords

`func (o *DeletionSteps) SetRecords(v DeletionStep)`

SetRecords sets Records field to given value.


### GetClerk

`func (o *DeletionSteps) GetClerk() DeletionStep`

GetClerk returns the Clerk field if non-nil, zero value otherwise.

### GetClerkOk

`func (o *DeletionSteps) GetClerkOk() (*DeletionStep, bool)`

GetClerkOk returns a tuple with the Clerk field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetClerk

`func (o *DeletionSteps) SetClerk(v DeletionStep)`

SetClerk sets Clerk field to given value.

### HasClerk

`func (o *DeletionSteps) HasClerk() bool`

HasClerk returns a boolean if a field has been set.

### GetAnalytics

`func (o *DeletionSteps) GetAnalytics() DeletionStep`

GetAnalytics returns the Analytics field if non-nil, zero value otherwise.

### GetAnalyticsOk

`func (o *DeletionSteps) GetAnalyticsOk() (*DeletionStep, bool)`

GetAnalyticsOk returns a tuple with the Analytics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAnalytics

`func (o *DeletionSteps) SetAnalytics(v DeletionStep)`

SetAnalytics sets Analytics field to given value.

### HasAnalytics

`func (o *DeletionSteps) HasAnalytics() bool`

HasAnalytics returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


