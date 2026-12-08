# ApiKey

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **string** |  | 
**Name** | **string** |  | 
**Prefix** | **string** | &#x60;fml_&lt;public id&gt;_&lt;first 4 of the secret&gt;&#x60;, to tell keys apart. | 
**Scopes** | [**[]Scope**](Scope.md) |  | 
**ProjectId** | **NullableString** |  | 
**CreatedBy** | **NullableString** |  | 
**CreatedByRole** | Pointer to **NullableString** | 1.12.0. The role of whoever made the key, when it was made (for a key made by a key, that key&#39;s). An &#x60;admin&#x60; key an owner made may change prices. Null for keys made before 1.12.0. | [optional] 
**CreatedAt** | **time.Time** |  | 
**LastUsedAt** | **NullableTime** |  | 
**RevokedAt** | **NullableTime** |  | 
**CreatedBySignIn** | Pointer to [**NullableApiKeyCreatedBySignIn**](ApiKeyCreatedBySignIn.md) |  | [optional] 

## Methods

### NewApiKey

`func NewApiKey(id string, name string, prefix string, scopes []Scope, projectId NullableString, createdBy NullableString, createdAt time.Time, lastUsedAt NullableTime, revokedAt NullableTime, ) *ApiKey`

NewApiKey instantiates a new ApiKey object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewApiKeyWithDefaults

`func NewApiKeyWithDefaults() *ApiKey`

NewApiKeyWithDefaults instantiates a new ApiKey object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetId

`func (o *ApiKey) GetId() string`

GetId returns the Id field if non-nil, zero value otherwise.

### GetIdOk

`func (o *ApiKey) GetIdOk() (*string, bool)`

GetIdOk returns a tuple with the Id field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetId

`func (o *ApiKey) SetId(v string)`

SetId sets Id field to given value.


### GetName

`func (o *ApiKey) GetName() string`

GetName returns the Name field if non-nil, zero value otherwise.

### GetNameOk

`func (o *ApiKey) GetNameOk() (*string, bool)`

GetNameOk returns a tuple with the Name field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetName

`func (o *ApiKey) SetName(v string)`

SetName sets Name field to given value.


### GetPrefix

`func (o *ApiKey) GetPrefix() string`

GetPrefix returns the Prefix field if non-nil, zero value otherwise.

### GetPrefixOk

`func (o *ApiKey) GetPrefixOk() (*string, bool)`

GetPrefixOk returns a tuple with the Prefix field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPrefix

`func (o *ApiKey) SetPrefix(v string)`

SetPrefix sets Prefix field to given value.


### GetScopes

`func (o *ApiKey) GetScopes() []Scope`

GetScopes returns the Scopes field if non-nil, zero value otherwise.

### GetScopesOk

`func (o *ApiKey) GetScopesOk() (*[]Scope, bool)`

GetScopesOk returns a tuple with the Scopes field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetScopes

`func (o *ApiKey) SetScopes(v []Scope)`

SetScopes sets Scopes field to given value.


### GetProjectId

`func (o *ApiKey) GetProjectId() string`

GetProjectId returns the ProjectId field if non-nil, zero value otherwise.

### GetProjectIdOk

`func (o *ApiKey) GetProjectIdOk() (*string, bool)`

GetProjectIdOk returns a tuple with the ProjectId field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetProjectId

`func (o *ApiKey) SetProjectId(v string)`

SetProjectId sets ProjectId field to given value.


### SetProjectIdNil

`func (o *ApiKey) SetProjectIdNil(b bool)`

 SetProjectIdNil sets the value for ProjectId to be an explicit nil

### UnsetProjectId
`func (o *ApiKey) UnsetProjectId()`

UnsetProjectId ensures that no value is present for ProjectId, not even an explicit nil
### GetCreatedBy

`func (o *ApiKey) GetCreatedBy() string`

GetCreatedBy returns the CreatedBy field if non-nil, zero value otherwise.

### GetCreatedByOk

`func (o *ApiKey) GetCreatedByOk() (*string, bool)`

GetCreatedByOk returns a tuple with the CreatedBy field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedBy

`func (o *ApiKey) SetCreatedBy(v string)`

SetCreatedBy sets CreatedBy field to given value.


### SetCreatedByNil

`func (o *ApiKey) SetCreatedByNil(b bool)`

 SetCreatedByNil sets the value for CreatedBy to be an explicit nil

### UnsetCreatedBy
`func (o *ApiKey) UnsetCreatedBy()`

UnsetCreatedBy ensures that no value is present for CreatedBy, not even an explicit nil
### GetCreatedByRole

`func (o *ApiKey) GetCreatedByRole() string`

GetCreatedByRole returns the CreatedByRole field if non-nil, zero value otherwise.

### GetCreatedByRoleOk

`func (o *ApiKey) GetCreatedByRoleOk() (*string, bool)`

GetCreatedByRoleOk returns a tuple with the CreatedByRole field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedByRole

`func (o *ApiKey) SetCreatedByRole(v string)`

SetCreatedByRole sets CreatedByRole field to given value.

### HasCreatedByRole

`func (o *ApiKey) HasCreatedByRole() bool`

HasCreatedByRole returns a boolean if a field has been set.

### SetCreatedByRoleNil

`func (o *ApiKey) SetCreatedByRoleNil(b bool)`

 SetCreatedByRoleNil sets the value for CreatedByRole to be an explicit nil

### UnsetCreatedByRole
`func (o *ApiKey) UnsetCreatedByRole()`

UnsetCreatedByRole ensures that no value is present for CreatedByRole, not even an explicit nil
### GetCreatedAt

`func (o *ApiKey) GetCreatedAt() time.Time`

GetCreatedAt returns the CreatedAt field if non-nil, zero value otherwise.

### GetCreatedAtOk

`func (o *ApiKey) GetCreatedAtOk() (*time.Time, bool)`

GetCreatedAtOk returns a tuple with the CreatedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedAt

`func (o *ApiKey) SetCreatedAt(v time.Time)`

SetCreatedAt sets CreatedAt field to given value.


### GetLastUsedAt

`func (o *ApiKey) GetLastUsedAt() time.Time`

GetLastUsedAt returns the LastUsedAt field if non-nil, zero value otherwise.

### GetLastUsedAtOk

`func (o *ApiKey) GetLastUsedAtOk() (*time.Time, bool)`

GetLastUsedAtOk returns a tuple with the LastUsedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetLastUsedAt

`func (o *ApiKey) SetLastUsedAt(v time.Time)`

SetLastUsedAt sets LastUsedAt field to given value.


### SetLastUsedAtNil

`func (o *ApiKey) SetLastUsedAtNil(b bool)`

 SetLastUsedAtNil sets the value for LastUsedAt to be an explicit nil

### UnsetLastUsedAt
`func (o *ApiKey) UnsetLastUsedAt()`

UnsetLastUsedAt ensures that no value is present for LastUsedAt, not even an explicit nil
### GetRevokedAt

`func (o *ApiKey) GetRevokedAt() time.Time`

GetRevokedAt returns the RevokedAt field if non-nil, zero value otherwise.

### GetRevokedAtOk

`func (o *ApiKey) GetRevokedAtOk() (*time.Time, bool)`

GetRevokedAtOk returns a tuple with the RevokedAt field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetRevokedAt

`func (o *ApiKey) SetRevokedAt(v time.Time)`

SetRevokedAt sets RevokedAt field to given value.


### SetRevokedAtNil

`func (o *ApiKey) SetRevokedAtNil(b bool)`

 SetRevokedAtNil sets the value for RevokedAt to be an explicit nil

### UnsetRevokedAt
`func (o *ApiKey) UnsetRevokedAt()`

UnsetRevokedAt ensures that no value is present for RevokedAt, not even an explicit nil
### GetCreatedBySignIn

`func (o *ApiKey) GetCreatedBySignIn() ApiKeyCreatedBySignIn`

GetCreatedBySignIn returns the CreatedBySignIn field if non-nil, zero value otherwise.

### GetCreatedBySignInOk

`func (o *ApiKey) GetCreatedBySignInOk() (*ApiKeyCreatedBySignIn, bool)`

GetCreatedBySignInOk returns a tuple with the CreatedBySignIn field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetCreatedBySignIn

`func (o *ApiKey) SetCreatedBySignIn(v ApiKeyCreatedBySignIn)`

SetCreatedBySignIn sets CreatedBySignIn field to given value.

### HasCreatedBySignIn

`func (o *ApiKey) HasCreatedBySignIn() bool`

HasCreatedBySignIn returns a boolean if a field has been set.

### SetCreatedBySignInNil

`func (o *ApiKey) SetCreatedBySignInNil(b bool)`

 SetCreatedBySignInNil sets the value for CreatedBySignIn to be an explicit nil

### UnsetCreatedBySignIn
`func (o *ApiKey) UnsetCreatedBySignIn()`

UnsetCreatedBySignIn ensures that no value is present for CreatedBySignIn, not even an explicit nil

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


