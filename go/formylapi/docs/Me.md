# Me

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Workspace** | [**MeWorkspace**](MeWorkspace.md) |  | 
**Role** | [**Role**](Role.md) |  | 
**UserId** | **NullableString** | The Clerk user, for a session; null for an API key. | 
**Key** | Pointer to [**MeKey**](MeKey.md) |  | [optional] 
**SignIn** | Pointer to [**MeSignIn**](MeSignIn.md) |  | [optional] 
**Analytics** | Pointer to **bool** | 1.43.0. For a session: whether the console sends its page views and events to formyl&#39;s product analytics (PostHog), with the Clerk user and the workspace&#39;s public ID and nothing else. False until formyl turns analytics on, and always for a workspace formyl&#39;s own checks use. Absent for an API key and a CLI sign-in. | [optional] 

## Methods

### NewMe

`func NewMe(workspace MeWorkspace, role Role, userId NullableString, ) *Me`

NewMe instantiates a new Me object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewMeWithDefaults

`func NewMeWithDefaults() *Me`

NewMeWithDefaults instantiates a new Me object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetWorkspace

`func (o *Me) GetWorkspace() MeWorkspace`

GetWorkspace returns the Workspace field if non-nil, zero value otherwise.

### GetWorkspaceOk

`func (o *Me) GetWorkspaceOk() (*MeWorkspace, bool)`

GetWorkspaceOk returns a tuple with the Workspace field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetWorkspace

`func (o *Me) SetWorkspace(v MeWorkspace)`

SetWorkspace sets Workspace field to given value.


### GetRole

`func (o *Me) GetRole() Role`

GetRole returns the Role field if non-nil, zero value otherwise.

### GetRoleOk

`func (o *Me) GetRoleOk() (*Role, bool)`

GetRoleOk returns a tuple with the Role field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRole

`func (o *Me) SetRole(v Role)`

SetRole sets Role field to given value.


### GetUserId

`func (o *Me) GetUserId() string`

GetUserId returns the UserId field if non-nil, zero value otherwise.

### GetUserIdOk

`func (o *Me) GetUserIdOk() (*string, bool)`

GetUserIdOk returns a tuple with the UserId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetUserId

`func (o *Me) SetUserId(v string)`

SetUserId sets UserId field to given value.


### SetUserIdNil

`func (o *Me) SetUserIdNil(b bool)`

 SetUserIdNil sets the value for UserId to be an explicit nil

### UnsetUserId
`func (o *Me) UnsetUserId()`

UnsetUserId ensures that no value is present for UserId, not even an explicit nil
### GetKey

`func (o *Me) GetKey() MeKey`

GetKey returns the Key field if non-nil, zero value otherwise.

### GetKeyOk

`func (o *Me) GetKeyOk() (*MeKey, bool)`

GetKeyOk returns a tuple with the Key field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetKey

`func (o *Me) SetKey(v MeKey)`

SetKey sets Key field to given value.

### HasKey

`func (o *Me) HasKey() bool`

HasKey returns a boolean if a field has been set.

### GetSignIn

`func (o *Me) GetSignIn() MeSignIn`

GetSignIn returns the SignIn field if non-nil, zero value otherwise.

### GetSignInOk

`func (o *Me) GetSignInOk() (*MeSignIn, bool)`

GetSignInOk returns a tuple with the SignIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetSignIn

`func (o *Me) SetSignIn(v MeSignIn)`

SetSignIn sets SignIn field to given value.

### HasSignIn

`func (o *Me) HasSignIn() bool`

HasSignIn returns a boolean if a field has been set.

### GetAnalytics

`func (o *Me) GetAnalytics() bool`

GetAnalytics returns the Analytics field if non-nil, zero value otherwise.

### GetAnalyticsOk

`func (o *Me) GetAnalyticsOk() (*bool, bool)`

GetAnalyticsOk returns a tuple with the Analytics field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetAnalytics

`func (o *Me) SetAnalytics(v bool)`

SetAnalytics sets Analytics field to given value.

### HasAnalytics

`func (o *Me) HasAnalytics() bool`

HasAnalytics returns a boolean if a field has been set.


[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


