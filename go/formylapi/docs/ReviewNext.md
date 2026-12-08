# ReviewNext

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Item** | [**NullableReviewItem**](ReviewItem.md) |  | 
**Progress** | [**ReviewProgress**](ReviewProgress.md) |  | 

## Methods

### NewReviewNext

`func NewReviewNext(item NullableReviewItem, progress ReviewProgress, ) *ReviewNext`

NewReviewNext instantiates a new ReviewNext object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewReviewNextWithDefaults

`func NewReviewNextWithDefaults() *ReviewNext`

NewReviewNextWithDefaults instantiates a new ReviewNext object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetItem

`func (o *ReviewNext) GetItem() ReviewItem`

GetItem returns the Item field if non-nil, zero value otherwise.

### GetItemOk

`func (o *ReviewNext) GetItemOk() (*ReviewItem, bool)`

GetItemOk returns a tuple with the Item field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetItem

`func (o *ReviewNext) SetItem(v ReviewItem)`

SetItem sets Item field to given value.


### SetItemNil

`func (o *ReviewNext) SetItemNil(b bool)`

 SetItemNil sets the value for Item to be an explicit nil

### UnsetItem
`func (o *ReviewNext) UnsetItem()`

UnsetItem ensures that no value is present for Item, not even an explicit nil
### GetProgress

`func (o *ReviewNext) GetProgress() ReviewProgress`

GetProgress returns the Progress field if non-nil, zero value otherwise.

### GetProgressOk

`func (o *ReviewNext) GetProgressOk() (*ReviewProgress, bool)`

GetProgressOk returns a tuple with the Progress field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProgress

`func (o *ReviewNext) SetProgress(v ReviewProgress)`

SetProgress sets Progress field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


