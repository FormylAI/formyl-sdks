# formyl

formyl's public API: the API formyl's console, CLI, SDKs and MCP server use. Send an API key as `Authorization: Bearer <key>`; every operation is scoped to the key's workspace.
Each operation's description names the scope it needs (`ingest`, `read`, `write` or `admin`) and how it fails. The guides are at https://formyl.ai/docs.

For more information, please visit [https://formyl.ai](https://formyl.ai).

## Installation & Usage

### Requirements

PHP 8.3 and later, with the `json` and `mbstring` extensions.

### Composer

Installed from formyl's public repository for now. Composer reads a repository's `composer.json` only at its root, so
clone the repository, add a `path` repository pointing at its `php` directory, then require `formyl/formyl`
at `@dev`:

```sh
git clone https://github.com/FormylAI/formyl-sdks
composer config repositories.formyl path ../formyl-sdks/php
composer require formyl/formyl:@dev
```

(`../formyl-sdks/php` is the clone's `php` directory, relative to your project.)

## Getting Started

`Formyl\Client::fromEnv()` makes the client from the environment: `FORMYL_API_KEY`, an API key of your
workspace, and `FORMYL_API_URL`, the API (`https://api.formyl.ai` unless set). `new Formyl\Client(apiKey:
$key, baseUrl: $url)` takes them in code instead. Every operation is a method of the client:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

$dataset_id = 'dataset_id_example'; // string
$version = 56; // int | The version's number.
$add_cases_request = new \Formyl\Model\AddCasesRequest(); // \Formyl\Model\AddCasesRequest

try {
    $result = $client->addCases($dataset_id, $version, $add_cases_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'addCases: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}

```

## API Endpoints

All URIs are relative to *https://api.formyl.ai*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*DefaultApi* | [**addCases**](docs/Api/DefaultApi.md#addcases) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases | Add cases to a draft version, all or none
*DefaultApi* | [**addCasesFromTraces**](docs/Api/DefaultApi.md#addcasesfromtraces) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases/from-traces | Make cases of a draft version from traces
*DefaultApi* | [**addComputePeriod**](docs/Api/DefaultApi.md#addcomputeperiod) | **POST** /v1/compute/machines/{machineId}/periods | Add a time a machine ran, or runs from now, with its hourly rate
*DefaultApi* | [**archiveReviewQueue**](docs/Api/DefaultApi.md#archivereviewqueue) | **POST** /v1/review-queues/{queueId}/archive | Archive a review queue
*DefaultApi* | [**archiveScorer**](docs/Api/DefaultApi.md#archivescorer) | **POST** /v1/scorers/{scorerId}/archive | Archive a scorer, so new runs can&#39;t use it
*DefaultApi* | [**checkProviderKey**](docs/Api/DefaultApi.md#checkproviderkey) | **POST** /v1/provider-keys/{providerKeyId}/check | Whether the provider takes the key
*DefaultApi* | [**completeOutputs**](docs/Api/DefaultApi.md#completeoutputs) | **PUT** /v1/runs/{runId}/outputs | Complete outputs, reserved or not, all or none
*DefaultApi* | [**createAcceptance**](docs/Api/DefaultApi.md#createacceptance) | **POST** /v1/runs/{runId}/acceptances | Record that a result of the run passed without being proven, and why
*DefaultApi* | [**createApiKey**](docs/Api/DefaultApi.md#createapikey) | **POST** /v1/api-keys | Make an API key; the secret is shown once
*DefaultApi* | [**createComputeMachine**](docs/Api/DefaultApi.md#createcomputemachine) | **POST** /v1/compute/machines | Add a machine the workspace rents by the hour, with its first running period
*DefaultApi* | [**createDataset**](docs/Api/DefaultApi.md#createdataset) | **POST** /v1/datasets | Make a dataset, with version 1, an empty draft
*DefaultApi* | [**createDatasetVersion**](docs/Api/DefaultApi.md#createdatasetversion) | **POST** /v1/datasets/{datasetId}/versions | Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases
*DefaultApi* | [**createDecision**](docs/Api/DefaultApi.md#createdecision) | **POST** /v1/runs/{runId}/decisions | Record a check&#39;s decision on the run, with what it was decided on
*DefaultApi* | [**createOutputs**](docs/Api/DefaultApi.md#createoutputs) | **POST** /v1/runs/{runId}/outputs | Reserve outputs before running them, so each has an ID
*DefaultApi* | [**createPairing**](docs/Api/DefaultApi.md#createpairing) | **POST** /v1/pairings | The pairing of two runs by a pairwise judge, made if there is none, and judged
*DefaultApi* | [**createPlaygroundEvaluation**](docs/Api/DefaultApi.md#createplaygroundevaluation) | **POST** /v1/playground/evaluations | Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key
*DefaultApi* | [**createProject**](docs/Api/DefaultApi.md#createproject) | **POST** /v1/projects | Make a project
*DefaultApi* | [**createPromptVersion**](docs/Api/DefaultApi.md#createpromptversion) | **POST** /v1/prompts/{name}/versions | Make a prompt&#39;s next version, and the prompt with its first
*DefaultApi* | [**createProviderKey**](docs/Api/DefaultApi.md#createproviderkey) | **POST** /v1/provider-keys | Save a model key for the workspace&#39;s judges
*DefaultApi* | [**createReviewQueue**](docs/Api/DefaultApi.md#createreviewqueue) | **POST** /v1/review-queues | A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none
*DefaultApi* | [**createRun**](docs/Api/DefaultApi.md#createrun) | **POST** /v1/runs | Start a run of a dataset version; the version is frozen
*DefaultApi* | [**createScorer**](docs/Api/DefaultApi.md#createscorer) | **POST** /v1/scorers | The scorer of a definition, made if the project has none
*DefaultApi* | [**deleteCase**](docs/Api/DefaultApi.md#deletecase) | **DELETE** /v1/datasets/{datasetId}/versions/{version}/cases/{key} | Delete a case from a draft version
*DefaultApi* | [**deleteComputeMachine**](docs/Api/DefaultApi.md#deletecomputemachine) | **DELETE** /v1/compute/machines/{machineId} | Delete a machine; its periods stop applying
*DefaultApi* | [**deleteComputePeriod**](docs/Api/DefaultApi.md#deletecomputeperiod) | **DELETE** /v1/compute/machines/{machineId}/periods/{periodId} | Delete a period; its calls are priced as if the machine hadn&#39;t run then
*DefaultApi* | [**deleteDataset**](docs/Api/DefaultApi.md#deletedataset) | **DELETE** /v1/datasets/{datasetId} | Delete a dataset and its cases
*DefaultApi* | [**deleteMetric**](docs/Api/DefaultApi.md#deletemetric) | **DELETE** /v1/projects/{project}/metrics/{name} | Take a metric&#39;s declared direction away
*DefaultApi* | [**deletePrice**](docs/Api/DefaultApi.md#deleteprice) | **DELETE** /v1/prices | Stop using the workspace&#39;s own price for a model
*DefaultApi* | [**deleteProject**](docs/Api/DefaultApi.md#deleteproject) | **DELETE** /v1/projects/{projectId} | Delete a project and everything in it
*DefaultApi* | [**deletePrompt**](docs/Api/DefaultApi.md#deleteprompt) | **DELETE** /v1/prompts/{name} | Delete a prompt, its versions, labels and their record
*DefaultApi* | [**deleteProviderKey**](docs/Api/DefaultApi.md#deleteproviderkey) | **DELETE** /v1/provider-keys/{providerKeyId} | Delete a provider key
*DefaultApi* | [**deleteRun**](docs/Api/DefaultApi.md#deleterun) | **DELETE** /v1/runs/{runId} | Delete a run, its outputs and their scores
*DefaultApi* | [**deleteTrace**](docs/Api/DefaultApi.md#deletetrace) | **DELETE** /v1/traces/{traceId} | Delete one trace
*DefaultApi* | [**estimateComparison**](docs/Api/DefaultApi.md#estimatecomparison) | **GET** /v1/comparisons/estimate | How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost
*DefaultApi* | [**finishRun**](docs/Api/DefaultApi.md#finishrun) | **POST** /v1/runs/{runId}/finish | Finish a run, finished or failed
*DefaultApi* | [**getCaseComparison**](docs/Api/DefaultApi.md#getcasecomparison) | **GET** /v1/comparisons/cases | One scorer&#39;s cases in a baseline and a candidate run, by how much they changed
*DefaultApi* | [**getComparison**](docs/Api/DefaultApi.md#getcomparison) | **GET** /v1/comparisons | Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric
*DefaultApi* | [**getComputeUsage**](docs/Api/DefaultApi.md#getcomputeusage) | **GET** /v1/compute/usage | The workspace&#39;s machines&#39; settled cost by day, idle time apart
*DefaultApi* | [**getConversation**](docs/Api/DefaultApi.md#getconversation) | **GET** /v1/conversations/{conversationId} | One conversation and its traces, oldest first
*DefaultApi* | [**getDailyTotals**](docs/Api/DefaultApi.md#getdailytotals) | **GET** /v1/projects/{project}/daily-totals | A project&#39;s daily totals, summed by day or by model
*DefaultApi* | [**getDataset**](docs/Api/DefaultApi.md#getdataset) | **GET** /v1/datasets/{datasetId} | One dataset and its versions
*DefaultApi* | [**getDecision**](docs/Api/DefaultApi.md#getdecision) | **GET** /v1/decisions/{decisionId} | One decision record, whole
*DefaultApi* | [**getDeletion**](docs/Api/DefaultApi.md#getdeletion) | **GET** /v1/deletions/{deletionId} | The status of a deletion
*DefaultApi* | [**getEmailChoices**](docs/Api/DefaultApi.md#getemailchoices) | **GET** /v1/email/choices | The caller&#39;s email choices in the workspace
*DefaultApi* | [**getMe**](docs/Api/DefaultApi.md#getme) | **GET** /v1/me | The caller&#39;s workspace and role
*DefaultApi* | [**getMetricCaseComparison**](docs/Api/DefaultApi.md#getmetriccasecomparison) | **GET** /v1/comparisons/metric-cases | The cases behind a metric or a share in a baseline and a candidate run, by how much they changed
*DefaultApi* | [**getOverview**](docs/Api/DefaultApi.md#getoverview) | **GET** /v1/overview | Cost and latency over the window
*DefaultApi* | [**getPairing**](docs/Api/DefaultApi.md#getpairing) | **GET** /v1/pairings/{pairingId} | One pairing, with its counts, status and judge cost
*DefaultApi* | [**getProject**](docs/Api/DefaultApi.md#getproject) | **GET** /v1/projects/{projectId} | One project
*DefaultApi* | [**getPrompt**](docs/Api/DefaultApi.md#getprompt) | **GET** /v1/prompts/{name} | Fetch a prompt&#39;s version by label or number, as an agent does
*DefaultApi* | [**getPromptRecord**](docs/Api/DefaultApi.md#getpromptrecord) | **GET** /v1/prompts/{name}/record | A prompt&#39;s record, its labels and their last 50 moves
*DefaultApi* | [**getPromptVersion**](docs/Api/DefaultApi.md#getpromptversion) | **GET** /v1/prompts/{name}/versions/{version} | One version of a prompt
*DefaultApi* | [**getReviewQueue**](docs/Api/DefaultApi.md#getreviewqueue) | **GET** /v1/review-queues/{queueId} | One review queue, with its counts
*DefaultApi* | [**getRun**](docs/Api/DefaultApi.md#getrun) | **GET** /v1/runs/{runId} | One run, with how many outputs it has
*DefaultApi* | [**getSetup**](docs/Api/DefaultApi.md#getsetup) | **GET** /v1/setup | How far the workspace&#39;s setup has got
*DefaultApi* | [**getTrace**](docs/Api/DefaultApi.md#gettrace) | **GET** /v1/traces/{traceId} | One trace, its summary and its spans as a tree
*DefaultApi* | [**getWorkspaceUsage**](docs/Api/DefaultApi.md#getworkspaceusage) | **GET** /v1/workspace/usage | The workspace&#39;s plan, its limits and its usage
*DefaultApi* | [**listAcceptances**](docs/Api/DefaultApi.md#listacceptances) | **GET** /v1/runs/{runId}/acceptances | The run&#39;s acceptances, newest first
*DefaultApi* | [**listApiKeys**](docs/Api/DefaultApi.md#listapikeys) | **GET** /v1/api-keys | The workspace&#39;s API keys, never their secrets
*DefaultApi* | [**listCaseChanges**](docs/Api/DefaultApi.md#listcasechanges) | **GET** /v1/comparisons/case-changes | Every case&#39;s change and side for one scorer, metric or share, in one light read
*DefaultApi* | [**listCases**](docs/Api/DefaultApi.md#listcases) | **GET** /v1/datasets/{datasetId}/versions/{version}/cases | The version&#39;s cases, by key
*DefaultApi* | [**listComparableRuns**](docs/Api/DefaultApi.md#listcomparableruns) | **GET** /v1/runs/{runId}/comparable | The runs of the run&#39;s dataset, and whether each can be compared with it
*DefaultApi* | [**listComputeMachines**](docs/Api/DefaultApi.md#listcomputemachines) | **GET** /v1/compute/machines | The workspace&#39;s machines rented by the hour, each with its models and latest periods
*DefaultApi* | [**listComputePeriods**](docs/Api/DefaultApi.md#listcomputeperiods) | **GET** /v1/compute/machines/{machineId}/periods | A machine&#39;s running periods, newest first
*DefaultApi* | [**listConversations**](docs/Api/DefaultApi.md#listconversations) | **GET** /v1/conversations | The project&#39;s conversations in the window, latest activity first
*DefaultApi* | [**listDatasets**](docs/Api/DefaultApi.md#listdatasets) | **GET** /v1/datasets | The project&#39;s datasets, oldest first, each with its versions
*DefaultApi* | [**listDecisions**](docs/Api/DefaultApi.md#listdecisions) | **GET** /v1/runs/{runId}/decisions | The run&#39;s decision records, newest first
*DefaultApi* | [**listMetrics**](docs/Api/DefaultApi.md#listmetrics) | **GET** /v1/projects/{project}/metrics | A project&#39;s metrics and their directions
*DefaultApi* | [**listOutputs**](docs/Api/DefaultApi.md#listoutputs) | **GET** /v1/runs/{runId}/outputs | The run&#39;s outputs, by case key and trial
*DefaultApi* | [**listPairings**](docs/Api/DefaultApi.md#listpairings) | **GET** /v1/pairings | The project&#39;s pairings, newest first
*DefaultApi* | [**listPricedModels**](docs/Api/DefaultApi.md#listpricedmodels) | **GET** /v1/prices/models | The models a call to a provider can be priced by now, built-in and the workspace&#39;s own
*DefaultApi* | [**listPrices**](docs/Api/DefaultApi.md#listprices) | **GET** /v1/prices | The models a project used lately, each with the price that applies and its source
*DefaultApi* | [**listProjects**](docs/Api/DefaultApi.md#listprojects) | **GET** /v1/projects | The workspace&#39;s projects
*DefaultApi* | [**listPromptVersions**](docs/Api/DefaultApi.md#listpromptversions) | **GET** /v1/prompts/{name}/versions | A prompt&#39;s versions, newest first
*DefaultApi* | [**listPrompts**](docs/Api/DefaultApi.md#listprompts) | **GET** /v1/prompts | The project&#39;s prompts by name, each with its newest version and its labels
*DefaultApi* | [**listProviderKeys**](docs/Api/DefaultApi.md#listproviderkeys) | **GET** /v1/provider-keys | The workspace&#39;s provider keys, never the keys themselves
*DefaultApi* | [**listRepricings**](docs/Api/DefaultApi.md#listrepricings) | **GET** /v1/prices/repricings | The workspace&#39;s repricings of its stored spans, pending ones first
*DefaultApi* | [**listReviewQueues**](docs/Api/DefaultApi.md#listreviewqueues) | **GET** /v1/review-queues | The project&#39;s review queues, newest first
*DefaultApi* | [**listRuns**](docs/Api/DefaultApi.md#listruns) | **GET** /v1/runs | The project&#39;s runs, newest first
*DefaultApi* | [**listScorers**](docs/Api/DefaultApi.md#listscorers) | **GET** /v1/scorers | The project&#39;s scorers, oldest first
*DefaultApi* | [**listScores**](docs/Api/DefaultApi.md#listscores) | **GET** /v1/runs/{runId}/scores | The run&#39;s scores, by case key, trial, scorer and judge trial
*DefaultApi* | [**nextReviewItem**](docs/Api/DefaultApi.md#nextreviewitem) | **POST** /v1/review-queues/{queueId}/next | The next item to review, claimed for 15 minutes
*DefaultApi* | [**removePromptLabel**](docs/Api/DefaultApi.md#removepromptlabel) | **DELETE** /v1/prompts/{name}/labels/{label} | Remove a label
*DefaultApi* | [**reportBuiltinPrice**](docs/Api/DefaultApi.md#reportbuiltinprice) | **POST** /v1/prices/reports | Tell formyl a built-in price is wrong, or missing
*DefaultApi* | [**revokeApiKey**](docs/Api/DefaultApi.md#revokeapikey) | **DELETE** /v1/api-keys/{keyId} | Revoke a key
*DefaultApi* | [**searchTraces**](docs/Api/DefaultApi.md#searchtraces) | **GET** /v1/traces | Search the project&#39;s traces, newest first
*DefaultApi* | [**setEmailChoice**](docs/Api/DefaultApi.md#setemailchoice) | **PUT** /v1/email/choices/{kind} | Turn a kind of email on or off for the caller
*DefaultApi* | [**setMetric**](docs/Api/DefaultApi.md#setmetric) | **PUT** /v1/projects/{project}/metrics/{name} | Declare a metric&#39;s direction in a project
*DefaultApi* | [**setPrice**](docs/Api/DefaultApi.md#setprice) | **PUT** /v1/prices | Set the workspace&#39;s own price for a model, from a date
*DefaultApi* | [**setPromptLabel**](docs/Api/DefaultApi.md#setpromptlabel) | **PUT** /v1/prompts/{name}/labels/{label} | Point a label at a version
*DefaultApi* | [**skipReviewItem**](docs/Api/DefaultApi.md#skipreviewitem) | **POST** /v1/review-items/{itemId}/skip | Release the item and move it to the back of its queue
*DefaultApi* | [**submitVerdict**](docs/Api/DefaultApi.md#submitverdict) | **POST** /v1/review-items/{itemId}/verdict | The item&#39;s verdict, recorded once
*DefaultApi* | [**unarchiveScorer**](docs/Api/DefaultApi.md#unarchivescorer) | **POST** /v1/scorers/{scorerId}/unarchive | Unarchive a scorer, so new runs can use it again
*DefaultApi* | [**updateComputeMachine**](docs/Api/DefaultApi.md#updatecomputemachine) | **PATCH** /v1/compute/machines/{machineId} | Rename a machine, or change the models it serves
*DefaultApi* | [**updateComputePeriod**](docs/Api/DefaultApi.md#updatecomputeperiod) | **PATCH** /v1/compute/machines/{machineId}/periods/{periodId} | Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now
*DefaultApi* | [**uploadScores**](docs/Api/DefaultApi.md#uploadscores) | **POST** /v1/runs/{runId}/scores | Upload scores of completed outputs, all or none

## Models

- [Acceptance](docs/Model/Acceptance.md)
- [AcceptanceBy](docs/Model/AcceptanceBy.md)
- [AcceptanceByException](docs/Model/AcceptanceByException.md)
- [AcceptanceByLabel](docs/Model/AcceptanceByLabel.md)
- [AcceptanceFailure](docs/Model/AcceptanceFailure.md)
- [AcceptanceFailureTarget](docs/Model/AcceptanceFailureTarget.md)
- [AcceptanceInput](docs/Model/AcceptanceInput.md)
- [AcceptanceInputBy](docs/Model/AcceptanceInputBy.md)
- [AcceptanceLimit](docs/Model/AcceptanceLimit.md)
- [AcceptanceMetric](docs/Model/AcceptanceMetric.md)
- [AcceptancePullRequest](docs/Model/AcceptancePullRequest.md)
- [AcceptanceScorer](docs/Model/AcceptanceScorer.md)
- [AcceptanceWhy](docs/Model/AcceptanceWhy.md)
- [AddCases201Response](docs/Model/AddCases201Response.md)
- [AddCasesFromTraces201Response](docs/Model/AddCasesFromTraces201Response.md)
- [AddCasesFromTraces201ResponseCasesInner](docs/Model/AddCasesFromTraces201ResponseCasesInner.md)
- [AddCasesFromTraces201ResponseSkippedInner](docs/Model/AddCasesFromTraces201ResponseSkippedInner.md)
- [AddCasesFromTracesRequest](docs/Model/AddCasesFromTracesRequest.md)
- [AddCasesRequest](docs/Model/AddCasesRequest.md)
- [ApiKey](docs/Model/ApiKey.md)
- [ApiKeyCreatedBySignIn](docs/Model/ApiKeyCreatedBySignIn.md)
- [Breakdown](docs/Model/Breakdown.md)
- [BreakdownCostPerCase](docs/Model/BreakdownCostPerCase.md)
- [BreakdownOmitted](docs/Model/BreakdownOmitted.md)
- [BreakdownTraces](docs/Model/BreakdownTraces.md)
- [CandidateComparison](docs/Model/CandidateComparison.md)
- [CandidateComparisonAgentErrors](docs/Model/CandidateComparisonAgentErrors.md)
- [CandidateComparisonCases](docs/Model/CandidateComparisonCases.md)
- [CaseChange](docs/Model/CaseChange.md)
- [CaseChangeList](docs/Model/CaseChangeList.md)
- [CaseChangeListCounts](docs/Model/CaseChangeListCounts.md)
- [CaseChangeListMetric](docs/Model/CaseChangeListMetric.md)
- [CaseChangeListScorer](docs/Model/CaseChangeListScorer.md)
- [CaseChangeListShare](docs/Model/CaseChangeListShare.md)
- [CaseChangesRefused](docs/Model/CaseChangesRefused.md)
- [CaseComparison](docs/Model/CaseComparison.md)
- [CaseComparisonPage](docs/Model/CaseComparisonPage.md)
- [CaseConflict](docs/Model/CaseConflict.md)
- [CaseSide](docs/Model/CaseSide.md)
- [CaseSideTrialsInner](docs/Model/CaseSideTrialsInner.md)
- [CaseSideTrialsInnerScoresInner](docs/Model/CaseSideTrialsInnerScoresInner.md)
- [ComparableRun](docs/Model/ComparableRun.md)
- [ComparableRuns](docs/Model/ComparableRuns.md)
- [ComparableRunsRun](docs/Model/ComparableRunsRun.md)
- [Comparison](docs/Model/Comparison.md)
- [ComparisonDataset](docs/Model/ComparisonDataset.md)
- [ComparisonEstimate](docs/Model/ComparisonEstimate.md)
- [ComparisonEstimateAssumed](docs/Model/ComparisonEstimateAssumed.md)
- [ComparisonEstimatePilot](docs/Model/ComparisonEstimatePilot.md)
- [ComparisonEstimatePilotTrials](docs/Model/ComparisonEstimatePilotTrials.md)
- [ComparisonEstimateTarget](docs/Model/ComparisonEstimateTarget.md)
- [ComparisonGroup](docs/Model/ComparisonGroup.md)
- [ComparisonGroupRange](docs/Model/ComparisonGroupRange.md)
- [ComparisonRefused](docs/Model/ComparisonRefused.md)
- [CompleteOutputs200Response](docs/Model/CompleteOutputs200Response.md)
- [CompleteOutputsRequest](docs/Model/CompleteOutputsRequest.md)
- [CompletedOutput](docs/Model/CompletedOutput.md)
- [ComputeMachine](docs/Model/ComputeMachine.md)
- [ComputeMachineChange](docs/Model/ComputeMachineChange.md)
- [ComputeMachineInput](docs/Model/ComputeMachineInput.md)
- [ComputeMachineUpdate](docs/Model/ComputeMachineUpdate.md)
- [ComputeModel](docs/Model/ComputeModel.md)
- [ComputePeriod](docs/Model/ComputePeriod.md)
- [ComputePeriodChange](docs/Model/ComputePeriodChange.md)
- [ComputePeriodInput](docs/Model/ComputePeriodInput.md)
- [ComputePeriodUpdate](docs/Model/ComputePeriodUpdate.md)
- [ComputeRefusal](docs/Model/ComputeRefusal.md)
- [ComputeResettled](docs/Model/ComputeResettled.md)
- [ComputeTotals](docs/Model/ComputeTotals.md)
- [ComputeUsage](docs/Model/ComputeUsage.md)
- [ComputeUsageDay](docs/Model/ComputeUsageDay.md)
- [ComputeUsageMachinesInner](docs/Model/ComputeUsageMachinesInner.md)
- [ComputeUsagePoolsInner](docs/Model/ComputeUsagePoolsInner.md)
- [ConversationSummary](docs/Model/ConversationSummary.md)
- [CreateApiKey201Response](docs/Model/CreateApiKey201Response.md)
- [CreateApiKeyRequest](docs/Model/CreateApiKeyRequest.md)
- [CreateDatasetRequest](docs/Model/CreateDatasetRequest.md)
- [CreateDatasetVersionRequest](docs/Model/CreateDatasetVersionRequest.md)
- [CreateOutputsRequest](docs/Model/CreateOutputsRequest.md)
- [CreatePairing422Response](docs/Model/CreatePairing422Response.md)
- [CreatePairingRequest](docs/Model/CreatePairingRequest.md)
- [CreatePlaygroundEvaluationRequest](docs/Model/CreatePlaygroundEvaluationRequest.md)
- [CreateProjectRequest](docs/Model/CreateProjectRequest.md)
- [CreateReviewQueue422Response](docs/Model/CreateReviewQueue422Response.md)
- [CreateReviewQueueRequest](docs/Model/CreateReviewQueueRequest.md)
- [CreateRunRequest](docs/Model/CreateRunRequest.md)
- [CreateRunRequestGit](docs/Model/CreateRunRequestGit.md)
- [CreateScorer422Response](docs/Model/CreateScorer422Response.md)
- [CreateScorerRequest](docs/Model/CreateScorerRequest.md)
- [DailyTotals](docs/Model/DailyTotals.md)
- [DailyTotalsRow](docs/Model/DailyTotalsRow.md)
- [Dataset](docs/Model/Dataset.md)
- [DatasetVersion](docs/Model/DatasetVersion.md)
- [DecisionApi](docs/Model/DecisionApi.md)
- [DecisionClient](docs/Model/DecisionClient.md)
- [DecisionColour](docs/Model/DecisionColour.md)
- [DecisionComparison](docs/Model/DecisionComparison.md)
- [DecisionComparisonInput](docs/Model/DecisionComparisonInput.md)
- [DecisionComparisonSummary](docs/Model/DecisionComparisonSummary.md)
- [DecisionError](docs/Model/DecisionError.md)
- [DecisionLimit](docs/Model/DecisionLimit.md)
- [DecisionPolicy](docs/Model/DecisionPolicy.md)
- [DecisionPolicyFile](docs/Model/DecisionPolicyFile.md)
- [DecisionPolicyFileRole](docs/Model/DecisionPolicyFileRole.md)
- [DecisionPolicyFileSummary](docs/Model/DecisionPolicyFileSummary.md)
- [DecisionPolicySummary](docs/Model/DecisionPolicySummary.md)
- [DecisionPullRequest](docs/Model/DecisionPullRequest.md)
- [DecisionRecord](docs/Model/DecisionRecord.md)
- [DecisionRecordBy](docs/Model/DecisionRecordBy.md)
- [DecisionRecordInput](docs/Model/DecisionRecordInput.md)
- [DecisionRecordInputBy](docs/Model/DecisionRecordInputBy.md)
- [DecisionRecordSummary](docs/Model/DecisionRecordSummary.md)
- [DecisionRuns](docs/Model/DecisionRuns.md)
- [DecisionVerification](docs/Model/DecisionVerification.md)
- [DecisionsPage](docs/Model/DecisionsPage.md)
- [Deletion](docs/Model/Deletion.md)
- [DeletionStep](docs/Model/DeletionStep.md)
- [DeletionSteps](docs/Model/DeletionSteps.md)
- [EmailChoice](docs/Model/EmailChoice.md)
- [EmailChoices](docs/Model/EmailChoices.md)
- [EmailKind](docs/Model/EmailKind.md)
- [EnvironmentDifference](docs/Model/EnvironmentDifference.md)
- [ErrorBody](docs/Model/ErrorBody.md)
- [EstimateCases](docs/Model/EstimateCases.md)
- [EstimateComparison422Response](docs/Model/EstimateComparison422Response.md)
- [EstimateCost](docs/Model/EstimateCost.md)
- [EstimateCostPart](docs/Model/EstimateCostPart.md)
- [EstimateCostPerOutput](docs/Model/EstimateCostPerOutput.md)
- [EstimateCostUnpriced](docs/Model/EstimateCostUnpriced.md)
- [EstimateCount](docs/Model/EstimateCount.md)
- [EstimateLimits](docs/Model/EstimateLimits.md)
- [EstimateRange](docs/Model/EstimateRange.md)
- [EstimateRepeat](docs/Model/EstimateRepeat.md)
- [EstimateRepeats](docs/Model/EstimateRepeats.md)
- [EstimateScorer](docs/Model/EstimateScorer.md)
- [FinishRunRequest](docs/Model/FinishRunRequest.md)
- [GetComparison422Response](docs/Model/GetComparison422Response.md)
- [GetConversation200Response](docs/Model/GetConversation200Response.md)
- [GetSetup200Response](docs/Model/GetSetup200Response.md)
- [GetSetup200ResponseSteps](docs/Model/GetSetup200ResponseSteps.md)
- [GetTrace200Response](docs/Model/GetTrace200Response.md)
- [GroupMetric](docs/Model/GroupMetric.md)
- [GroupRefusal](docs/Model/GroupRefusal.md)
- [GroupShare](docs/Model/GroupShare.md)
- [GroupSharePart](docs/Model/GroupSharePart.md)
- [JudgeCost](docs/Model/JudgeCost.md)
- [ListAcceptances200Response](docs/Model/ListAcceptances200Response.md)
- [ListApiKeys200Response](docs/Model/ListApiKeys200Response.md)
- [ListCases200Response](docs/Model/ListCases200Response.md)
- [ListComputeMachines200Response](docs/Model/ListComputeMachines200Response.md)
- [ListComputePeriods200Response](docs/Model/ListComputePeriods200Response.md)
- [ListConversations200Response](docs/Model/ListConversations200Response.md)
- [ListDatasets200Response](docs/Model/ListDatasets200Response.md)
- [ListOutputs200Response](docs/Model/ListOutputs200Response.md)
- [ListPairings200Response](docs/Model/ListPairings200Response.md)
- [ListProjects200Response](docs/Model/ListProjects200Response.md)
- [ListPromptVersions200Response](docs/Model/ListPromptVersions200Response.md)
- [ListPrompts200Response](docs/Model/ListPrompts200Response.md)
- [ListProviderKeys200Response](docs/Model/ListProviderKeys200Response.md)
- [ListReviewQueues200Response](docs/Model/ListReviewQueues200Response.md)
- [ListRuns200Response](docs/Model/ListRuns200Response.md)
- [ListScorers200Response](docs/Model/ListScorers200Response.md)
- [ListScores200Response](docs/Model/ListScores200Response.md)
- [Me](docs/Model/Me.md)
- [MeKey](docs/Model/MeKey.md)
- [MeSignIn](docs/Model/MeSignIn.md)
- [MeWorkspace](docs/Model/MeWorkspace.md)
- [MetricCaseComparison](docs/Model/MetricCaseComparison.md)
- [MetricCaseComparisonPage](docs/Model/MetricCaseComparisonPage.md)
- [MetricCaseComparisonPageMetric](docs/Model/MetricCaseComparisonPageMetric.md)
- [MetricCaseComparisonPageShare](docs/Model/MetricCaseComparisonPageShare.md)
- [MetricCaseRefused](docs/Model/MetricCaseRefused.md)
- [MetricCaseSide](docs/Model/MetricCaseSide.md)
- [MetricCaseSideTrialsInner](docs/Model/MetricCaseSideTrialsInner.md)
- [MetricComparison](docs/Model/MetricComparison.md)
- [MetricDeclaration](docs/Model/MetricDeclaration.md)
- [MetricDifference](docs/Model/MetricDifference.md)
- [MetricDirectionRefusal](docs/Model/MetricDirectionRefusal.md)
- [MetricPooled](docs/Model/MetricPooled.md)
- [MetricRatio](docs/Model/MetricRatio.md)
- [MetricRefusal](docs/Model/MetricRefusal.md)
- [ModelBreakdown](docs/Model/ModelBreakdown.md)
- [ModelCase](docs/Model/ModelCase.md)
- [ModelMachine](docs/Model/ModelMachine.md)
- [ModelPrice](docs/Model/ModelPrice.md)
- [ModelTotals](docs/Model/ModelTotals.md)
- [ModelUsage](docs/Model/ModelUsage.md)
- [NewCase](docs/Model/NewCase.md)
- [NewPromptVersion](docs/Model/NewPromptVersion.md)
- [NewProviderKey](docs/Model/NewProviderKey.md)
- [NewRunSource](docs/Model/NewRunSource.md)
- [NewScore](docs/Model/NewScore.md)
- [OrderEffect](docs/Model/OrderEffect.md)
- [Output](docs/Model/Output.md)
- [OutputPair](docs/Model/OutputPair.md)
- [OutputRef](docs/Model/OutputRef.md)
- [OutputsRefused](docs/Model/OutputsRefused.md)
- [OutputsRefusedOutputsInner](docs/Model/OutputsRefusedOutputsInner.md)
- [OverLimit](docs/Model/OverLimit.md)
- [Overview](docs/Model/Overview.md)
- [OverviewBucketsInner](docs/Model/OverviewBucketsInner.md)
- [OverviewByModelInner](docs/Model/OverviewByModelInner.md)
- [OverviewByToolInner](docs/Model/OverviewByToolInner.md)
- [OverviewTotals](docs/Model/OverviewTotals.md)
- [PairCounts](docs/Model/PairCounts.md)
- [Pairing](docs/Model/Pairing.md)
- [PairingMade](docs/Model/PairingMade.md)
- [PairingRun](docs/Model/PairingRun.md)
- [PairwiseComparison](docs/Model/PairwiseComparison.md)
- [PairwiseComparisonScorer](docs/Model/PairwiseComparisonScorer.md)
- [Plan](docs/Model/Plan.md)
- [PlaygroundEvaluationRefused](docs/Model/PlaygroundEvaluationRefused.md)
- [PlaygroundEvaluationsBusy](docs/Model/PlaygroundEvaluationsBusy.md)
- [PlaygroundLimit](docs/Model/PlaygroundLimit.md)
- [PooledEstimate](docs/Model/PooledEstimate.md)
- [PooledSums](docs/Model/PooledSums.md)
- [PresentIn](docs/Model/PresentIn.md)
- [Price](docs/Model/Price.md)
- [PriceChange](docs/Model/PriceChange.md)
- [PriceChangeTiersInner](docs/Model/PriceChangeTiersInner.md)
- [PriceLimit](docs/Model/PriceLimit.md)
- [PriceListing](docs/Model/PriceListing.md)
- [PriceSource](docs/Model/PriceSource.md)
- [PriceTier](docs/Model/PriceTier.md)
- [PricedModel](docs/Model/PricedModel.md)
- [PricedModelListing](docs/Model/PricedModelListing.md)
- [Project](docs/Model/Project.md)
- [ProjectMetric](docs/Model/ProjectMetric.md)
- [ProjectMetrics](docs/Model/ProjectMetrics.md)
- [PromptFetched](docs/Model/PromptFetched.md)
- [PromptLabel](docs/Model/PromptLabel.md)
- [PromptLabelMove](docs/Model/PromptLabelMove.md)
- [PromptLimit](docs/Model/PromptLimit.md)
- [PromptMessage](docs/Model/PromptMessage.md)
- [PromptModel](docs/Model/PromptModel.md)
- [PromptRecord](docs/Model/PromptRecord.md)
- [PromptRefused](docs/Model/PromptRefused.md)
- [PromptSummary](docs/Model/PromptSummary.md)
- [PromptSummaryLatest](docs/Model/PromptSummaryLatest.md)
- [PromptVersion](docs/Model/PromptVersion.md)
- [PromptVersionMade](docs/Model/PromptVersionMade.md)
- [ProviderKey](docs/Model/ProviderKey.md)
- [ProviderKeyCheck](docs/Model/ProviderKeyCheck.md)
- [ProviderKeyRefused](docs/Model/ProviderKeyRefused.md)
- [ProviderName](docs/Model/ProviderName.md)
- [Rates](docs/Model/Rates.md)
- [RefusedRun](docs/Model/RefusedRun.md)
- [RefusedRunDataset](docs/Model/RefusedRunDataset.md)
- [ReportBuiltinPrice201Response](docs/Model/ReportBuiltinPrice201Response.md)
- [ReportBuiltinPriceRequest](docs/Model/ReportBuiltinPriceRequest.md)
- [Repricing](docs/Model/Repricing.md)
- [RepricingChange](docs/Model/RepricingChange.md)
- [RepricingListing](docs/Model/RepricingListing.md)
- [RepricingPrice](docs/Model/RepricingPrice.md)
- [Resettles](docs/Model/Resettles.md)
- [RetentionFloor](docs/Model/RetentionFloor.md)
- [ReviewItem](docs/Model/ReviewItem.md)
- [ReviewItemOneOf](docs/Model/ReviewItemOneOf.md)
- [ReviewItemOneOf1](docs/Model/ReviewItemOneOf1.md)
- [ReviewNext](docs/Model/ReviewNext.md)
- [ReviewProgress](docs/Model/ReviewProgress.md)
- [ReviewQueue](docs/Model/ReviewQueue.md)
- [ReviewQueueCounts](docs/Model/ReviewQueueCounts.md)
- [ReviewQueueMade](docs/Model/ReviewQueueMade.md)
- [ReviewQueueScorer](docs/Model/ReviewQueueScorer.md)
- [ReviewVerdict](docs/Model/ReviewVerdict.md)
- [Role](docs/Model/Role.md)
- [Run](docs/Model/Run.md)
- [RunDataset](docs/Model/RunDataset.md)
- [RunDetail](docs/Model/RunDetail.md)
- [RunDetailAllOfOutputs](docs/Model/RunDetailAllOfOutputs.md)
- [RunEnvironment](docs/Model/RunEnvironment.md)
- [RunFlag](docs/Model/RunFlag.md)
- [RunGit](docs/Model/RunGit.md)
- [RunIdentity](docs/Model/RunIdentity.md)
- [RunIdentityScorersInner](docs/Model/RunIdentityScorersInner.md)
- [RunLimit](docs/Model/RunLimit.md)
- [RunRef](docs/Model/RunRef.md)
- [RunRefused](docs/Model/RunRefused.md)
- [RunSource](docs/Model/RunSource.md)
- [RunStatus](docs/Model/RunStatus.md)
- [Scale](docs/Model/Scale.md)
- [Scope](docs/Model/Scope.md)
- [Score](docs/Model/Score.md)
- [ScoreLimit](docs/Model/ScoreLimit.md)
- [ScoreNamed](docs/Model/ScoreNamed.md)
- [ScoreRef](docs/Model/ScoreRef.md)
- [ScoreValueType](docs/Model/ScoreValueType.md)
- [Scorer](docs/Model/Scorer.md)
- [ScorerComparison](docs/Model/ScorerComparison.md)
- [ScorerKind](docs/Model/ScorerKind.md)
- [ScoresRefused](docs/Model/ScoresRefused.md)
- [SearchTraces200Response](docs/Model/SearchTraces200Response.md)
- [SetEmailChoiceRequest](docs/Model/SetEmailChoiceRequest.md)
- [SetPromptLabelRequest](docs/Model/SetPromptLabelRequest.md)
- [ShareComparison](docs/Model/ShareComparison.md)
- [ShareRefusal](docs/Model/ShareRefusal.md)
- [SpanCompute](docs/Model/SpanCompute.md)
- [SpanMachine](docs/Model/SpanMachine.md)
- [SpanView](docs/Model/SpanView.md)
- [SubmitVerdict409Response](docs/Model/SubmitVerdict409Response.md)
- [SubmitVerdict422Response](docs/Model/SubmitVerdict422Response.md)
- [SubmitVerdictRequest](docs/Model/SubmitVerdictRequest.md)
- [Thinking](docs/Model/Thinking.md)
- [ThresholdRefusal](docs/Model/ThresholdRefusal.md)
- [ToolBreakdown](docs/Model/ToolBreakdown.md)
- [ToolTotals](docs/Model/ToolTotals.md)
- [TraceLinks](docs/Model/TraceLinks.md)
- [TraceMetric](docs/Model/TraceMetric.md)
- [TraceNotFound](docs/Model/TraceNotFound.md)
- [TraceSummary](docs/Model/TraceSummary.md)
- [TraceSummaryToolsInner](docs/Model/TraceSummaryToolsInner.md)
- [UploadScores200Response](docs/Model/UploadScores200Response.md)
- [UploadScoresRequest](docs/Model/UploadScoresRequest.md)
- [UsageDay](docs/Model/UsageDay.md)
- [Verdict](docs/Model/Verdict.md)
- [VerdictLimitBound](docs/Model/VerdictLimitBound.md)
- [VerdictSignTest](docs/Model/VerdictSignTest.md)
- [WinRate](docs/Model/WinRate.md)
- [WorkspaceUsage](docs/Model/WorkspaceUsage.md)
- [WorkspaceUsageLimits](docs/Model/WorkspaceUsageLimits.md)
- [WorkspaceUsagePeriod](docs/Model/WorkspaceUsagePeriod.md)


## Authorization
### bearer

- **Type**: Bearer authentication

`Formyl\Client` sends the API key as `Authorization: Bearer <key>`.

## Author

support@formyl.ai

## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `1.67.0`
    - Package version: `0.1.0`
    - Generator version: `7.28.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
