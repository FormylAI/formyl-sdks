# Formyl.Model.CreateRunRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Dataset** | **string** | The dataset&#39;s name or id. | 
**VarVersion** | **long** | The version&#39;s number. | 
**Name** | **string** |  | 
**Source** | **NewRunSource** |  | 
**Project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] 
**Trials** | **long** | How many times each case is run. At most 100 (422 &#x60;too_many_trials&#x60;). | [optional] [default to 1]
**Scorers** | **List&lt;Guid&gt;** | The project&#39;s scorers the run is scored by, at most 100 (422 &#x60;too_many_scorers&#x60;), no two of one name (422 &#x60;duplicate_scorer_name&#x60;), so a scorer&#39;s name is never ambiguous within the run, none archived (422 &#x60;scorer_archived&#x60;; 1.14.0), and none pairwise (value type &#x60;preference&#x60;, 422 &#x60;pairwise_scorer&#x60;; 1.19.0: a pairwise scorer judges a pairing of two runs, &#x60;createPairing&#x60;). | [optional] 
**Metadata** | **Dictionary&lt;string, Object&gt;** | The model and anything else the team sends. At most 64 KiB as JSON text (413 &#x60;metadata_too_large&#x60;). | [optional] 
**Git** | [**CreateRunRequestGit**](CreateRunRequestGit.md) |  | [optional] 
**PromptVersion** | **string** | 1.24.0. The ID of the prompt version the run&#39;s agent used (a fetch&#39;s &#x60;id&#x60;, getPrompt), one of the project&#39;s prompts&#39; versions: another project&#39;s, another workspace&#39;s, a deleted prompt&#39;s, or anything that isn&#39;t a version&#39;s ID is 422 &#x60;unknown_prompt_version&#x60;. The run answers it as &#x60;promptVersionId&#x60;, and its prompt can&#39;t be deleted while the run names it (deletePrompt&#39;s 409). | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

