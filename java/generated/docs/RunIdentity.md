

# RunIdentity

1.64.0. A run as it was when a decision was recorded, filled in by the api: its name, git commit and branch, dataset version, and scorers.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**git** | [**RunGit**](RunGit.md) |  |  |
|**dataset** | [**RunDataset**](RunDataset.md) |  |  |
|**scorers** | [**List&lt;RunIdentityScorersInner&gt;**](RunIdentityScorersInner.md) |  |  |



