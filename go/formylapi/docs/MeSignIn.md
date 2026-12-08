# MeSignIn

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Prefix** | **string** | &#x60;fmlu_&#x60; and the token&#39;s first 4 characters. | 
**ExpiresAt** | **time.Time** | 90 days after the sign-in; it ends sooner after 30 days unused. | 

## Methods

### NewMeSignIn

`func NewMeSignIn(id string, prefix string, expiresAt time.Time, ) *MeSignIn`

NewMeSignIn instantiates a new MeSignIn object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMeSignInWithDefaults

`func NewMeSignInWithDefaults() *MeSignIn`

NewMeSignInWithDefaults instantiates a new MeSignIn object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *MeSignIn) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *MeSignIn) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *MeSignIn) SetId(v string)`

SetId sets Id field to given value.


### GetPrefix

`func (o *MeSignIn) GetPrefix() string`

GetPrefix returns the Prefix field if non-nil, zero value otherwise.

### GetPrefixOk

`func (o *MeSignIn) GetPrefixOk() (*string, bool)`

GetPrefixOk returns a tuple with the Prefix field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrefix

`func (o *MeSignIn) SetPrefix(v string)`

SetPrefix sets Prefix field to given value.


### GetExpiresAt

`func (o *MeSignIn) GetExpiresAt() time.Time`

GetExpiresAt returns the ExpiresAt field if non-nil, zero value otherwise.

### GetExpiresAtOk

`func (o *MeSignIn) GetExpiresAtOk() (*time.Time, bool)`

GetExpiresAtOk returns a tuple with the ExpiresAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetExpiresAt

`func (o *MeSignIn) SetExpiresAt(v time.Time)`

SetExpiresAt sets ExpiresAt field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


