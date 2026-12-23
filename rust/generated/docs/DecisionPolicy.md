# DecisionPolicy

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**sha256** | Option<**String**> | The SHA-256 of the policy as applied (`parsed`), or of its error, lowercase hex; null with no policy file. | 
**parsed** | Option<**std::collections::HashMap<String, serde_json::Value>**> | The policy as applied, parsed (in the GitHub Action, the base commit's limits and mode with the pull request's exceptions); null with no policy file, or an error. | 
**error** | Option<**std::collections::HashMap<String, serde_json::Value>**> | The policy file's error (`message`, `path`, `line`); null when it had none. | 
**files** | [**Vec<models::DecisionPolicyFile>**](DecisionPolicyFile.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


