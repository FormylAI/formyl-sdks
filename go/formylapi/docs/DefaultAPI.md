# \DefaultAPI

All URIs are relative to *https://api.formyl.ai*

Method | HTTP request | Description
------------- | ------------- | -------------
[**AddCases**](DefaultAPI.md#AddCases) | **Post** /v1/datasets/{datasetId}/versions/{version}/cases | Add cases to a draft version, all or none
[**AddCasesFromTraces**](DefaultAPI.md#AddCasesFromTraces) | **Post** /v1/datasets/{datasetId}/versions/{version}/cases/from-traces | Make cases of a draft version from traces
[**AddComputePeriod**](DefaultAPI.md#AddComputePeriod) | **Post** /v1/compute/machines/{machineId}/periods | Add a time a machine ran, or runs from now, with its hourly rate
[**ArchiveReviewQueue**](DefaultAPI.md#ArchiveReviewQueue) | **Post** /v1/review-queues/{queueId}/archive | Archive a review queue
[**ArchiveScorer**](DefaultAPI.md#ArchiveScorer) | **Post** /v1/scorers/{scorerId}/archive | Archive a scorer, so new runs can&#39;t use it
[**CheckProviderKey**](DefaultAPI.md#CheckProviderKey) | **Post** /v1/provider-keys/{providerKeyId}/check | Whether the provider takes the key
[**CompleteOutputs**](DefaultAPI.md#CompleteOutputs) | **Put** /v1/runs/{runId}/outputs | Complete outputs, reserved or not, all or none
[**CreateAcceptance**](DefaultAPI.md#CreateAcceptance) | **Post** /v1/runs/{runId}/acceptances | Record that a result of the run passed without being proven, and why
[**CreateApiKey**](DefaultAPI.md#CreateApiKey) | **Post** /v1/api-keys | Make an API key; the secret is shown once
[**CreateComputeMachine**](DefaultAPI.md#CreateComputeMachine) | **Post** /v1/compute/machines | Add a machine the workspace rents by the hour, with its first running period
[**CreateDataset**](DefaultAPI.md#CreateDataset) | **Post** /v1/datasets | Make a dataset, with version 1, an empty draft
[**CreateDatasetVersion**](DefaultAPI.md#CreateDatasetVersion) | **Post** /v1/datasets/{datasetId}/versions | Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases
[**CreateDecision**](DefaultAPI.md#CreateDecision) | **Post** /v1/runs/{runId}/decisions | Record a check&#39;s decision on the run, with what it was decided on
[**CreateOutputs**](DefaultAPI.md#CreateOutputs) | **Post** /v1/runs/{runId}/outputs | Reserve outputs before running them, so each has an ID
[**CreatePairing**](DefaultAPI.md#CreatePairing) | **Post** /v1/pairings | The pairing of two runs by a pairwise judge, made if there is none, and judged
[**CreatePlaygroundEvaluation**](DefaultAPI.md#CreatePlaygroundEvaluation) | **Post** /v1/playground/evaluations | Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key
[**CreateProject**](DefaultAPI.md#CreateProject) | **Post** /v1/projects | Make a project
[**CreatePromptVersion**](DefaultAPI.md#CreatePromptVersion) | **Post** /v1/prompts/{name}/versions | Make a prompt&#39;s next version, and the prompt with its first
[**CreateProviderKey**](DefaultAPI.md#CreateProviderKey) | **Post** /v1/provider-keys | Save a model key for the workspace&#39;s judges
[**CreateReviewQueue**](DefaultAPI.md#CreateReviewQueue) | **Post** /v1/review-queues | A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none
[**CreateRun**](DefaultAPI.md#CreateRun) | **Post** /v1/runs | Start a run of a dataset version; the version is frozen
[**CreateScorer**](DefaultAPI.md#CreateScorer) | **Post** /v1/scorers | The scorer of a definition, made if the project has none
[**DeleteCase**](DefaultAPI.md#DeleteCase) | **Delete** /v1/datasets/{datasetId}/versions/{version}/cases/{key} | Delete a case from a draft version
[**DeleteComputeMachine**](DefaultAPI.md#DeleteComputeMachine) | **Delete** /v1/compute/machines/{machineId} | Delete a machine; its periods stop applying
[**DeleteComputePeriod**](DefaultAPI.md#DeleteComputePeriod) | **Delete** /v1/compute/machines/{machineId}/periods/{periodId} | Delete a period; its calls are priced as if the machine hadn&#39;t run then
[**DeleteDataset**](DefaultAPI.md#DeleteDataset) | **Delete** /v1/datasets/{datasetId} | Delete a dataset and its cases
[**DeleteMetric**](DefaultAPI.md#DeleteMetric) | **Delete** /v1/projects/{project}/metrics/{name} | Take a metric&#39;s declared direction away
[**DeletePrice**](DefaultAPI.md#DeletePrice) | **Delete** /v1/prices | Stop using the workspace&#39;s own price for a model
[**DeleteProject**](DefaultAPI.md#DeleteProject) | **Delete** /v1/projects/{projectId} | Delete a project and everything in it
[**DeletePrompt**](DefaultAPI.md#DeletePrompt) | **Delete** /v1/prompts/{name} | Delete a prompt, its versions, labels and their record
[**DeleteProviderKey**](DefaultAPI.md#DeleteProviderKey) | **Delete** /v1/provider-keys/{providerKeyId} | Delete a provider key
[**DeleteRun**](DefaultAPI.md#DeleteRun) | **Delete** /v1/runs/{runId} | Delete a run, its outputs and their scores
[**DeleteTrace**](DefaultAPI.md#DeleteTrace) | **Delete** /v1/traces/{traceId} | Delete one trace
[**EstimateComparison**](DefaultAPI.md#EstimateComparison) | **Get** /v1/comparisons/estimate | How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost
[**FinishRun**](DefaultAPI.md#FinishRun) | **Post** /v1/runs/{runId}/finish | Finish a run, finished or failed
[**GetCaseComparison**](DefaultAPI.md#GetCaseComparison) | **Get** /v1/comparisons/cases | One scorer&#39;s cases in a baseline and a candidate run, by how much they changed
[**GetComparison**](DefaultAPI.md#GetComparison) | **Get** /v1/comparisons | Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric
[**GetComputeUsage**](DefaultAPI.md#GetComputeUsage) | **Get** /v1/compute/usage | The workspace&#39;s machines&#39; settled cost by day, idle time apart
[**GetConversation**](DefaultAPI.md#GetConversation) | **Get** /v1/conversations/{conversationId} | One conversation and its traces, oldest first
[**GetDailyTotals**](DefaultAPI.md#GetDailyTotals) | **Get** /v1/projects/{project}/daily-totals | A project&#39;s daily totals, summed by day or by model
[**GetDataset**](DefaultAPI.md#GetDataset) | **Get** /v1/datasets/{datasetId} | One dataset and its versions
[**GetDecision**](DefaultAPI.md#GetDecision) | **Get** /v1/decisions/{decisionId} | One decision record, whole
[**GetDeletion**](DefaultAPI.md#GetDeletion) | **Get** /v1/deletions/{deletionId} | The status of a deletion
[**GetEmailChoices**](DefaultAPI.md#GetEmailChoices) | **Get** /v1/email/choices | The caller&#39;s email choices in the workspace
[**GetMe**](DefaultAPI.md#GetMe) | **Get** /v1/me | The caller&#39;s workspace and role
[**GetMetricCaseComparison**](DefaultAPI.md#GetMetricCaseComparison) | **Get** /v1/comparisons/metric-cases | The cases behind a metric or a share in a baseline and a candidate run, by how much they changed
[**GetOverview**](DefaultAPI.md#GetOverview) | **Get** /v1/overview | Cost and latency over the window
[**GetPairing**](DefaultAPI.md#GetPairing) | **Get** /v1/pairings/{pairingId} | One pairing, with its counts, status and judge cost
[**GetProject**](DefaultAPI.md#GetProject) | **Get** /v1/projects/{projectId} | One project
[**GetPrompt**](DefaultAPI.md#GetPrompt) | **Get** /v1/prompts/{name} | Fetch a prompt&#39;s version by label or number, as an agent does
[**GetPromptRecord**](DefaultAPI.md#GetPromptRecord) | **Get** /v1/prompts/{name}/record | A prompt&#39;s record, its labels and their last 50 moves
[**GetPromptVersion**](DefaultAPI.md#GetPromptVersion) | **Get** /v1/prompts/{name}/versions/{version} | One version of a prompt
[**GetReviewQueue**](DefaultAPI.md#GetReviewQueue) | **Get** /v1/review-queues/{queueId} | One review queue, with its counts
[**GetRun**](DefaultAPI.md#GetRun) | **Get** /v1/runs/{runId} | One run, with how many outputs it has
[**GetSetup**](DefaultAPI.md#GetSetup) | **Get** /v1/setup | How far the workspace&#39;s setup has got
[**GetTrace**](DefaultAPI.md#GetTrace) | **Get** /v1/traces/{traceId} | One trace, its summary and its spans as a tree
[**GetWorkspaceUsage**](DefaultAPI.md#GetWorkspaceUsage) | **Get** /v1/workspace/usage | The workspace&#39;s plan, its limits and its usage
[**ListAcceptances**](DefaultAPI.md#ListAcceptances) | **Get** /v1/runs/{runId}/acceptances | The run&#39;s acceptances, newest first
[**ListApiKeys**](DefaultAPI.md#ListApiKeys) | **Get** /v1/api-keys | The workspace&#39;s API keys, never their secrets
[**ListCaseChanges**](DefaultAPI.md#ListCaseChanges) | **Get** /v1/comparisons/case-changes | Every case&#39;s change and side for one scorer, metric or share, in one light read
[**ListCases**](DefaultAPI.md#ListCases) | **Get** /v1/datasets/{datasetId}/versions/{version}/cases | The version&#39;s cases, by key
[**ListComparableRuns**](DefaultAPI.md#ListComparableRuns) | **Get** /v1/runs/{runId}/comparable | The runs of the run&#39;s dataset, and whether each can be compared with it
[**ListComputeMachines**](DefaultAPI.md#ListComputeMachines) | **Get** /v1/compute/machines | The workspace&#39;s machines rented by the hour, each with its models and latest periods
[**ListComputePeriods**](DefaultAPI.md#ListComputePeriods) | **Get** /v1/compute/machines/{machineId}/periods | A machine&#39;s running periods, newest first
[**ListConversations**](DefaultAPI.md#ListConversations) | **Get** /v1/conversations | The project&#39;s conversations in the window, latest activity first
[**ListDatasets**](DefaultAPI.md#ListDatasets) | **Get** /v1/datasets | The project&#39;s datasets, oldest first, each with its versions
[**ListDecisions**](DefaultAPI.md#ListDecisions) | **Get** /v1/runs/{runId}/decisions | The run&#39;s decision records, newest first
[**ListMetrics**](DefaultAPI.md#ListMetrics) | **Get** /v1/projects/{project}/metrics | A project&#39;s metrics and their directions
[**ListOutputs**](DefaultAPI.md#ListOutputs) | **Get** /v1/runs/{runId}/outputs | The run&#39;s outputs, by case key and trial
[**ListPairings**](DefaultAPI.md#ListPairings) | **Get** /v1/pairings | The project&#39;s pairings, newest first
[**ListPricedModels**](DefaultAPI.md#ListPricedModels) | **Get** /v1/prices/models | The models a call to a provider can be priced by now, built-in and the workspace&#39;s own
[**ListPrices**](DefaultAPI.md#ListPrices) | **Get** /v1/prices | The models a project used lately, each with the price that applies and its source
[**ListProjects**](DefaultAPI.md#ListProjects) | **Get** /v1/projects | The workspace&#39;s projects
[**ListPromptVersions**](DefaultAPI.md#ListPromptVersions) | **Get** /v1/prompts/{name}/versions | A prompt&#39;s versions, newest first
[**ListPrompts**](DefaultAPI.md#ListPrompts) | **Get** /v1/prompts | The project&#39;s prompts by name, each with its newest version and its labels
[**ListProviderKeys**](DefaultAPI.md#ListProviderKeys) | **Get** /v1/provider-keys | The workspace&#39;s provider keys, never the keys themselves
[**ListRepricings**](DefaultAPI.md#ListRepricings) | **Get** /v1/prices/repricings | The workspace&#39;s repricings of its stored spans, pending ones first
[**ListReviewQueues**](DefaultAPI.md#ListReviewQueues) | **Get** /v1/review-queues | The project&#39;s review queues, newest first
[**ListRuns**](DefaultAPI.md#ListRuns) | **Get** /v1/runs | The project&#39;s runs, newest first
[**ListScorers**](DefaultAPI.md#ListScorers) | **Get** /v1/scorers | The project&#39;s scorers, oldest first
[**ListScores**](DefaultAPI.md#ListScores) | **Get** /v1/runs/{runId}/scores | The run&#39;s scores, by case key, trial, scorer and judge trial
[**NextReviewItem**](DefaultAPI.md#NextReviewItem) | **Post** /v1/review-queues/{queueId}/next | The next item to review, claimed for 15 minutes
[**RemovePromptLabel**](DefaultAPI.md#RemovePromptLabel) | **Delete** /v1/prompts/{name}/labels/{label} | Remove a label
[**ReportBuiltinPrice**](DefaultAPI.md#ReportBuiltinPrice) | **Post** /v1/prices/reports | Tell formyl a built-in price is wrong, or missing
[**RevokeApiKey**](DefaultAPI.md#RevokeApiKey) | **Delete** /v1/api-keys/{keyId} | Revoke a key
[**SearchTraces**](DefaultAPI.md#SearchTraces) | **Get** /v1/traces | Search the project&#39;s traces, newest first
[**SetEmailChoice**](DefaultAPI.md#SetEmailChoice) | **Put** /v1/email/choices/{kind} | Turn a kind of email on or off for the caller
[**SetMetric**](DefaultAPI.md#SetMetric) | **Put** /v1/projects/{project}/metrics/{name} | Declare a metric&#39;s direction in a project
[**SetPrice**](DefaultAPI.md#SetPrice) | **Put** /v1/prices | Set the workspace&#39;s own price for a model, from a date
[**SetPromptLabel**](DefaultAPI.md#SetPromptLabel) | **Put** /v1/prompts/{name}/labels/{label} | Point a label at a version
[**SkipReviewItem**](DefaultAPI.md#SkipReviewItem) | **Post** /v1/review-items/{itemId}/skip | Release the item and move it to the back of its queue
[**SubmitVerdict**](DefaultAPI.md#SubmitVerdict) | **Post** /v1/review-items/{itemId}/verdict | The item&#39;s verdict, recorded once
[**UnarchiveScorer**](DefaultAPI.md#UnarchiveScorer) | **Post** /v1/scorers/{scorerId}/unarchive | Unarchive a scorer, so new runs can use it again
[**UpdateComputeMachine**](DefaultAPI.md#UpdateComputeMachine) | **Patch** /v1/compute/machines/{machineId} | Rename a machine, or change the models it serves
[**UpdateComputePeriod**](DefaultAPI.md#UpdateComputePeriod) | **Patch** /v1/compute/machines/{machineId}/periods/{periodId} | Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now
[**UploadScores**](DefaultAPI.md#UploadScores) | **Post** /v1/runs/{runId}/scores | Upload scores of completed outputs, all or none



## AddCases

> AddCases201Response AddCases(ctx, datasetId, version).AddCasesRequest(addCasesRequest).Execute()

Add cases to a draft version, all or none



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	version := int64(789) // int64 | The version's number.
	addCasesRequest := *openapiclient.NewAddCasesRequest([]openapiclient.CaseInput{*openapiclient.NewCaseInput("Key_example", interface{}(123))}) // AddCasesRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.AddCases(context.Background(), datasetId, version).AddCasesRequest(addCasesRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.AddCases``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `AddCases`: AddCases201Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.AddCases`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 
**version** | **int64** | The version&#39;s number. | 

### Other Parameters

Other parameters are passed through a pointer to a apiAddCasesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **addCasesRequest** | [**AddCasesRequest**](AddCasesRequest.md) |  | 

### Return type

[**AddCases201Response**](AddCases201Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## AddCasesFromTraces

> AddCasesFromTraces201Response AddCasesFromTraces(ctx, datasetId, version).AddCasesFromTracesRequest(addCasesFromTracesRequest).Execute()

Make cases of a draft version from traces



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	version := int64(789) // int64 | The version's number.
	addCasesFromTracesRequest := *openapiclient.NewAddCasesFromTracesRequest([]string{"TraceIds_example"}) // AddCasesFromTracesRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.AddCasesFromTraces(context.Background(), datasetId, version).AddCasesFromTracesRequest(addCasesFromTracesRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.AddCasesFromTraces``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `AddCasesFromTraces`: AddCasesFromTraces201Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.AddCasesFromTraces`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 
**version** | **int64** | The version&#39;s number. | 

### Other Parameters

Other parameters are passed through a pointer to a apiAddCasesFromTracesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **addCasesFromTracesRequest** | [**AddCasesFromTracesRequest**](AddCasesFromTracesRequest.md) |  | 

### Return type

[**AddCasesFromTraces201Response**](AddCasesFromTraces201Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## AddComputePeriod

> ComputePeriodChange AddComputePeriod(ctx, machineId).ComputePeriodInput(computePeriodInput).Execute()

Add a time a machine ran, or runs from now, with its hourly rate



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).
	computePeriodInput := *openapiclient.NewComputePeriodInput(time.Now(), float64(123)) // ComputePeriodInput | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.AddComputePeriod(context.Background(), machineId).ComputePeriodInput(computePeriodInput).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.AddComputePeriod``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `AddComputePeriod`: ComputePeriodChange
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.AddComputePeriod`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 

### Other Parameters

Other parameters are passed through a pointer to a apiAddComputePeriodRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **computePeriodInput** | [**ComputePeriodInput**](ComputePeriodInput.md) |  | 

### Return type

[**ComputePeriodChange**](ComputePeriodChange.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ArchiveReviewQueue

> ReviewQueue ArchiveReviewQueue(ctx, queueId).Execute()

Archive a review queue



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	queueId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ArchiveReviewQueue(context.Background(), queueId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ArchiveReviewQueue``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ArchiveReviewQueue`: ReviewQueue
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ArchiveReviewQueue`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**queueId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiArchiveReviewQueueRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ReviewQueue**](ReviewQueue.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ArchiveScorer

> Scorer ArchiveScorer(ctx, scorerId).Execute()

Archive a scorer, so new runs can't use it



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	scorerId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ArchiveScorer(context.Background(), scorerId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ArchiveScorer``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ArchiveScorer`: Scorer
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ArchiveScorer`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**scorerId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiArchiveScorerRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Scorer**](Scorer.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CheckProviderKey

> ProviderKeyCheck CheckProviderKey(ctx, providerKeyId).Execute()

Whether the provider takes the key



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	providerKeyId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CheckProviderKey(context.Background(), providerKeyId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CheckProviderKey``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CheckProviderKey`: ProviderKeyCheck
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CheckProviderKey`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**providerKeyId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCheckProviderKeyRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ProviderKeyCheck**](ProviderKeyCheck.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CompleteOutputs

> CompleteOutputs200Response CompleteOutputs(ctx, runId).IdempotencyKey(idempotencyKey).CompleteOutputsRequest(completeOutputsRequest).Execute()

Complete outputs, reserved or not, all or none



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	idempotencyKey := "idempotencyKey_example" // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
	completeOutputsRequest := *openapiclient.NewCompleteOutputsRequest([]openapiclient.CompletedOutput{*openapiclient.NewCompletedOutput("CaseKey_example", int64(123), "Status_example", time.Now(), time.Now())}) // CompleteOutputsRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CompleteOutputs(context.Background(), runId).IdempotencyKey(idempotencyKey).CompleteOutputsRequest(completeOutputsRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CompleteOutputs``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CompleteOutputs`: CompleteOutputs200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CompleteOutputs`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCompleteOutputsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **idempotencyKey** | **string** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | 
 **completeOutputsRequest** | [**CompleteOutputsRequest**](CompleteOutputsRequest.md) |  | 

### Return type

[**CompleteOutputs200Response**](CompleteOutputs200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateAcceptance

> Acceptance CreateAcceptance(ctx, runId).IdempotencyKey(idempotencyKey).AcceptanceInput(acceptanceInput).Execute()

Record that a result of the run passed without being proven, and why



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	idempotencyKey := "idempotencyKey_example" // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
	acceptanceInput := *openapiclient.NewAcceptanceInput(openapiclient.AcceptanceWhy("accepted"), []openapiclient.AcceptanceFailure{*openapiclient.NewAcceptanceFailure("TODO", "Kind_example", "Text_example")}) // AcceptanceInput | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateAcceptance(context.Background(), runId).IdempotencyKey(idempotencyKey).AcceptanceInput(acceptanceInput).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateAcceptance``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateAcceptance`: Acceptance
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateAcceptance`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCreateAcceptanceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **idempotencyKey** | **string** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | 
 **acceptanceInput** | [**AcceptanceInput**](AcceptanceInput.md) |  | 

### Return type

[**Acceptance**](Acceptance.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateApiKey

> CreateApiKey201Response CreateApiKey(ctx).CreateApiKeyRequest(createApiKeyRequest).Execute()

Make an API key; the secret is shown once



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createApiKeyRequest := *openapiclient.NewCreateApiKeyRequest("Name_example") // CreateApiKeyRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateApiKey(context.Background()).CreateApiKeyRequest(createApiKeyRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateApiKey``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateApiKey`: CreateApiKey201Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateApiKey`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateApiKeyRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createApiKeyRequest** | [**CreateApiKeyRequest**](CreateApiKeyRequest.md) |  | 

### Return type

[**CreateApiKey201Response**](CreateApiKey201Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateComputeMachine

> ComputeMachineChange CreateComputeMachine(ctx).ComputeMachineInput(computeMachineInput).Execute()

Add a machine the workspace rents by the hour, with its first running period



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	computeMachineInput := *openapiclient.NewComputeMachineInput("Name_example", []openapiclient.ComputeModel{*openapiclient.NewComputeModel("Provider_example", "Model_example")}) // ComputeMachineInput | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateComputeMachine(context.Background()).ComputeMachineInput(computeMachineInput).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateComputeMachine``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateComputeMachine`: ComputeMachineChange
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateComputeMachine`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateComputeMachineRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **computeMachineInput** | [**ComputeMachineInput**](ComputeMachineInput.md) |  | 

### Return type

[**ComputeMachineChange**](ComputeMachineChange.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateDataset

> Dataset CreateDataset(ctx).CreateDatasetRequest(createDatasetRequest).Execute()

Make a dataset, with version 1, an empty draft



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createDatasetRequest := *openapiclient.NewCreateDatasetRequest("Name_example") // CreateDatasetRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateDataset(context.Background()).CreateDatasetRequest(createDatasetRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateDataset``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateDataset`: Dataset
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateDataset`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateDatasetRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createDatasetRequest** | [**CreateDatasetRequest**](CreateDatasetRequest.md) |  | 

### Return type

[**Dataset**](Dataset.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateDatasetVersion

> DatasetVersion CreateDatasetVersion(ctx, datasetId).CreateDatasetVersionRequest(createDatasetVersionRequest).Execute()

Make the dataset's next version, a draft, empty or a copy of another version's cases



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	createDatasetVersionRequest := *openapiclient.NewCreateDatasetVersionRequest() // CreateDatasetVersionRequest |  (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateDatasetVersion(context.Background(), datasetId).CreateDatasetVersionRequest(createDatasetVersionRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateDatasetVersion``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateDatasetVersion`: DatasetVersion
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateDatasetVersion`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCreateDatasetVersionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **createDatasetVersionRequest** | [**CreateDatasetVersionRequest**](CreateDatasetVersionRequest.md) |  | 

### Return type

[**DatasetVersion**](DatasetVersion.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateDecision

> DecisionRecordSummary CreateDecision(ctx, runId).IdempotencyKey(idempotencyKey).DecisionRecordInput(decisionRecordInput).Execute()

Record a check's decision on the run, with what it was decided on



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	idempotencyKey := "idempotencyKey_example" // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
	decisionRecordInput := *openapiclient.NewDecisionRecordInput(int64(123), openapiclient.DecisionColour("green"), "Why_example", "TODO", map[string]interface{}{"key": interface{}(123)}, "TODO", "TODO", *openapiclient.NewDecisionPolicy("Sha256_example", map[string]interface{}{"key": interface{}(123)}, map[string]interface{}{"key": interface{}(123)}, []openapiclient.DecisionPolicyFile{*openapiclient.NewDecisionPolicyFile(openapiclient.DecisionPolicyFileRole("base"), "Path_example", "Commit_example", "Sha256_example", "Text_example", "Error_example")}), map[string]interface{}{"key": interface{}(123)}, "TODO", "BaselineRunId_example", *openapiclient.NewDecisionClient("Name_example", "Version_example", "RulesHash_example")) // DecisionRecordInput | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateDecision(context.Background(), runId).IdempotencyKey(idempotencyKey).DecisionRecordInput(decisionRecordInput).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateDecision``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateDecision`: DecisionRecordSummary
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateDecision`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCreateDecisionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **idempotencyKey** | **string** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | 
 **decisionRecordInput** | [**DecisionRecordInput**](DecisionRecordInput.md) |  | 

### Return type

[**DecisionRecordSummary**](DecisionRecordSummary.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateOutputs

> CompleteOutputs200Response CreateOutputs(ctx, runId).CreateOutputsRequest(createOutputsRequest).Execute()

Reserve outputs before running them, so each has an ID



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	createOutputsRequest := *openapiclient.NewCreateOutputsRequest([]openapiclient.OutputPair{*openapiclient.NewOutputPair("CaseKey_example", int64(123))}) // CreateOutputsRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateOutputs(context.Background(), runId).CreateOutputsRequest(createOutputsRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateOutputs``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateOutputs`: CompleteOutputs200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateOutputs`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiCreateOutputsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **createOutputsRequest** | [**CreateOutputsRequest**](CreateOutputsRequest.md) |  | 

### Return type

[**CompleteOutputs200Response**](CompleteOutputs200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreatePairing

> PairingMade CreatePairing(ctx).CreatePairingRequest(createPairingRequest).Execute()

The pairing of two runs by a pairwise judge, made if there is none, and judged



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createPairingRequest := *openapiclient.NewCreatePairingRequest("Baseline_example", "Candidate_example", "Scorer_example") // CreatePairingRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreatePairing(context.Background()).CreatePairingRequest(createPairingRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreatePairing``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreatePairing`: PairingMade
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreatePairing`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreatePairingRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createPairingRequest** | [**CreatePairingRequest**](CreatePairingRequest.md) |  | 

### Return type

[**PairingMade**](PairingMade.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreatePlaygroundEvaluation

> Run CreatePlaygroundEvaluation(ctx).CreatePlaygroundEvaluationRequest(createPlaygroundEvaluationRequest).Execute()

Evaluate a prompt version over a dataset, its outputs generated with the team's own key



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createPlaygroundEvaluationRequest := *openapiclient.NewCreatePlaygroundEvaluationRequest("PromptVersion_example", "ProviderKeyId_example", "Dataset_example", int64(123)) // CreatePlaygroundEvaluationRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreatePlaygroundEvaluation(context.Background()).CreatePlaygroundEvaluationRequest(createPlaygroundEvaluationRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreatePlaygroundEvaluation``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreatePlaygroundEvaluation`: Run
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreatePlaygroundEvaluation`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreatePlaygroundEvaluationRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createPlaygroundEvaluationRequest** | [**CreatePlaygroundEvaluationRequest**](CreatePlaygroundEvaluationRequest.md) |  | 

### Return type

[**Run**](Run.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateProject

> Project CreateProject(ctx).CreateProjectRequest(createProjectRequest).Execute()

Make a project



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createProjectRequest := *openapiclient.NewCreateProjectRequest("Name_example") // CreateProjectRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateProject(context.Background()).CreateProjectRequest(createProjectRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateProject``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateProject`: Project
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateProject`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateProjectRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createProjectRequest** | [**CreateProjectRequest**](CreateProjectRequest.md) |  | 

### Return type

[**Project**](Project.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreatePromptVersion

> PromptVersionMade CreatePromptVersion(ctx, name).PromptVersionInput(promptVersionInput).Project(project).Execute()

Make a prompt's next version, and the prompt with its first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	promptVersionInput := *openapiclient.NewPromptVersionInput("Kind_example", *openapiclient.NewPromptModel(openapiclient.ProviderName("anthropic"), "Model_example")) // PromptVersionInput | 
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreatePromptVersion(context.Background(), name).PromptVersionInput(promptVersionInput).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreatePromptVersion``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreatePromptVersion`: PromptVersionMade
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreatePromptVersion`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 

### Other Parameters

Other parameters are passed through a pointer to a apiCreatePromptVersionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **promptVersionInput** | [**PromptVersionInput**](PromptVersionInput.md) |  | 
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**PromptVersionMade**](PromptVersionMade.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateProviderKey

> ProviderKey CreateProviderKey(ctx).ProviderKeyInput(providerKeyInput).Execute()

Save a model key for the workspace's judges



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	providerKeyInput := *openapiclient.NewProviderKeyInput("Name_example", openapiclient.ProviderName("anthropic"), "Key_example") // ProviderKeyInput | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateProviderKey(context.Background()).ProviderKeyInput(providerKeyInput).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateProviderKey``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateProviderKey`: ProviderKey
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateProviderKey`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateProviderKeyRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **providerKeyInput** | [**ProviderKeyInput**](ProviderKeyInput.md) |  | 

### Return type

[**ProviderKey**](ProviderKey.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateReviewQueue

> ReviewQueueMade CreateReviewQueue(ctx).CreateReviewQueueRequest(createReviewQueueRequest).Execute()

A human scorer's review queue over a run, or over two runs side by side, made if there is none



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createReviewQueueRequest := *openapiclient.NewCreateReviewQueueRequest("Name_example", "Scorer_example") // CreateReviewQueueRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateReviewQueue(context.Background()).CreateReviewQueueRequest(createReviewQueueRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateReviewQueue``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateReviewQueue`: ReviewQueueMade
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateReviewQueue`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateReviewQueueRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createReviewQueueRequest** | [**CreateReviewQueueRequest**](CreateReviewQueueRequest.md) |  | 

### Return type

[**ReviewQueueMade**](ReviewQueueMade.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateRun

> Run CreateRun(ctx).CreateRunRequest(createRunRequest).Execute()

Start a run of a dataset version; the version is frozen



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createRunRequest := *openapiclient.NewCreateRunRequest("Dataset_example", int64(123), "Name_example", openapiclient.NewRunSource("cli")) // CreateRunRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateRun(context.Background()).CreateRunRequest(createRunRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateRun``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateRun`: Run
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateRun`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateRunRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createRunRequest** | [**CreateRunRequest**](CreateRunRequest.md) |  | 

### Return type

[**Run**](Run.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## CreateScorer

> Scorer CreateScorer(ctx).CreateScorerRequest(createScorerRequest).Execute()

The scorer of a definition, made if the project has none



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	createScorerRequest := *openapiclient.NewCreateScorerRequest("Name_example", openapiclient.ScorerKind("check"), openapiclient.ScoreValueType("number")) // CreateScorerRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.CreateScorer(context.Background()).CreateScorerRequest(createScorerRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.CreateScorer``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `CreateScorer`: Scorer
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.CreateScorer`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiCreateScorerRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **createScorerRequest** | [**CreateScorerRequest**](CreateScorerRequest.md) |  | 

### Return type

[**Scorer**](Scorer.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteCase

> DeleteCase(ctx, datasetId, version, key).Execute()

Delete a case from a draft version



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	version := int64(789) // int64 | The version's number.
	key := "key_example" // string | The case's key, percent-encoded.

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeleteCase(context.Background(), datasetId, version, key).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteCase``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 
**version** | **int64** | The version&#39;s number. | 
**key** | **string** | The case&#39;s key, percent-encoded. | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteCaseRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------




### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteComputeMachine

> ComputeResettled DeleteComputeMachine(ctx, machineId).Execute()

Delete a machine; its periods stop applying



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.DeleteComputeMachine(context.Background(), machineId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteComputeMachine``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `DeleteComputeMachine`: ComputeResettled
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.DeleteComputeMachine`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteComputeMachineRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ComputeResettled**](ComputeResettled.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteComputePeriod

> ComputeResettled DeleteComputePeriod(ctx, machineId, periodId).Execute()

Delete a period; its calls are priced as if the machine hadn't run then



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).
	periodId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.DeleteComputePeriod(context.Background(), machineId, periodId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteComputePeriod``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `DeleteComputePeriod`: ComputeResettled
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.DeleteComputePeriod`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 
**periodId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteComputePeriodRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------



### Return type

[**ComputeResettled**](ComputeResettled.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteDataset

> DeleteDataset(ctx, datasetId).Execute()

Delete a dataset and its cases



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeleteDataset(context.Background(), datasetId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteDataset``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteDatasetRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteMetric

> DeleteMetric(ctx, project, name).Execute()

Take a metric's declared direction away



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or ID.
	name := "name_example" // string | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeleteMetric(context.Background(), project, name).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteMetric``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**project** | **string** | The project&#39;s slug or ID. | 
**name** | **string** | The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteMetricRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------



### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeletePrice

> DeletePrice(ctx).Provider(provider).Model(model).Execute()

Stop using the workspace's own price for a model



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	provider := "provider_example" // string | 
	model := "model_example" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeletePrice(context.Background()).Provider(provider).Model(model).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeletePrice``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiDeletePriceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **provider** | **string** |  | 
 **model** | **string** |  | 

### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteProject

> Deletion DeleteProject(ctx, projectId).Execute()

Delete a project and everything in it



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	projectId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.DeleteProject(context.Background(), projectId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteProject``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `DeleteProject`: Deletion
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.DeleteProject`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**projectId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteProjectRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Deletion**](Deletion.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeletePrompt

> DeletePrompt(ctx, name).Project(project).Execute()

Delete a prompt, its versions, labels and their record



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeletePrompt(context.Background(), name).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeletePrompt``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeletePromptRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteProviderKey

> DeleteProviderKey(ctx, providerKeyId).Execute()

Delete a provider key



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	providerKeyId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeleteProviderKey(context.Background(), providerKeyId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteProviderKey``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**providerKeyId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteProviderKeyRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteRun

> DeleteRun(ctx, runId).Execute()

Delete a run, its outputs and their scores



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.DeleteRun(context.Background(), runId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteRun``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteRunRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## DeleteTrace

> Deletion DeleteTrace(ctx, traceId).Project(project).Execute()

Delete one trace



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	traceId := "traceId_example" // string | 
	project := "project_example" // string | The project's slug or id, for a caller whose key is not limited to one. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.DeleteTrace(context.Background(), traceId).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.DeleteTrace``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `DeleteTrace`: Deletion
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.DeleteTrace`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**traceId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiDeleteTraceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug or id, for a caller whose key is not limited to one. | 

### Return type

[**Deletion**](Deletion.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## EstimateComparison

> ComparisonEstimate EstimateComparison(ctx).Baseline(baseline).Candidate(candidate).Limit(limit).Scorer(scorer).Metric(metric).Effect(effect).Power(power).Trials(trials).Cases(cases).Arms(arms).Gain(gain).Over(over).Under(under).Execute()

How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | The pilot's baseline run.
	candidate := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | The pilot's candidate run (one).
	limit := float64(1.2) // float64 | The limit, in the score's own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points.
	scorer := "scorer_example" // string | The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of `scorer` and `metric` (else 400). (optional)
	metric := "metric_example" // string | The target, a numeric metric of the runs' outputs, or `agent_error_rate`. Its direction is the one `getComparison` gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is `not_comparable`. With `over` or `under` (1.63.0), the target is that share of it instead. (optional)
	effect := float64(1.2) // float64 | The assumed true mean difference, candidate minus baseline, in the score's units. (optional) (default to 0)
	power := float64(1.2) // float64 | The share of runs of the planned size that should prove the limit. (optional) (default to 0.8)
	trials := int64(789) // int64 | Planned trials a case; the candidate run's `trials` when left out. (optional)
	cases := int64(789) // int64 | The size `smallestLimit.atCases` is given at; the dataset version's case count when left out. (optional)
	arms := "arms_example" // string | `both`: both runs are planned (and costed) at `trials`. `candidate`: only the candidate is, the baseline kept as it was in the pilot (in CI, main's run is already paid for). (optional) (default to "both")
	gain := float64(1.2) // float64 | A range's second end (1.60.0), in the same units, above 0 (0 and below are 400 `bad_request`): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range's; see the operation. (optional)
	over := "over_example" // string | 1.63.0. With `metric`, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric's units (else 422 `invalid_threshold`): lower is better whatever the metric's direction, so an informational or unset metric isn't refused, and its estimate is `provable`. One of `over` and `under` at most, and never with `scorer` (else 400). (optional)
	under := "under_example" // string | 1.63.0. As `over`, for the share of cases whose values are below the threshold. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.EstimateComparison(context.Background()).Baseline(baseline).Candidate(candidate).Limit(limit).Scorer(scorer).Metric(metric).Effect(effect).Power(power).Trials(trials).Cases(cases).Arms(arms).Gain(gain).Over(over).Under(under).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.EstimateComparison``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `EstimateComparison`: ComparisonEstimate
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.EstimateComparison`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiEstimateComparisonRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **baseline** | **string** | The pilot&#39;s baseline run. | 
 **candidate** | **string** | The pilot&#39;s candidate run (one). | 
 **limit** | **float64** | The limit, in the score&#39;s own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points. | 
 **scorer** | **string** | The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60; (else 400). | 
 **metric** | **string** | The target, a numeric metric of the runs&#39; outputs, or &#x60;agent_error_rate&#x60;. Its direction is the one &#x60;getComparison&#x60; gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is &#x60;not_comparable&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; (1.63.0), the target is that share of it instead. | 
 **effect** | **float64** | The assumed true mean difference, candidate minus baseline, in the score&#39;s units. | [default to 0]
 **power** | **float64** | The share of runs of the planned size that should prove the limit. | [default to 0.8]
 **trials** | **int64** | Planned trials a case; the candidate run&#39;s &#x60;trials&#x60; when left out. | 
 **cases** | **int64** | The size &#x60;smallestLimit.atCases&#x60; is given at; the dataset version&#39;s case count when left out. | 
 **arms** | **string** | &#x60;both&#x60;: both runs are planned (and costed) at &#x60;trials&#x60;. &#x60;candidate&#x60;: only the candidate is, the baseline kept as it was in the pilot (in CI, main&#39;s run is already paid for). | [default to &quot;both&quot;]
 **gain** | **float64** | A range&#39;s second end (1.60.0), in the same units, above 0 (0 and below are 400 &#x60;bad_request&#x60;): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range&#39;s; see the operation. | 
 **over** | **string** | 1.63.0. With &#x60;metric&#x60;, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric&#39;s units (else 422 &#x60;invalid_threshold&#x60;): lower is better whatever the metric&#39;s direction, so an informational or unset metric isn&#39;t refused, and its estimate is &#x60;provable&#x60;. One of &#x60;over&#x60; and &#x60;under&#x60; at most, and never with &#x60;scorer&#x60; (else 400). | 
 **under** | **string** | 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold. | 

### Return type

[**ComparisonEstimate**](ComparisonEstimate.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## FinishRun

> Run FinishRun(ctx, runId).FinishRunRequest(finishRunRequest).Execute()

Finish a run, finished or failed



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	finishRunRequest := *openapiclient.NewFinishRunRequest("Status_example") // FinishRunRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.FinishRun(context.Background(), runId).FinishRunRequest(finishRunRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.FinishRun``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `FinishRun`: Run
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.FinishRun`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiFinishRunRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **finishRunRequest** | [**FinishRunRequest**](FinishRunRequest.md) |  | 

### Return type

[**Run**](Run.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetCaseComparison

> CaseComparisonPage GetCaseComparison(ctx).Baseline(baseline).Candidate(candidate).Scorer(scorer).Order(order).Limit(limit).Cursor(cursor).Side(side).Execute()

One scorer's cases in a baseline and a candidate run, by how much they changed



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	candidate := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	scorer := "scorer_example" // string | A scorer both runs are scored by, by ID or name.
	order := "order_example" // string |  (optional) (default to "change")
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)
	side := "side_example" // string | 1.67.0. Only the cases of this side, in the same order and paged the same way: `worse`, `better` or `same`, as `listCaseChanges` answers each case's side. A case without a change has no side and is in none. A label scorer's cases have none: `side` with one is 400. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetCaseComparison(context.Background()).Baseline(baseline).Candidate(candidate).Scorer(scorer).Order(order).Limit(limit).Cursor(cursor).Side(side).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetCaseComparison``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetCaseComparison`: CaseComparisonPage
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetCaseComparison`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetCaseComparisonRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **baseline** | **string** |  | 
 **candidate** | **string** |  | 
 **scorer** | **string** | A scorer both runs are scored by, by ID or name. | 
 **order** | **string** |  | [default to &quot;change&quot;]
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 
 **side** | **string** | 1.67.0. Only the cases of this side, in the same order and paged the same way: &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; answers each case&#39;s side. A case without a change has no side and is in none. A label scorer&#39;s cases have none: &#x60;side&#x60; with one is 400. | 

### Return type

[**CaseComparisonPage**](CaseComparisonPage.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetComparison

> Comparison GetComparison(ctx).Baseline(baseline).Candidate(candidate).Scorer(scorer).Metrics(metrics).GroupBy(groupBy).GroupEdges(groupEdges).Level(level).Over(over).Under(under).Execute()

Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | The baseline run.
	candidate := []string{"Inner_example"} // []string | The candidate runs, each compared with the baseline (`candidate=<id>&candidate=<id>`).
	scorer := []string{"Inner_example"} // []string | Only these scorers (each an ID or a name of one of the runs' scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 `unknown_scorer`), and only their scores (and pairings) are read. All of them when left out. (optional)
	metrics := "metrics_example" // string | `none` leaves out the outputs' metrics, and doesn't read them; the built-in `agent_error_rate` stays. (optional) (default to "all")
	groupBy := "groupBy_example" // string | A key of the cases' metadata to split each candidate's matched cases by (`groups`, 1.56.0). Any key works, listed in `groupable` or not; 422 `unknown_group_key` when no case of the version sets it, and `too_many_groups` over 8 groups of values. (optional)
	groupEdges := "groupEdges_example" // string | With `groupBy` on a numeric key, comma-separated edges in increasing order (`11,21`), at most 7, to bin it (1.56.0): the bins are `< 11`, `11 to < 21` and `≥ 21`. Edges asked for win over the key's own values. 400 on any other key or on edges that aren't numbers of at most 32 characters (1.63.1) in increasing order, and 400 `bad_request` without `groupBy`; 422 `too_many_groups` over 7 edges. (optional)
	level := "level_example" // string | 1.62.0. The confidence every scorer's and metric's verdict and limit bound is computed at, written `0.` and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 `bad_request`. A sequential run's looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict's interval is at `level` and its sign test at 1 − `level`. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (`too_many_values`). The breakdown, order effects, totals and groups keep their own levels. (optional)
	over := []string{"Inner_example"} // []string | 1.63.0. A share past a threshold to compare, `<metric>:<threshold>` (`over=latency_ms:5000`): the share of cases whose values are above the threshold, in the metric's own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 `invalid_threshold`), and no colon or an empty metric 400. Repeatable; with `under`, at most 8 distinct shares (else 422 `too_many_shares`); a share asked twice (`5000`, `5e3`) is answered once. 400 with `metrics=none`. Each candidate then has `shares`. (optional)
	under := []string{"Inner_example"} // []string | 1.63.0. As `over`, for the share of cases whose values are below the threshold (a throughput, where lower values are bad). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetComparison(context.Background()).Baseline(baseline).Candidate(candidate).Scorer(scorer).Metrics(metrics).GroupBy(groupBy).GroupEdges(groupEdges).Level(level).Over(over).Under(under).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetComparison``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetComparison`: Comparison
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetComparison`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetComparisonRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **baseline** | **string** | The baseline run. | 
 **candidate** | **[]string** | The candidate runs, each compared with the baseline (&#x60;candidate&#x3D;&lt;id&gt;&amp;candidate&#x3D;&lt;id&gt;&#x60;). | 
 **scorer** | **[]string** | Only these scorers (each an ID or a name of one of the runs&#39; scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 &#x60;unknown_scorer&#x60;), and only their scores (and pairings) are read. All of them when left out. | 
 **metrics** | **string** | &#x60;none&#x60; leaves out the outputs&#39; metrics, and doesn&#39;t read them; the built-in &#x60;agent_error_rate&#x60; stays. | [default to &quot;all&quot;]
 **groupBy** | **string** | A key of the cases&#39; metadata to split each candidate&#39;s matched cases by (&#x60;groups&#x60;, 1.56.0). Any key works, listed in &#x60;groupable&#x60; or not; 422 &#x60;unknown_group_key&#x60; when no case of the version sets it, and &#x60;too_many_groups&#x60; over 8 groups of values. | 
 **groupEdges** | **string** | With &#x60;groupBy&#x60; on a numeric key, comma-separated edges in increasing order (&#x60;11,21&#x60;), at most 7, to bin it (1.56.0): the bins are &#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60; and &#x60;≥ 21&#x60;. Edges asked for win over the key&#39;s own values. 400 on any other key or on edges that aren&#39;t numbers of at most 32 characters (1.63.1) in increasing order, and 400 &#x60;bad_request&#x60; without &#x60;groupBy&#x60;; 422 &#x60;too_many_groups&#x60; over 7 edges. | 
 **level** | **string** | 1.62.0. The confidence every scorer&#39;s and metric&#39;s verdict and limit bound is computed at, written &#x60;0.&#x60; and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 &#x60;bad_request&#x60;. A sequential run&#39;s looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict&#39;s interval is at &#x60;level&#x60; and its sign test at 1 − &#x60;level&#x60;. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (&#x60;too_many_values&#x60;). The breakdown, order effects, totals and groups keep their own levels. | 
 **over** | **[]string** | 1.63.0. A share past a threshold to compare, &#x60;&lt;metric&gt;:&lt;threshold&gt;&#x60; (&#x60;over&#x3D;latency_ms:5000&#x60;): the share of cases whose values are above the threshold, in the metric&#39;s own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 &#x60;invalid_threshold&#x60;), and no colon or an empty metric 400. Repeatable; with &#x60;under&#x60;, at most 8 distinct shares (else 422 &#x60;too_many_shares&#x60;); a share asked twice (&#x60;5000&#x60;, &#x60;5e3&#x60;) is answered once. 400 with &#x60;metrics&#x3D;none&#x60;. Each candidate then has &#x60;shares&#x60;. | 
 **under** | **[]string** | 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold (a throughput, where lower values are bad). | 

### Return type

[**Comparison**](Comparison.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetComputeUsage

> ComputeUsage GetComputeUsage(ctx).From(from).To(to).Execute()

The workspace's machines' settled cost by day, idle time apart



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	from := time.Now() // string |  (optional)
	to := time.Now() // string |  (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetComputeUsage(context.Background()).From(from).To(to).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetComputeUsage``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetComputeUsage`: ComputeUsage
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetComputeUsage`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetComputeUsageRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **from** | **string** |  | 
 **to** | **string** |  | 

### Return type

[**ComputeUsage**](ComputeUsage.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetConversation

> GetConversation200Response GetConversation(ctx, conversationId).Project(project).From(from).To(to).Execute()

One conversation and its traces, oldest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	conversationId := "conversationId_example" // string | 
	project := "project_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	from := time.Now() // time.Time | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours. (optional)
	to := time.Now() // time.Time | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetConversation(context.Background(), conversationId).Project(project).From(from).To(to).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetConversation``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetConversation`: GetConversation200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetConversation`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**conversationId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetConversationRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **from** | **time.Time** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | 
 **to** | **time.Time** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | 

### Return type

[**GetConversation200Response**](GetConversation200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetDailyTotals

> DailyTotals GetDailyTotals(ctx, project).From(from).To(to).GroupBy(groupBy).Execute()

A project's daily totals, summed by day or by model



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or ID.
	from := time.Now() // string | The first day, yyyy-mm-dd (UTC). Defaults to 29 days before `to`. (optional)
	to := time.Now() // string | The last day, yyyy-mm-dd (UTC). Defaults to today. (optional)
	groupBy := "groupBy_example" // string |  (optional) (default to "day")

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetDailyTotals(context.Background(), project).From(from).To(to).GroupBy(groupBy).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetDailyTotals``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetDailyTotals`: DailyTotals
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetDailyTotals`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**project** | **string** | The project&#39;s slug or ID. | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetDailyTotalsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **from** | **string** | The first day, yyyy-mm-dd (UTC). Defaults to 29 days before &#x60;to&#x60;. | 
 **to** | **string** | The last day, yyyy-mm-dd (UTC). Defaults to today. | 
 **groupBy** | **string** |  | [default to &quot;day&quot;]

### Return type

[**DailyTotals**](DailyTotals.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetDataset

> Dataset GetDataset(ctx, datasetId).Execute()

One dataset and its versions



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetDataset(context.Background(), datasetId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetDataset``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetDataset`: Dataset
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetDataset`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetDatasetRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Dataset**](Dataset.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetDecision

> DecisionRecord GetDecision(ctx, decisionId).Execute()

One decision record, whole



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	decisionId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetDecision(context.Background(), decisionId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetDecision``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetDecision`: DecisionRecord
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetDecision`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**decisionId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetDecisionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**DecisionRecord**](DecisionRecord.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetDeletion

> Deletion GetDeletion(ctx, deletionId).Execute()

The status of a deletion



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	deletionId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetDeletion(context.Background(), deletionId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetDeletion``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetDeletion`: Deletion
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetDeletion`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**deletionId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetDeletionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Deletion**](Deletion.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetEmailChoices

> EmailChoices GetEmailChoices(ctx).Execute()

The caller's email choices in the workspace



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetEmailChoices(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetEmailChoices``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetEmailChoices`: EmailChoices
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetEmailChoices`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiGetEmailChoicesRequest struct via the builder pattern


### Return type

[**EmailChoices**](EmailChoices.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetMe

> Me GetMe(ctx).Execute()

The caller's workspace and role



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetMe(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetMe``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetMe`: Me
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetMe`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiGetMeRequest struct via the builder pattern


### Return type

[**Me**](Me.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetMetricCaseComparison

> MetricCaseComparisonPage GetMetricCaseComparison(ctx).Baseline(baseline).Candidate(candidate).Metric(metric).Over(over).Under(under).Order(order).Limit(limit).Cursor(cursor).Side(side).Execute()

The cases behind a metric or a share in a baseline and a candidate run, by how much they changed



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	candidate := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	metric := "metric_example" // string | `agent_error_rate`, or a metric both runs' outputs carry, by name.
	over := "over_example" // string | A share of the trials whose values are above this threshold, a decimal number; not with `under`. (optional)
	under := "under_example" // string | A share of the trials whose values are below this threshold, a decimal number; not with `over`. (optional)
	order := "order_example" // string |  (optional) (default to "change")
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)
	side := "side_example" // string | 1.67.0. Only the cases of this side, in the same order and paged the same way: `worse`, `better` or `same`, as `listCaseChanges` answers each case's side. A case without a change has no side and is in none. For a share, `worse` is a case now past the threshold and `better` one no longer past it. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetMetricCaseComparison(context.Background()).Baseline(baseline).Candidate(candidate).Metric(metric).Over(over).Under(under).Order(order).Limit(limit).Cursor(cursor).Side(side).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetMetricCaseComparison``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetMetricCaseComparison`: MetricCaseComparisonPage
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetMetricCaseComparison`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetMetricCaseComparisonRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **baseline** | **string** |  | 
 **candidate** | **string** |  | 
 **metric** | **string** | &#x60;agent_error_rate&#x60;, or a metric both runs&#39; outputs carry, by name. | 
 **over** | **string** | A share of the trials whose values are above this threshold, a decimal number; not with &#x60;under&#x60;. | 
 **under** | **string** | A share of the trials whose values are below this threshold, a decimal number; not with &#x60;over&#x60;. | 
 **order** | **string** |  | [default to &quot;change&quot;]
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 
 **side** | **string** | 1.67.0. Only the cases of this side, in the same order and paged the same way: &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; answers each case&#39;s side. A case without a change has no side and is in none. For a share, &#x60;worse&#x60; is a case now past the threshold and &#x60;better&#x60; one no longer past it. | 

### Return type

[**MetricCaseComparisonPage**](MetricCaseComparisonPage.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetOverview

> Overview GetOverview(ctx).Project(project).From(from).To(to).Bucket(bucket).Execute()

Cost and latency over the window



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	from := time.Now() // time.Time | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours. (optional)
	to := time.Now() // time.Time | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long. (optional)
	bucket := "bucket_example" // string |  (optional) (default to "hour")

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetOverview(context.Background()).Project(project).From(from).To(to).Bucket(bucket).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetOverview``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetOverview`: Overview
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetOverview`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetOverviewRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **from** | **time.Time** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | 
 **to** | **time.Time** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | 
 **bucket** | **string** |  | [default to &quot;hour&quot;]

### Return type

[**Overview**](Overview.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetPairing

> Pairing GetPairing(ctx, pairingId).Execute()

One pairing, with its counts, status and judge cost



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	pairingId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetPairing(context.Background(), pairingId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetPairing``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetPairing`: Pairing
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetPairing`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**pairingId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetPairingRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Pairing**](Pairing.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetProject

> Project GetProject(ctx, projectId).Execute()

One project



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	projectId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetProject(context.Background(), projectId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetProject``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetProject`: Project
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetProject`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**projectId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetProjectRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Project**](Project.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetPrompt

> PromptFetched GetPrompt(ctx, name).Label(label).Version(version).XFormylProject(xFormylProject).IfNoneMatch(ifNoneMatch).Execute()

Fetch a prompt's version by label or number, as an agent does



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	label := "label_example" // string | The label to fetch (default `production`), or `latest`, the newest version. (optional)
	version := int64(789) // int64 | The version to fetch, by its number, in place of a label. (optional)
	xFormylProject := "xFormylProject_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	ifNoneMatch := "ifNoneMatch_example" // string | An ETag this fetch answered before; 304 when it is still the current one. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetPrompt(context.Background(), name).Label(label).Version(version).XFormylProject(xFormylProject).IfNoneMatch(ifNoneMatch).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetPrompt``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetPrompt`: PromptFetched
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetPrompt`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetPromptRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **label** | **string** | The label to fetch (default &#x60;production&#x60;), or &#x60;latest&#x60;, the newest version. | 
 **version** | **int64** | The version to fetch, by its number, in place of a label. | 
 **xFormylProject** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **ifNoneMatch** | **string** | An ETag this fetch answered before; 304 when it is still the current one. | 

### Return type

[**PromptFetched**](PromptFetched.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetPromptRecord

> PromptRecord GetPromptRecord(ctx, name).Project(project).Execute()

A prompt's record, its labels and their last 50 moves



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetPromptRecord(context.Background(), name).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetPromptRecord``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetPromptRecord`: PromptRecord
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetPromptRecord`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetPromptRecordRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**PromptRecord**](PromptRecord.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetPromptVersion

> PromptVersion GetPromptVersion(ctx, name, version).Project(project).Execute()

One version of a prompt



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	version := int64(789) // int64 | The version's number; anything but an integer of at least 1 is 400 `bad_request`.
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetPromptVersion(context.Background(), name, version).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetPromptVersion``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetPromptVersion`: PromptVersion
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetPromptVersion`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 
**version** | **int64** | The version&#39;s number; anything but an integer of at least 1 is 400 &#x60;bad_request&#x60;. | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetPromptVersionRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**PromptVersion**](PromptVersion.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetReviewQueue

> ReviewQueue GetReviewQueue(ctx, queueId).Execute()

One review queue, with its counts



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	queueId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetReviewQueue(context.Background(), queueId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetReviewQueue``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetReviewQueue`: ReviewQueue
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetReviewQueue`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**queueId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetReviewQueueRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ReviewQueue**](ReviewQueue.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetRun

> RunDetail GetRun(ctx, runId).Execute()

One run, with how many outputs it has



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetRun(context.Background(), runId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetRun``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetRun`: RunDetail
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetRun`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetRunRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**RunDetail**](RunDetail.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetSetup

> GetSetup200Response GetSetup(ctx).Execute()

How far the workspace's setup has got



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetSetup(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetSetup``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetSetup`: GetSetup200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetSetup`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiGetSetupRequest struct via the builder pattern


### Return type

[**GetSetup200Response**](GetSetup200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetTrace

> GetTrace200Response GetTrace(ctx, traceId).Project(project).StartUs(startUs).Execute()

One trace, its summary and its spans as a tree



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	traceId := "traceId_example" // string | 
	project := "project_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	startUs := int64(789) // int64 | The trace's start (its TraceSummary's startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace's retention (at least 30 days; 1.41.0). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetTrace(context.Background(), traceId).Project(project).StartUs(startUs).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetTrace``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetTrace`: GetTrace200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetTrace`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**traceId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiGetTraceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **startUs** | **int64** | The trace&#39;s start (its TraceSummary&#39;s startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace&#39;s retention (at least 30 days; 1.41.0). | 

### Return type

[**GetTrace200Response**](GetTrace200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## GetWorkspaceUsage

> WorkspaceUsage GetWorkspaceUsage(ctx).From(from).To(to).Execute()

The workspace's plan, its limits and its usage



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	from := time.Now() // string | The first day of `days`, yyyy-mm-dd (UTC). Defaults to the period's first day. (optional)
	to := time.Now() // string | The last day of `days`, yyyy-mm-dd (UTC). Defaults to today. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.GetWorkspaceUsage(context.Background()).From(from).To(to).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.GetWorkspaceUsage``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `GetWorkspaceUsage`: WorkspaceUsage
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.GetWorkspaceUsage`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiGetWorkspaceUsageRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **from** | **string** | The first day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to the period&#39;s first day. | 
 **to** | **string** | The last day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to today. | 

### Return type

[**WorkspaceUsage**](WorkspaceUsage.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListAcceptances

> ListAcceptances200Response ListAcceptances(ctx, runId).Limit(limit).Cursor(cursor).Execute()

The run's acceptances, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListAcceptances(context.Background(), runId).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListAcceptances``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListAcceptances`: ListAcceptances200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListAcceptances`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiListAcceptancesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListAcceptances200Response**](ListAcceptances200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListApiKeys

> ListApiKeys200Response ListApiKeys(ctx).Execute()

The workspace's API keys, never their secrets



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListApiKeys(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListApiKeys``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListApiKeys`: ListApiKeys200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListApiKeys`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiListApiKeysRequest struct via the builder pattern


### Return type

[**ListApiKeys200Response**](ListApiKeys200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListCaseChanges

> CaseChangeList ListCaseChanges(ctx).Baseline(baseline).Candidate(candidate).Scorer(scorer).Metric(metric).Over(over).Under(under).Order(order).Side(side).Execute()

Every case's change and side for one scorer, metric or share, in one light read



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	candidate := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	scorer := "scorer_example" // string | A scorer both runs are scored by, by ID or name. Exactly one of `scorer` and `metric`. (optional)
	metric := "metric_example" // string | `agent_error_rate`, or a metric both runs' outputs carry, by name. Exactly one of `scorer` and `metric`. (optional)
	over := "over_example" // string | With `metric`, a share of the trials whose values are above this threshold; not with `under`. (optional)
	under := "under_example" // string | With `metric`, a share of the trials whose values are below this threshold; not with `over`. (optional)
	order := "order_example" // string |  (optional) (default to "change")
	side := "side_example" // string | Only the cases of this side, in the same order; `counts` still counts every case. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListCaseChanges(context.Background()).Baseline(baseline).Candidate(candidate).Scorer(scorer).Metric(metric).Over(over).Under(under).Order(order).Side(side).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListCaseChanges``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListCaseChanges`: CaseChangeList
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListCaseChanges`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListCaseChangesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **baseline** | **string** |  | 
 **candidate** | **string** |  | 
 **scorer** | **string** | A scorer both runs are scored by, by ID or name. Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60;. | 
 **metric** | **string** | &#x60;agent_error_rate&#x60;, or a metric both runs&#39; outputs carry, by name. Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60;. | 
 **over** | **string** | With &#x60;metric&#x60;, a share of the trials whose values are above this threshold; not with &#x60;under&#x60;. | 
 **under** | **string** | With &#x60;metric&#x60;, a share of the trials whose values are below this threshold; not with &#x60;over&#x60;. | 
 **order** | **string** |  | [default to &quot;change&quot;]
 **side** | **string** | Only the cases of this side, in the same order; &#x60;counts&#x60; still counts every case. | 

### Return type

[**CaseChangeList**](CaseChangeList.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListCases

> ListCases200Response ListCases(ctx, datasetId, version).Limit(limit).Cursor(cursor).Execute()

The version's cases, by key



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	datasetId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	version := int64(789) // int64 | The version's number.
	limit := int64(789) // int64 |  (optional) (default to 100)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListCases(context.Background(), datasetId, version).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListCases``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListCases`: ListCases200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListCases`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**datasetId** | **string** |  | 
**version** | **int64** | The version&#39;s number. | 

### Other Parameters

Other parameters are passed through a pointer to a apiListCasesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **limit** | **int64** |  | [default to 100]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListCases200Response**](ListCases200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListComparableRuns

> ComparableRuns ListComparableRuns(ctx, runId).Comparable(comparable).Branch(branch).Status(status).Limit(limit).Cursor(cursor).Execute()

The runs of the run's dataset, and whether each can be compared with it



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	comparable := true // bool | `true` for the runs that can be compared, `false` for those that can't. Both when left out. (optional)
	branch := "branch_example" // string | Only the runs of this git branch. (optional)
	status := openapiclient.RunStatus("running") // RunStatus |  (optional)
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListComparableRuns(context.Background(), runId).Comparable(comparable).Branch(branch).Status(status).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListComparableRuns``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListComparableRuns`: ComparableRuns
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListComparableRuns`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiListComparableRunsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **comparable** | **bool** | &#x60;true&#x60; for the runs that can be compared, &#x60;false&#x60; for those that can&#39;t. Both when left out. | 
 **branch** | **string** | Only the runs of this git branch. | 
 **status** | [**RunStatus**](RunStatus.md) |  | 
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ComparableRuns**](ComparableRuns.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListComputeMachines

> ListComputeMachines200Response ListComputeMachines(ctx).Execute()

The workspace's machines rented by the hour, each with its models and latest periods



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListComputeMachines(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListComputeMachines``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListComputeMachines`: ListComputeMachines200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListComputeMachines`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiListComputeMachinesRequest struct via the builder pattern


### Return type

[**ListComputeMachines200Response**](ListComputeMachines200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListComputePeriods

> ListComputePeriods200Response ListComputePeriods(ctx, machineId).Limit(limit).Cursor(cursor).Execute()

A machine's running periods, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListComputePeriods(context.Background(), machineId).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListComputePeriods``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListComputePeriods`: ListComputePeriods200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListComputePeriods`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 

### Other Parameters

Other parameters are passed through a pointer to a apiListComputePeriodsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListComputePeriods200Response**](ListComputePeriods200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListConversations

> ListConversations200Response ListConversations(ctx).Project(project).From(from).To(to).Limit(limit).Cursor(cursor).Execute()

The project's conversations in the window, latest activity first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	from := time.Now() // time.Time | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours. (optional)
	to := time.Now() // time.Time | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long. (optional)
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListConversations(context.Background()).Project(project).From(from).To(to).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListConversations``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListConversations`: ListConversations200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListConversations`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListConversationsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **from** | **time.Time** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | 
 **to** | **time.Time** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | 
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListConversations200Response**](ListConversations200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListDatasets

> ListDatasets200Response ListDatasets(ctx).Project(project).Execute()

The project's datasets, oldest first, each with its versions



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListDatasets(context.Background()).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListDatasets``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListDatasets`: ListDatasets200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListDatasets`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListDatasetsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**ListDatasets200Response**](ListDatasets200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListDecisions

> DecisionsPage ListDecisions(ctx, runId).Limit(limit).Cursor(cursor).Execute()

The run's decision records, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	limit := int64(789) // int64 |  (optional) (default to 20)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListDecisions(context.Background(), runId).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListDecisions``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListDecisions`: DecisionsPage
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListDecisions`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiListDecisionsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **limit** | **int64** |  | [default to 20]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**DecisionsPage**](DecisionsPage.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListMetrics

> ProjectMetrics ListMetrics(ctx, project).Execute()

A project's metrics and their directions



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or ID.

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListMetrics(context.Background(), project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListMetrics``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListMetrics`: ProjectMetrics
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListMetrics`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**project** | **string** | The project&#39;s slug or ID. | 

### Other Parameters

Other parameters are passed through a pointer to a apiListMetricsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ProjectMetrics**](ProjectMetrics.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListOutputs

> ListOutputs200Response ListOutputs(ctx, runId).Limit(limit).Cursor(cursor).Execute()

The run's outputs, by case key and trial



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	limit := int64(789) // int64 |  (optional) (default to 100)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListOutputs(context.Background(), runId).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListOutputs``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListOutputs`: ListOutputs200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListOutputs`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiListOutputsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **limit** | **int64** |  | [default to 100]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListOutputs200Response**](ListOutputs200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListPairings

> ListPairings200Response ListPairings(ctx).Project(project).Baseline(baseline).Candidate(candidate).Scorer(scorer).Limit(limit).Cursor(cursor).Execute()

The project's pairings, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	baseline := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | Only the pairings of this baseline run. (optional)
	candidate := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | Only the pairings of this candidate run. (optional)
	scorer := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | Only the pairings of this pairwise scorer. (optional)
	limit := int64(789) // int64 |  (optional) (default to 20)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListPairings(context.Background()).Project(project).Baseline(baseline).Candidate(candidate).Scorer(scorer).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListPairings``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListPairings`: ListPairings200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListPairings`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListPairingsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **baseline** | **string** | Only the pairings of this baseline run. | 
 **candidate** | **string** | Only the pairings of this candidate run. | 
 **scorer** | **string** | Only the pairings of this pairwise scorer. | 
 **limit** | **int64** |  | [default to 20]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListPairings200Response**](ListPairings200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListPricedModels

> PricedModelListing ListPricedModels(ctx).Provider(provider).Execute()

The models a call to a provider can be priced by now, built-in and the workspace's own



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	provider := "provider_example" // string | As a model key names it (`openai`, `anthropic`, `google`, `openai_compatible`), or as a trace does (`vllm`).

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListPricedModels(context.Background()).Provider(provider).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListPricedModels``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListPricedModels`: PricedModelListing
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListPricedModels`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListPricedModelsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **provider** | **string** | As a model key names it (&#x60;openai&#x60;, &#x60;anthropic&#x60;, &#x60;google&#x60;, &#x60;openai_compatible&#x60;), or as a trace does (&#x60;vllm&#x60;). | 

### Return type

[**PricedModelListing**](PricedModelListing.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListPrices

> PriceListing ListPrices(ctx).Project(project).Execute()

The models a project used lately, each with the price that applies and its source



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListPrices(context.Background()).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListPrices``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListPrices`: PriceListing
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListPrices`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListPricesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**PriceListing**](PriceListing.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListProjects

> ListProjects200Response ListProjects(ctx).Execute()

The workspace's projects



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListProjects(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListProjects``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListProjects`: ListProjects200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListProjects`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiListProjectsRequest struct via the builder pattern


### Return type

[**ListProjects200Response**](ListProjects200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListPromptVersions

> ListPromptVersions200Response ListPromptVersions(ctx, name).Project(project).Limit(limit).Cursor(cursor).Execute()

A prompt's versions, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	limit := int64(789) // int64 |  (optional) (default to 20)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListPromptVersions(context.Background(), name).Project(project).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListPromptVersions``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListPromptVersions`: ListPromptVersions200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListPromptVersions`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 

### Other Parameters

Other parameters are passed through a pointer to a apiListPromptVersionsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **limit** | **int64** |  | [default to 20]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListPromptVersions200Response**](ListPromptVersions200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListPrompts

> ListPrompts200Response ListPrompts(ctx).Project(project).Limit(limit).Cursor(cursor).Execute()

The project's prompts by name, each with its newest version and its labels



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListPrompts(context.Background()).Project(project).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListPrompts``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListPrompts`: ListPrompts200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListPrompts`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListPromptsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListPrompts200Response**](ListPrompts200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListProviderKeys

> ListProviderKeys200Response ListProviderKeys(ctx).Execute()

The workspace's provider keys, never the keys themselves



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListProviderKeys(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListProviderKeys``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListProviderKeys`: ListProviderKeys200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListProviderKeys`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiListProviderKeysRequest struct via the builder pattern


### Return type

[**ListProviderKeys200Response**](ListProviderKeys200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListRepricings

> RepricingListing ListRepricings(ctx).Execute()

The workspace's repricings of its stored spans, pending ones first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListRepricings(context.Background()).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListRepricings``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListRepricings`: RepricingListing
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListRepricings`: %v\n", resp)
}
```

### Path Parameters

This endpoint does not need any parameter.

### Other Parameters

Other parameters are passed through a pointer to a apiListRepricingsRequest struct via the builder pattern


### Return type

[**RepricingListing**](RepricingListing.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListReviewQueues

> ListReviewQueues200Response ListReviewQueues(ctx).Project(project).Archived(archived).Limit(limit).Cursor(cursor).Execute()

The project's review queues, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	archived := true // bool | Include archived queues. (optional) (default to false)
	limit := int64(789) // int64 |  (optional) (default to 20)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListReviewQueues(context.Background()).Project(project).Archived(archived).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListReviewQueues``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListReviewQueues`: ListReviewQueues200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListReviewQueues`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListReviewQueuesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **archived** | **bool** | Include archived queues. | [default to false]
 **limit** | **int64** |  | [default to 20]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListReviewQueues200Response**](ListReviewQueues200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListRuns

> ListRuns200Response ListRuns(ctx).Project(project).Dataset(dataset).Version(version).Branch(branch).Status(status).Limit(limit).Cursor(cursor).Execute()

The project's runs, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	dataset := "dataset_example" // string | Only the runs of this dataset, by name or id (404 `unknown_dataset` when the project has none). (optional)
	version := int64(789) // int64 | With `dataset`, only the runs of this version. (optional)
	branch := "branch_example" // string | Only the runs of this git branch. (optional)
	status := openapiclient.RunStatus("running") // RunStatus |  (optional)
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListRuns(context.Background()).Project(project).Dataset(dataset).Version(version).Branch(branch).Status(status).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListRuns``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListRuns`: ListRuns200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListRuns`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListRunsRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **dataset** | **string** | Only the runs of this dataset, by name or id (404 &#x60;unknown_dataset&#x60; when the project has none). | 
 **version** | **int64** | With &#x60;dataset&#x60;, only the runs of this version. | 
 **branch** | **string** | Only the runs of this git branch. | 
 **status** | [**RunStatus**](RunStatus.md) |  | 
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListRuns200Response**](ListRuns200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListScorers

> ListScorers200Response ListScorers(ctx).Project(project).Name(name).Archived(archived).Limit(limit).Cursor(cursor).Execute()

The project's scorers, oldest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)
	name := "name_example" // string | Only the scorers of this name (one name can have several definitions). (optional)
	archived := true // bool | With `true`, archived scorers are listed too (1.14.0). (optional) (default to false)
	limit := int64(789) // int64 |  (optional) (default to 100)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListScorers(context.Background()).Project(project).Name(name).Archived(archived).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListScorers``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListScorers`: ListScorers200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListScorers`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiListScorersRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 
 **name** | **string** | Only the scorers of this name (one name can have several definitions). | 
 **archived** | **bool** | With &#x60;true&#x60;, archived scorers are listed too (1.14.0). | [default to false]
 **limit** | **int64** |  | [default to 100]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListScorers200Response**](ListScorers200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ListScores

> ListScores200Response ListScores(ctx, runId).Scorer(scorer).Limit(limit).Cursor(cursor).Execute()

The run's scores, by case key, trial, scorer and judge trial



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	scorer := "scorer_example" // string | One of the run's scorers, by ID or name. (optional)
	limit := int64(789) // int64 |  (optional) (default to 100)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ListScores(context.Background(), runId).Scorer(scorer).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ListScores``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ListScores`: ListScores200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ListScores`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiListScoresRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **scorer** | **string** | One of the run&#39;s scorers, by ID or name. | 
 **limit** | **int64** |  | [default to 100]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**ListScores200Response**](ListScores200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## NextReviewItem

> ReviewNext NextReviewItem(ctx, queueId).Execute()

The next item to review, claimed for 15 minutes



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	queueId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.NextReviewItem(context.Background(), queueId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.NextReviewItem``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `NextReviewItem`: ReviewNext
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.NextReviewItem`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**queueId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiNextReviewItemRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ReviewNext**](ReviewNext.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## RemovePromptLabel

> RemovePromptLabel(ctx, name, label).Project(project).Execute()

Remove a label



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	label := "label_example" // string | The label (`production`, `staging`, …); never `latest`.
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.RemovePromptLabel(context.Background(), name, label).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.RemovePromptLabel``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 
**label** | **string** | The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | 

### Other Parameters

Other parameters are passed through a pointer to a apiRemovePromptLabelRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## ReportBuiltinPrice

> ReportBuiltinPrice201Response ReportBuiltinPrice(ctx).ReportBuiltinPriceRequest(reportBuiltinPriceRequest).Execute()

Tell formyl a built-in price is wrong, or missing



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	reportBuiltinPriceRequest := *openapiclient.NewReportBuiltinPriceRequest("Provider_example", "Model_example", "Note_example") // ReportBuiltinPriceRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.ReportBuiltinPrice(context.Background()).ReportBuiltinPriceRequest(reportBuiltinPriceRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.ReportBuiltinPrice``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `ReportBuiltinPrice`: ReportBuiltinPrice201Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.ReportBuiltinPrice`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiReportBuiltinPriceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **reportBuiltinPriceRequest** | [**ReportBuiltinPriceRequest**](ReportBuiltinPriceRequest.md) |  | 

### Return type

[**ReportBuiltinPrice201Response**](ReportBuiltinPrice201Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## RevokeApiKey

> ApiKey RevokeApiKey(ctx, keyId).Execute()

Revoke a key



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	keyId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.RevokeApiKey(context.Background(), keyId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.RevokeApiKey``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `RevokeApiKey`: ApiKey
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.RevokeApiKey`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**keyId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiRevokeApiKeyRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**ApiKey**](ApiKey.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SearchTraces

> SearchTraces200Response SearchTraces(ctx).Project(project).From(from).To(to).Status(status).Model(model).Tool(tool).MinCostMicros(minCostMicros).MaxCostMicros(maxCostMicros).MinDurationMs(minDurationMs).MaxDurationMs(maxDurationMs).Conversation(conversation).Limit(limit).Cursor(cursor).Execute()

Search the project's traces, newest first



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
    "time"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug. Required, except for a key limited to one project (then that one). (optional)
	from := time.Now() // time.Time | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours. (optional)
	to := time.Now() // time.Time | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long. (optional)
	status := "status_example" // string | error is a trace with at least one span in error; ok one with none. (optional)
	model := "model_example" // string | A model the trace called. (optional)
	tool := "tool_example" // string | A tool the trace called. (optional)
	minCostMicros := int64(789) // int64 |  (optional)
	maxCostMicros := int64(789) // int64 |  (optional)
	minDurationMs := float64(1.2) // float64 |  (optional)
	maxDurationMs := float64(1.2) // float64 |  (optional)
	conversation := "conversation_example" // string |  (optional)
	limit := int64(789) // int64 |  (optional) (default to 50)
	cursor := "cursor_example" // string | The previous page's nextCursor. (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SearchTraces(context.Background()).Project(project).From(from).To(to).Status(status).Model(model).Tool(tool).MinCostMicros(minCostMicros).MaxCostMicros(maxCostMicros).MinDurationMs(minDurationMs).MaxDurationMs(maxDurationMs).Conversation(conversation).Limit(limit).Cursor(cursor).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SearchTraces``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SearchTraces`: SearchTraces200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SearchTraces`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiSearchTracesRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **project** | **string** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | 
 **from** | **time.Time** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | 
 **to** | **time.Time** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | 
 **status** | **string** | error is a trace with at least one span in error; ok one with none. | 
 **model** | **string** | A model the trace called. | 
 **tool** | **string** | A tool the trace called. | 
 **minCostMicros** | **int64** |  | 
 **maxCostMicros** | **int64** |  | 
 **minDurationMs** | **float64** |  | 
 **maxDurationMs** | **float64** |  | 
 **conversation** | **string** |  | 
 **limit** | **int64** |  | [default to 50]
 **cursor** | **string** | The previous page&#39;s nextCursor. | 

### Return type

[**SearchTraces200Response**](SearchTraces200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SetEmailChoice

> EmailChoice SetEmailChoice(ctx, kind).SetEmailChoiceRequest(setEmailChoiceRequest).Execute()

Turn a kind of email on or off for the caller



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	kind := openapiclient.EmailKind("review") // EmailKind | 
	setEmailChoiceRequest := *openapiclient.NewSetEmailChoiceRequest(false) // SetEmailChoiceRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SetEmailChoice(context.Background(), kind).SetEmailChoiceRequest(setEmailChoiceRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SetEmailChoice``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SetEmailChoice`: EmailChoice
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SetEmailChoice`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**kind** | [**EmailKind**](.md) |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiSetEmailChoiceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **setEmailChoiceRequest** | [**SetEmailChoiceRequest**](SetEmailChoiceRequest.md) |  | 

### Return type

[**EmailChoice**](EmailChoice.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SetMetric

> ProjectMetric SetMetric(ctx, project, name).MetricDeclaration(metricDeclaration).Execute()

Declare a metric's direction in a project



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	project := "project_example" // string | The project's slug or ID.
	name := "name_example" // string | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
	metricDeclaration := *openapiclient.NewMetricDeclaration("Direction_example") // MetricDeclaration | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SetMetric(context.Background(), project, name).MetricDeclaration(metricDeclaration).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SetMetric``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SetMetric`: ProjectMetric
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SetMetric`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**project** | **string** | The project&#39;s slug or ID. | 
**name** | **string** | The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | 

### Other Parameters

Other parameters are passed through a pointer to a apiSetMetricRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **metricDeclaration** | [**MetricDeclaration**](MetricDeclaration.md) |  | 

### Return type

[**ProjectMetric**](ProjectMetric.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SetPrice

> Price SetPrice(ctx).PriceChange(priceChange).Execute()

Set the workspace's own price for a model, from a date



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	priceChange := *openapiclient.NewPriceChange("Provider_example", "Model_example", *openapiclient.NewRates(float64(123), float64(123))) // PriceChange | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SetPrice(context.Background()).PriceChange(priceChange).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SetPrice``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SetPrice`: Price
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SetPrice`: %v\n", resp)
}
```

### Path Parameters



### Other Parameters

Other parameters are passed through a pointer to a apiSetPriceRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **priceChange** | [**PriceChange**](PriceChange.md) |  | 

### Return type

[**Price**](Price.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SetPromptLabel

> PromptLabel SetPromptLabel(ctx, name, label).SetPromptLabelRequest(setPromptLabelRequest).Project(project).Execute()

Point a label at a version



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	name := "name_example" // string | The prompt's name, unique in its project.
	label := "label_example" // string | The label (`production`, `staging`, …); never `latest`.
	setPromptLabelRequest := *openapiclient.NewSetPromptLabelRequest(int64(123)) // SetPromptLabelRequest | 
	project := "project_example" // string | The project's slug or id. Required, except for a key limited to one project (then that one). (optional)

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SetPromptLabel(context.Background(), name, label).SetPromptLabelRequest(setPromptLabelRequest).Project(project).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SetPromptLabel``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SetPromptLabel`: PromptLabel
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SetPromptLabel`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**name** | **string** | The prompt&#39;s name, unique in its project. | 
**label** | **string** | The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | 

### Other Parameters

Other parameters are passed through a pointer to a apiSetPromptLabelRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **setPromptLabelRequest** | [**SetPromptLabelRequest**](SetPromptLabelRequest.md) |  | 
 **project** | **string** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | 

### Return type

[**PromptLabel**](PromptLabel.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SkipReviewItem

> SkipReviewItem(ctx, itemId).Execute()

Release the item and move it to the back of its queue



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	itemId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	r, err := apiClient.DefaultAPI.SkipReviewItem(context.Background(), itemId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SkipReviewItem``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**itemId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiSkipReviewItemRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

 (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## SubmitVerdict

> ReviewVerdict SubmitVerdict(ctx, itemId).SubmitVerdictRequest(submitVerdictRequest).Execute()

The item's verdict, recorded once



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	itemId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	submitVerdictRequest := *openapiclient.NewSubmitVerdictRequest(openapiclient.submitVerdict_request_value{Bool: new(bool)}) // SubmitVerdictRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.SubmitVerdict(context.Background(), itemId).SubmitVerdictRequest(submitVerdictRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.SubmitVerdict``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `SubmitVerdict`: ReviewVerdict
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.SubmitVerdict`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**itemId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiSubmitVerdictRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **submitVerdictRequest** | [**SubmitVerdictRequest**](SubmitVerdictRequest.md) |  | 

### Return type

[**ReviewVerdict**](ReviewVerdict.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## UnarchiveScorer

> Scorer UnarchiveScorer(ctx, scorerId).Execute()

Unarchive a scorer, so new runs can use it again



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	scorerId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.UnarchiveScorer(context.Background(), scorerId).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.UnarchiveScorer``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `UnarchiveScorer`: Scorer
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.UnarchiveScorer`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**scorerId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiUnarchiveScorerRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


### Return type

[**Scorer**](Scorer.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## UpdateComputeMachine

> ComputeMachineChange UpdateComputeMachine(ctx, machineId).ComputeMachineUpdate(computeMachineUpdate).Execute()

Rename a machine, or change the models it serves



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).
	computeMachineUpdate := *openapiclient.NewComputeMachineUpdate() // ComputeMachineUpdate | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.UpdateComputeMachine(context.Background(), machineId).ComputeMachineUpdate(computeMachineUpdate).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.UpdateComputeMachine``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `UpdateComputeMachine`: ComputeMachineChange
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.UpdateComputeMachine`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 

### Other Parameters

Other parameters are passed through a pointer to a apiUpdateComputeMachineRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **computeMachineUpdate** | [**ComputeMachineUpdate**](ComputeMachineUpdate.md) |  | 

### Return type

[**ComputeMachineChange**](ComputeMachineChange.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## UpdateComputePeriod

> ComputePeriodChange UpdateComputePeriod(ctx, machineId, periodId).ComputePeriodUpdate(computePeriodUpdate).Execute()

Change a period's start, end or rate; a machine stopped now is its period's `to` set to now



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	machineId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | A machine of the workspace (listComputeMachines).
	periodId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	computePeriodUpdate := *openapiclient.NewComputePeriodUpdate() // ComputePeriodUpdate | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.UpdateComputePeriod(context.Background(), machineId, periodId).ComputePeriodUpdate(computePeriodUpdate).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.UpdateComputePeriod``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `UpdateComputePeriod`: ComputePeriodChange
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.UpdateComputePeriod`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**machineId** | **string** | A machine of the workspace (listComputeMachines). | 
**periodId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiUpdateComputePeriodRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------


 **computePeriodUpdate** | [**ComputePeriodUpdate**](ComputePeriodUpdate.md) |  | 

### Return type

[**ComputePeriodChange**](ComputePeriodChange.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)


## UploadScores

> UploadScores200Response UploadScores(ctx, runId).IdempotencyKey(idempotencyKey).UploadScoresRequest(uploadScoresRequest).Execute()

Upload scores of completed outputs, all or none



### Example

```go
package main

import (
	"context"
	"fmt"
	"os"
	openapiclient "github.com/FormylAI/formyl-sdks/go/formylapi"
)

func main() {
	runId := "38400000-8cf0-11bd-b23e-10b96e4ef00d" // string | 
	idempotencyKey := "idempotencyKey_example" // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
	uploadScoresRequest := *openapiclient.NewUploadScoresRequest([]openapiclient.ScoreInput{*openapiclient.NewScoreInput("CaseKey_example", int64(123), "Scorer_example", openapiclient.ScoreValue{Bool: new(bool)})}) // UploadScoresRequest | 

	configuration := openapiclient.NewConfiguration()
	apiClient := openapiclient.NewAPIClient(configuration)
	resp, r, err := apiClient.DefaultAPI.UploadScores(context.Background(), runId).IdempotencyKey(idempotencyKey).UploadScoresRequest(uploadScoresRequest).Execute()
	if err != nil {
		fmt.Fprintf(os.Stderr, "Error when calling `DefaultAPI.UploadScores``: %v\n", err)
		fmt.Fprintf(os.Stderr, "Full HTTP response: %v\n", r)
	}
	// response from `UploadScores`: UploadScores200Response
	fmt.Fprintf(os.Stdout, "Response from `DefaultAPI.UploadScores`: %v\n", resp)
}
```

### Path Parameters


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
**ctx** | **context.Context** | context for authentication, logging, cancellation, deadlines, tracing, etc.
**runId** | **string** |  | 

### Other Parameters

Other parameters are passed through a pointer to a apiUploadScoresRequest struct via the builder pattern


Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------

 **idempotencyKey** | **string** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | 
 **uploadScoresRequest** | [**UploadScoresRequest**](UploadScoresRequest.md) |  | 

### Return type

[**UploadScores200Response**](UploadScores200Response.md)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints)
[[Back to Model list]](../README.md#documentation-for-models)
[[Back to README]](../README.md)

