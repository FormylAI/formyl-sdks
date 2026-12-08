# RepricingListing

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**truncated** | **bool** | More repricings than the answer holds (200, pending first). |
**builtin_pending** | **int** | 1.30.0. The workspace&#39;s &#x60;builtin&#x60; repricings pending, which aren&#39;t listed: a client showing the list may read it again until none is, so one that finishes having changed spans shows. 0 for a key limited to a project. Absent from an older api. | [optional]
**repricings** | [**\Formyl\Model\Repricing[]**](Repricing.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
