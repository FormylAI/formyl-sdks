# CreateCheckoutRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ReturnPath** | Pointer to **string** | The console path Stripe sends the browser back to, in place of &#x60;/workspace/billing&#x60;: it starts with &#x60;/&#x60; and not &#x60;//&#x60;, with no scheme, backslash or control character. Anything else is 400 &#x60;invalid_request&#x60;. | [optional] 

## Methods

### NewCreateCheckoutRequest

`func NewCreateCheckoutRequest() *CreateCheckoutRequest`

NewCreateCheckoutRequest instantiates a new CreateCheckoutRequest object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewCreateCheckoutRequestWithDefaults

`func NewCreateCheckoutRequestWithDefaults() *CreateCheckoutRequest`

NewCreateCheckoutRequestWithDefaults instantiates a new CreateCheckoutRequest object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetReturnPath

`func (o *CreateCheckoutRequest) GetReturnPath() string`

GetReturnPath returns the ReturnPath field if non-nil, zero value otherwise.

### GetReturnPathOk

`func (o *CreateCheckoutRequest) GetReturnPathOk() (*string, bool)`

GetReturnPathOk returns a tuple with the ReturnPath field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetReturnPath

`func (o *CreateCheckoutRequest) SetReturnPath(v string)`

SetReturnPath sets ReturnPath field to given value.

### HasReturnPath

`func (o *CreateCheckoutRequest) HasReturnPath() bool`

HasReturnPath returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


