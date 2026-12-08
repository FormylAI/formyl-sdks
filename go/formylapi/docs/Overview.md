# Overview

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Bucket** | **string** |  | 
**Totals** | Pointer to [**OverviewTotals**](OverviewTotals.md) |  | [optional] 
**Buckets** | [**[]OverviewBucketsInner**](OverviewBucketsInner.md) | The buckets that have traces, oldest first. | 
**ByModel** | [**[]OverviewByModelInner**](OverviewByModelInner.md) |  | 
**ByTool** | [**[]OverviewByToolInner**](OverviewByToolInner.md) |  | 
**Ingest** | **map[string]int64** | Ingest&#39;s refusals and cuts per reason (rate_limited, ceiling, trace_cap, attr_cut, too_large, bad_request, workspace_deleting). | 

## Methods

### NewOverview

`func NewOverview(bucket string, buckets []OverviewBucketsInner, byModel []OverviewByModelInner, byTool []OverviewByToolInner, ingest map[string]int64, ) *Overview`

NewOverview instantiates a new Overview object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewOverviewWithDefaults

`func NewOverviewWithDefaults() *Overview`

NewOverviewWithDefaults instantiates a new Overview object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetBucket

`func (o *Overview) GetBucket() string`

GetBucket returns the Bucket field if non-nil, zero value otherwise.

### GetBucketOk

`func (o *Overview) GetBucketOk() (*string, bool)`

GetBucketOk returns a tuple with the Bucket field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBucket

`func (o *Overview) SetBucket(v string)`

SetBucket sets Bucket field to given value.


### GetTotals

`func (o *Overview) GetTotals() OverviewTotals`

GetTotals returns the Totals field if non-nil, zero value otherwise.

### GetTotalsOk

`func (o *Overview) GetTotalsOk() (*OverviewTotals, bool)`

GetTotalsOk returns a tuple with the Totals field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetTotals

`func (o *Overview) SetTotals(v OverviewTotals)`

SetTotals sets Totals field to given value.

### HasTotals

`func (o *Overview) HasTotals() bool`

HasTotals returns a boolean if a field has been set.

### GetBuckets

`func (o *Overview) GetBuckets() []OverviewBucketsInner`

GetBuckets returns the Buckets field if non-nil, zero value otherwise.

### GetBucketsOk

`func (o *Overview) GetBucketsOk() (*[]OverviewBucketsInner, bool)`

GetBucketsOk returns a tuple with the Buckets field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetBuckets

`func (o *Overview) SetBuckets(v []OverviewBucketsInner)`

SetBuckets sets Buckets field to given value.


### GetByModel

`func (o *Overview) GetByModel() []OverviewByModelInner`

GetByModel returns the ByModel field if non-nil, zero value otherwise.

### GetByModelOk

`func (o *Overview) GetByModelOk() (*[]OverviewByModelInner, bool)`

GetByModelOk returns a tuple with the ByModel field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetByModel

`func (o *Overview) SetByModel(v []OverviewByModelInner)`

SetByModel sets ByModel field to given value.


### GetByTool

`func (o *Overview) GetByTool() []OverviewByToolInner`

GetByTool returns the ByTool field if non-nil, zero value otherwise.

### GetByToolOk

`func (o *Overview) GetByToolOk() (*[]OverviewByToolInner, bool)`

GetByToolOk returns a tuple with the ByTool field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetByTool

`func (o *Overview) SetByTool(v []OverviewByToolInner)`

SetByTool sets ByTool field to given value.


### GetIngest

`func (o *Overview) GetIngest() map[string]int64`

GetIngest returns the Ingest field if non-nil, zero value otherwise.

### GetIngestOk

`func (o *Overview) GetIngestOk() (*map[string]int64, bool)`

GetIngestOk returns a tuple with the Ingest field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetIngest

`func (o *Overview) SetIngest(v map[string]int64)`

SetIngest sets Ingest field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


