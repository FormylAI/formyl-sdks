# PairingMade

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Pairing** | [**Pairing**](Pairing.md) |  | 
**Made** | **bool** | Whether this request made it (201); false for the one made before (200). | 

## Methods

### NewPairingMade

`func NewPairingMade(pairing Pairing, made bool, ) *PairingMade`

NewPairingMade instantiates a new PairingMade object
This constructor will assign default values to properties that have it defined,
and makes sure properties required by API are set, but the set of arguments
will change when the set of required properties is changed

### NewPairingMadeWithDefaults

`func NewPairingMadeWithDefaults() *PairingMade`

NewPairingMadeWithDefaults instantiates a new PairingMade object
This constructor will only assign default values to properties that have it defined,
but it doesn't guarantee that properties required by API are set

### GetPairing

`func (o *PairingMade) GetPairing() Pairing`

GetPairing returns the Pairing field if non-nil, zero value otherwise.

### GetPairingOk

`func (o *PairingMade) GetPairingOk() (*Pairing, bool)`

GetPairingOk returns a tuple with the Pairing field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetPairing

`func (o *PairingMade) SetPairing(v Pairing)`

SetPairing sets Pairing field to given value.


### GetMade

`func (o *PairingMade) GetMade() bool`

GetMade returns the Made field if non-nil, zero value otherwise.

### GetMadeOk

`func (o *PairingMade) GetMadeOk() (*bool, bool)`

GetMadeOk returns a tuple with the Made field if it's non-nil, zero value otherwise
and a boolean to check if the value has been set.

### SetMade

`func (o *PairingMade) SetMade(v bool)`

SetMade sets Made field to given value.



[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


