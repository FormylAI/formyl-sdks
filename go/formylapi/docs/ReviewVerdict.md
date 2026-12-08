# ReviewVerdict

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ItemId** | **string** |  | 
**Value** | [**ReviewVerdictValue**](ReviewVerdictValue.md) |  | 
**Reason** | **NullableString** |  | 
**Made** | **bool** | Whether this request recorded it; false for the same verdict again. | 
**Progress** | [**ReviewProgress**](ReviewProgress.md) |  | 

## Methods

### NewReviewVerdict

`func NewReviewVerdict(itemId string, value ReviewVerdictValue, reason NullableString, made bool, progress ReviewProgress, ) *ReviewVerdict`

NewReviewVerdict instantiates a new ReviewVerdict object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewVerdictWithDefaults

`func NewReviewVerdictWithDefaults() *ReviewVerdict`

NewReviewVerdictWithDefaults instantiates a new ReviewVerdict object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetItemId

`func (o *ReviewVerdict) GetItemId() string`

GetItemId returns the ItemId field if non-nil, zero value otherwise.

### GetItemIdOk

`func (o *ReviewVerdict) GetItemIdOk() (*string, bool)`

GetItemIdOk returns a tuple with the ItemId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetItemId

`func (o *ReviewVerdict) SetItemId(v string)`

SetItemId sets ItemId field to given value.


### GetValue

`func (o *ReviewVerdict) GetValue() ReviewVerdictValue`

GetValue returns the Value field if non-nil, zero value otherwise.

### GetValueOk

`func (o *ReviewVerdict) GetValueOk() (*ReviewVerdictValue, bool)`

GetValueOk returns a tuple with the Value field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetValue

`func (o *ReviewVerdict) SetValue(v ReviewVerdictValue)`

SetValue sets Value field to given value.


### GetReason

`func (o *ReviewVerdict) GetReason() string`

GetReason returns the Reason field if non-nil, zero value otherwise.

### GetReasonOk

`func (o *ReviewVerdict) GetReasonOk() (*string, bool)`

GetReasonOk returns a tuple with the Reason field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReason

`func (o *ReviewVerdict) SetReason(v string)`

SetReason sets Reason field to given value.


### SetReasonNil

`func (o *ReviewVerdict) SetReasonNil(b bool)`

 SetReasonNil sets the value for Reason to be an explicit nil

### UnsetReason
`func (o *ReviewVerdict) UnsetReason()`

UnsetReason ensures that no value is present for Reason, not even an explicit nil
### GetMade

`func (o *ReviewVerdict) GetMade() bool`

GetMade returns the Made field if non-nil, zero value otherwise.

### GetMadeOk

`func (o *ReviewVerdict) GetMadeOk() (*bool, bool)`

GetMadeOk returns a tuple with the Made field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMade

`func (o *ReviewVerdict) SetMade(v bool)`

SetMade sets Made field to given value.


### GetProgress

`func (o *ReviewVerdict) GetProgress() ReviewProgress`

GetProgress returns the Progress field if non-nil, zero value otherwise.

### GetProgressOk

`func (o *ReviewVerdict) GetProgressOk() (*ReviewProgress, bool)`

GetProgressOk returns a tuple with the Progress field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProgress

`func (o *ReviewVerdict) SetProgress(v ReviewProgress)`

SetProgress sets Progress field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


