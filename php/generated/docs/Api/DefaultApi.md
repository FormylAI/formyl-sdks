# Formyl\DefaultApi



`Formyl\Client` is this class: `Formyl\Client::fromEnv()` makes it from `FORMYL_API_KEY` and
`FORMYL_API_URL`. All URIs are relative to https://api.formyl.ai, or to `FORMYL_API_URL` when it is set.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addCases()**](DefaultApi.md#addcases) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases | Add cases to a draft version, all or none |
| [**addCasesFromTraces()**](DefaultApi.md#addcasesfromtraces) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases/from-traces | Make cases of a draft version from traces |
| [**addComputePeriod()**](DefaultApi.md#addcomputeperiod) | **POST** /v1/compute/machines/{machineId}/periods | Add a time a machine ran, or runs from now, with its hourly rate |
| [**archiveReviewQueue()**](DefaultApi.md#archivereviewqueue) | **POST** /v1/review-queues/{queueId}/archive | Archive a review queue |
| [**archiveScorer()**](DefaultApi.md#archivescorer) | **POST** /v1/scorers/{scorerId}/archive | Archive a scorer, so new runs can&#39;t use it |
| [**checkProviderKey()**](DefaultApi.md#checkproviderkey) | **POST** /v1/provider-keys/{providerKeyId}/check | Whether the provider takes the key |
| [**completeOutputs()**](DefaultApi.md#completeoutputs) | **PUT** /v1/runs/{runId}/outputs | Complete outputs, reserved or not, all or none |
| [**createAcceptance()**](DefaultApi.md#createacceptance) | **POST** /v1/runs/{runId}/acceptances | Record that a result of the run passed without being proven, and why |
| [**createApiKey()**](DefaultApi.md#createapikey) | **POST** /v1/api-keys | Make an API key; the secret is shown once |
| [**createComputeMachine()**](DefaultApi.md#createcomputemachine) | **POST** /v1/compute/machines | Add a machine the workspace rents by the hour, with its first running period |
| [**createDataset()**](DefaultApi.md#createdataset) | **POST** /v1/datasets | Make a dataset, with version 1, an empty draft |
| [**createDatasetVersion()**](DefaultApi.md#createdatasetversion) | **POST** /v1/datasets/{datasetId}/versions | Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases |
| [**createDecision()**](DefaultApi.md#createdecision) | **POST** /v1/runs/{runId}/decisions | Record a check&#39;s decision on the run, with what it was decided on |
| [**createOutputs()**](DefaultApi.md#createoutputs) | **POST** /v1/runs/{runId}/outputs | Reserve outputs before running them, so each has an ID |
| [**createPairing()**](DefaultApi.md#createpairing) | **POST** /v1/pairings | The pairing of two runs by a pairwise judge, made if there is none, and judged |
| [**createPlaygroundEvaluation()**](DefaultApi.md#createplaygroundevaluation) | **POST** /v1/playground/evaluations | Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key |
| [**createProject()**](DefaultApi.md#createproject) | **POST** /v1/projects | Make a project |
| [**createPromptVersion()**](DefaultApi.md#createpromptversion) | **POST** /v1/prompts/{name}/versions | Make a prompt&#39;s next version, and the prompt with its first |
| [**createProviderKey()**](DefaultApi.md#createproviderkey) | **POST** /v1/provider-keys | Save a model key for the workspace&#39;s judges |
| [**createReviewQueue()**](DefaultApi.md#createreviewqueue) | **POST** /v1/review-queues | A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none |
| [**createRun()**](DefaultApi.md#createrun) | **POST** /v1/runs | Start a run of a dataset version; the version is frozen |
| [**createScorer()**](DefaultApi.md#createscorer) | **POST** /v1/scorers | The scorer of a definition, made if the project has none |
| [**deleteCase()**](DefaultApi.md#deletecase) | **DELETE** /v1/datasets/{datasetId}/versions/{version}/cases/{key} | Delete a case from a draft version |
| [**deleteComputeMachine()**](DefaultApi.md#deletecomputemachine) | **DELETE** /v1/compute/machines/{machineId} | Delete a machine; its periods stop applying |
| [**deleteComputePeriod()**](DefaultApi.md#deletecomputeperiod) | **DELETE** /v1/compute/machines/{machineId}/periods/{periodId} | Delete a period; its calls are priced as if the machine hadn&#39;t run then |
| [**deleteDataset()**](DefaultApi.md#deletedataset) | **DELETE** /v1/datasets/{datasetId} | Delete a dataset and its cases |
| [**deleteMetric()**](DefaultApi.md#deletemetric) | **DELETE** /v1/projects/{project}/metrics/{name} | Take a metric&#39;s declared direction away |
| [**deletePrice()**](DefaultApi.md#deleteprice) | **DELETE** /v1/prices | Stop using the workspace&#39;s own price for a model |
| [**deleteProject()**](DefaultApi.md#deleteproject) | **DELETE** /v1/projects/{projectId} | Delete a project and everything in it |
| [**deletePrompt()**](DefaultApi.md#deleteprompt) | **DELETE** /v1/prompts/{name} | Delete a prompt, its versions, labels and their record |
| [**deleteProviderKey()**](DefaultApi.md#deleteproviderkey) | **DELETE** /v1/provider-keys/{providerKeyId} | Delete a provider key |
| [**deleteRun()**](DefaultApi.md#deleterun) | **DELETE** /v1/runs/{runId} | Delete a run, its outputs and their scores |
| [**deleteTrace()**](DefaultApi.md#deletetrace) | **DELETE** /v1/traces/{traceId} | Delete one trace |
| [**estimateComparison()**](DefaultApi.md#estimatecomparison) | **GET** /v1/comparisons/estimate | How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost |
| [**finishRun()**](DefaultApi.md#finishrun) | **POST** /v1/runs/{runId}/finish | Finish a run, finished or failed |
| [**getCaseComparison()**](DefaultApi.md#getcasecomparison) | **GET** /v1/comparisons/cases | One scorer&#39;s cases in a baseline and a candidate run, by how much they changed |
| [**getComparison()**](DefaultApi.md#getcomparison) | **GET** /v1/comparisons | Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric |
| [**getComputeUsage()**](DefaultApi.md#getcomputeusage) | **GET** /v1/compute/usage | The workspace&#39;s machines&#39; settled cost by day, idle time apart |
| [**getConversation()**](DefaultApi.md#getconversation) | **GET** /v1/conversations/{conversationId} | One conversation and its traces, oldest first |
| [**getDailyTotals()**](DefaultApi.md#getdailytotals) | **GET** /v1/projects/{project}/daily-totals | A project&#39;s daily totals, summed by day or by model |
| [**getDataset()**](DefaultApi.md#getdataset) | **GET** /v1/datasets/{datasetId} | One dataset and its versions |
| [**getDecision()**](DefaultApi.md#getdecision) | **GET** /v1/decisions/{decisionId} | One decision record, whole |
| [**getDeletion()**](DefaultApi.md#getdeletion) | **GET** /v1/deletions/{deletionId} | The status of a deletion |
| [**getEmailChoices()**](DefaultApi.md#getemailchoices) | **GET** /v1/email/choices | The caller&#39;s email choices in the workspace |
| [**getMe()**](DefaultApi.md#getme) | **GET** /v1/me | The caller&#39;s workspace and role |
| [**getMetricCaseComparison()**](DefaultApi.md#getmetriccasecomparison) | **GET** /v1/comparisons/metric-cases | The cases behind a metric or a share in a baseline and a candidate run, by how much they changed |
| [**getOverview()**](DefaultApi.md#getoverview) | **GET** /v1/overview | Cost and latency over the window |
| [**getPairing()**](DefaultApi.md#getpairing) | **GET** /v1/pairings/{pairingId} | One pairing, with its counts, status and judge cost |
| [**getProject()**](DefaultApi.md#getproject) | **GET** /v1/projects/{projectId} | One project |
| [**getPrompt()**](DefaultApi.md#getprompt) | **GET** /v1/prompts/{name} | Fetch a prompt&#39;s version by label or number, as an agent does |
| [**getPromptRecord()**](DefaultApi.md#getpromptrecord) | **GET** /v1/prompts/{name}/record | A prompt&#39;s record, its labels and their last 50 moves |
| [**getPromptVersion()**](DefaultApi.md#getpromptversion) | **GET** /v1/prompts/{name}/versions/{version} | One version of a prompt |
| [**getReviewQueue()**](DefaultApi.md#getreviewqueue) | **GET** /v1/review-queues/{queueId} | One review queue, with its counts |
| [**getRun()**](DefaultApi.md#getrun) | **GET** /v1/runs/{runId} | One run, with how many outputs it has |
| [**getSetup()**](DefaultApi.md#getsetup) | **GET** /v1/setup | How far the workspace&#39;s setup has got |
| [**getTrace()**](DefaultApi.md#gettrace) | **GET** /v1/traces/{traceId} | One trace, its summary and its spans as a tree |
| [**getWorkspaceUsage()**](DefaultApi.md#getworkspaceusage) | **GET** /v1/workspace/usage | The workspace&#39;s plan, its limits and its usage |
| [**listAcceptances()**](DefaultApi.md#listacceptances) | **GET** /v1/runs/{runId}/acceptances | The run&#39;s acceptances, newest first |
| [**listApiKeys()**](DefaultApi.md#listapikeys) | **GET** /v1/api-keys | The workspace&#39;s API keys, never their secrets |
| [**listCaseChanges()**](DefaultApi.md#listcasechanges) | **GET** /v1/comparisons/case-changes | Every case&#39;s change and side for one scorer, metric or share, in one light read |
| [**listCases()**](DefaultApi.md#listcases) | **GET** /v1/datasets/{datasetId}/versions/{version}/cases | The version&#39;s cases, by key |
| [**listComparableRuns()**](DefaultApi.md#listcomparableruns) | **GET** /v1/runs/{runId}/comparable | The runs of the run&#39;s dataset, and whether each can be compared with it |
| [**listComputeMachines()**](DefaultApi.md#listcomputemachines) | **GET** /v1/compute/machines | The workspace&#39;s machines rented by the hour, each with its models and latest periods |
| [**listComputePeriods()**](DefaultApi.md#listcomputeperiods) | **GET** /v1/compute/machines/{machineId}/periods | A machine&#39;s running periods, newest first |
| [**listConversations()**](DefaultApi.md#listconversations) | **GET** /v1/conversations | The project&#39;s conversations in the window, latest activity first |
| [**listDatasets()**](DefaultApi.md#listdatasets) | **GET** /v1/datasets | The project&#39;s datasets, oldest first, each with its versions |
| [**listDecisions()**](DefaultApi.md#listdecisions) | **GET** /v1/runs/{runId}/decisions | The run&#39;s decision records, newest first |
| [**listMetrics()**](DefaultApi.md#listmetrics) | **GET** /v1/projects/{project}/metrics | A project&#39;s metrics and their directions |
| [**listOutputs()**](DefaultApi.md#listoutputs) | **GET** /v1/runs/{runId}/outputs | The run&#39;s outputs, by case key and trial |
| [**listPairings()**](DefaultApi.md#listpairings) | **GET** /v1/pairings | The project&#39;s pairings, newest first |
| [**listPricedModels()**](DefaultApi.md#listpricedmodels) | **GET** /v1/prices/models | The models a call to a provider can be priced by now, built-in and the workspace&#39;s own |
| [**listPrices()**](DefaultApi.md#listprices) | **GET** /v1/prices | The models a project used lately, each with the price that applies and its source |
| [**listProjects()**](DefaultApi.md#listprojects) | **GET** /v1/projects | The workspace&#39;s projects |
| [**listPromptVersions()**](DefaultApi.md#listpromptversions) | **GET** /v1/prompts/{name}/versions | A prompt&#39;s versions, newest first |
| [**listPrompts()**](DefaultApi.md#listprompts) | **GET** /v1/prompts | The project&#39;s prompts by name, each with its newest version and its labels |
| [**listProviderKeys()**](DefaultApi.md#listproviderkeys) | **GET** /v1/provider-keys | The workspace&#39;s provider keys, never the keys themselves |
| [**listRepricings()**](DefaultApi.md#listrepricings) | **GET** /v1/prices/repricings | The workspace&#39;s repricings of its stored spans, pending ones first |
| [**listReviewQueues()**](DefaultApi.md#listreviewqueues) | **GET** /v1/review-queues | The project&#39;s review queues, newest first |
| [**listRuns()**](DefaultApi.md#listruns) | **GET** /v1/runs | The project&#39;s runs, newest first |
| [**listScorers()**](DefaultApi.md#listscorers) | **GET** /v1/scorers | The project&#39;s scorers, oldest first |
| [**listScores()**](DefaultApi.md#listscores) | **GET** /v1/runs/{runId}/scores | The run&#39;s scores, by case key, trial, scorer and judge trial |
| [**nextReviewItem()**](DefaultApi.md#nextreviewitem) | **POST** /v1/review-queues/{queueId}/next | The next item to review, claimed for 15 minutes |
| [**removePromptLabel()**](DefaultApi.md#removepromptlabel) | **DELETE** /v1/prompts/{name}/labels/{label} | Remove a label |
| [**reportBuiltinPrice()**](DefaultApi.md#reportbuiltinprice) | **POST** /v1/prices/reports | Tell formyl a built-in price is wrong, or missing |
| [**revokeApiKey()**](DefaultApi.md#revokeapikey) | **DELETE** /v1/api-keys/{keyId} | Revoke a key |
| [**searchTraces()**](DefaultApi.md#searchtraces) | **GET** /v1/traces | Search the project&#39;s traces, newest first |
| [**setEmailChoice()**](DefaultApi.md#setemailchoice) | **PUT** /v1/email/choices/{kind} | Turn a kind of email on or off for the caller |
| [**setMetric()**](DefaultApi.md#setmetric) | **PUT** /v1/projects/{project}/metrics/{name} | Declare a metric&#39;s direction in a project |
| [**setPrice()**](DefaultApi.md#setprice) | **PUT** /v1/prices | Set the workspace&#39;s own price for a model, from a date |
| [**setPromptLabel()**](DefaultApi.md#setpromptlabel) | **PUT** /v1/prompts/{name}/labels/{label} | Point a label at a version |
| [**skipReviewItem()**](DefaultApi.md#skipreviewitem) | **POST** /v1/review-items/{itemId}/skip | Release the item and move it to the back of its queue |
| [**submitVerdict()**](DefaultApi.md#submitverdict) | **POST** /v1/review-items/{itemId}/verdict | The item&#39;s verdict, recorded once |
| [**unarchiveScorer()**](DefaultApi.md#unarchivescorer) | **POST** /v1/scorers/{scorerId}/unarchive | Unarchive a scorer, so new runs can use it again |
| [**updateComputeMachine()**](DefaultApi.md#updatecomputemachine) | **PATCH** /v1/compute/machines/{machineId} | Rename a machine, or change the models it serves |
| [**updateComputePeriod()**](DefaultApi.md#updatecomputeperiod) | **PATCH** /v1/compute/machines/{machineId}/periods/{periodId} | Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now |
| [**uploadScores()**](DefaultApi.md#uploadscores) | **POST** /v1/runs/{runId}/scores | Upload scores of completed outputs, all or none |


## `addCases()`

> `addCases($dataset_id, $version, $add_cases_request): \Formyl\Model\AddCases201Response`

Add cases to a draft version, all or none

Needs the `write` scope. Up to 2,000 cases a request, each at most 256 KiB (the JSON text of its `input`, and of its `expected` and `metadata` when given), and up to 50,000 in a version; the request body is at most 32 MiB. Over any limit the request is refused whole with 413 naming the limit. A key is unique in its version: a key the version holds, or one sent twice, refuses the request with 409 `duplicate_key` naming the keys (so a request retried after a lost answer names all of its keys). A frozen version (one a run has used) is 409 `version_frozen`: make a new version from it.

### Example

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

`$client->addCasesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->addCasesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |
| **version** | **int**| The version&#39;s number. | |
| **add_cases_request** | [**\Formyl\Model\AddCasesRequest**](../Model/AddCasesRequest.md)|  | |

### Return type

[**\Formyl\Model\AddCases201Response**](../Model/AddCases201Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addCasesFromTraces()`

> `addCasesFromTraces($dataset_id, $version, $add_cases_from_traces_request): \Formyl\Model\AddCasesFromTraces201Response`

Make cases of a draft version from traces

Needs the `read` and `write` scopes. Each trace of the project named (the dataset's own when `project` is left out) in the caller's workspace becomes a case: its input is the trace's root input (what its root span records, as its dialect reads it: GenAI's `gen_ai.input.messages`, the AI SDK's `ai.prompt`, OpenInference's `input.value`, OpenLLMetry's entity input), `expected` null, `metadata` empty, `source` `trace` and `traceId` the trace's. Up to 500 trace IDs a request (413 `too_many_traces`); a trace ID sent twice is one. Each case's key is its trace ID, or with `keyFrom: \"metadata.<k>\"` the trace's metadata value of key `k`: the trace's summary metadata (its root span's string attributes and any span's `formyl.metadata.<k>` attribute), which keeps only values of at most 256 bytes, so only those can key a case. Traces no case is made of are answered in `skipped`, with the reason (below), and the rest are made: never an empty case, a case of part of an input, or one keyed by something else. A trace is one case of a version: a trace that already has one is skipped (`already_in_version`), so the same request again adds nothing and refuses nothing. A trace not found in the project (another project's or workspace's, deleted, unknown, or not arrived yet) refuses the request whole with 404 `trace_not_found` naming the trace IDs. The cases follow `addCases`' rules, all or none: a case over 256 KiB is 413 `case_too_large` naming its key (a string input near 256 KiB can pass it once JSON-encoded, its quotes and escapes counted), the inputs together over 32 MiB are 413 `request_too_large`, a key the version holds (from another case) or that two traces share is 409 `duplicate_key` naming the keys and the traces, over 50,000 cases in the version is 413 `too_many_cases_in_version`, and a frozen version is 409 `version_frozen`. 503 `unavailable` with Retry-After when the traces could not be read, including while a deploy still runs a query from before eval-traces 1.1.0 (it can't say an input was cut, nor read metadata), or when reading the traces takes over 45 seconds altogether; nothing was added, and sending the same request again is safe (the traces made into cases meanwhile, if any, are skipped `already_in_version`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string
$version = 56; // int | The version's number.
$add_cases_from_traces_request = new \Formyl\Model\AddCasesFromTracesRequest(); // \Formyl\Model\AddCasesFromTracesRequest

try {
    $result = $client->addCasesFromTraces($dataset_id, $version, $add_cases_from_traces_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'addCasesFromTraces: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->addCasesFromTracesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->addCasesFromTracesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |
| **version** | **int**| The version&#39;s number. | |
| **add_cases_from_traces_request** | [**\Formyl\Model\AddCasesFromTracesRequest**](../Model/AddCasesFromTracesRequest.md)|  | |

### Return type

[**\Formyl\Model\AddCasesFromTraces201Response**](../Model/AddCasesFromTraces201Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addComputePeriod()`

> `addComputePeriod($machine_id, $compute_period_input): \Formyl\Model\ComputePeriodChange`

Add a time a machine ran, or runs from now, with its hourly rate

Owners only, as createComputeMachine (1.48.0). A machine's periods never overlap (409 `period_overlap`, naming the period it would overlap); a machine has at most 2,000 (422 `too_many_periods`). The bounds as createComputeMachine's period. A new rate is a new period: end the running one (updateComputePeriod's `to`) and add one from then. 201 with the period and the times whose calls are settled again (`resettles`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).
$compute_period_input = new \Formyl\Model\ComputePeriodInput(); // \Formyl\Model\ComputePeriodInput

try {
    $result = $client->addComputePeriod($machine_id, $compute_period_input);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'addComputePeriod: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->addComputePeriodWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->addComputePeriodAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |
| **compute_period_input** | [**\Formyl\Model\ComputePeriodInput**](../Model/ComputePeriodInput.md)|  | |

### Return type

[**\Formyl\Model\ComputePeriodChange**](../Model/ComputePeriodChange.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `archiveReviewQueue()`

> `archiveReviewQueue($queue_id): \Formyl\Model\ReviewQueue`

Archive a review queue

Needs the `write` scope (1.20.0). An archived queue gives out no item and takes no verdict (409 `queue_archived`); its verdicts stay. Another queue of the same scorer and run (or runs) can then be made, its items the outputs (or pairs) with no verdict yet. Archiving an archived queue changes nothing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$queue_id = 'queue_id_example'; // string

try {
    $result = $client->archiveReviewQueue($queue_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'archiveReviewQueue: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->archiveReviewQueueWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->archiveReviewQueueAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **queue_id** | **string**|  | |

### Return type

[**\Formyl\Model\ReviewQueue**](../Model/ReviewQueue.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `archiveScorer()`

> `archiveScorer($scorer_id): \Formyl\Model\Scorer`

Archive a scorer, so new runs can't use it

Owners only: a signed-in owner, or an `admin` key that an owner made (403 `owner_required`; a key without `admin` is 403 `forbidden_scope`, a key limited to another project 403 `forbidden_project`), while its maker is still an owner (403 `key_creator_not_owner` once they are a member or have left, 1.45.0). An archived scorer is left out of listScorers unless `archived=true`, and createRun refuses it (422 `scorer_archived`). Scorers are never deleted: the runs made before keep it, with their scores, their check scoring and their comparisons. Idempotent: archiving an archived scorer answers it as it is, `archivedAt` the first time (1.14.0).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$scorer_id = 'scorer_id_example'; // string

try {
    $result = $client->archiveScorer($scorer_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'archiveScorer: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->archiveScorerWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->archiveScorerAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scorer_id** | **string**|  | |

### Return type

[**\Formyl\Model\Scorer**](../Model/Scorer.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkProviderKey()`

> `checkProviderKey($provider_key_id): \Formyl\Model\ProviderKeyCheck`

Whether the provider takes the key

Needs the `read` scope; any member. formyl lists the provider's models with the key (Anthropic's, OpenAI's or the endpoint's `/models`, Google's `v1beta/models`), from its own servers, within 10 seconds, and answers `ok` true when the provider answers 200. Otherwise `ok` is false with `reason`: `provider_refused` (the provider's 4xx, such as 401 for a wrong or revoked key, with its `status`), `provider_unavailable` (a 429, a 5xx with its `status`, a timeout, no connection, or a lookup that failed for the provider's own host or failed for now) or `endpoint_refused` (an endpoint at an address formyl doesn't call, a redirect, or an OpenAI-compatible endpoint's host with no address). The provider's answer itself is never passed on. 404 for a key the workspace hasn't got.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$provider_key_id = 'provider_key_id_example'; // string

try {
    $result = $client->checkProviderKey($provider_key_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'checkProviderKey: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->checkProviderKeyWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->checkProviderKeyAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **provider_key_id** | **string**|  | |

### Return type

[**\Formyl\Model\ProviderKeyCheck**](../Model/ProviderKeyCheck.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `completeOutputs()`

> `completeOutputs($run_id, $idempotency_key, $complete_outputs_request): \Formyl\Model\CompleteOutputs200Response`

Complete outputs, reserved or not, all or none

Needs the `write` scope and an `Idempotency-Key`, which is kept, for its run, on each output it completes. An output is completed once. A request naming an output already completed with the same values answers as if it had completed it, and changes nothing: so a request sent again after a lost answer (under the same key or a new one) answers the same. With other values it is 409: `idempotency_key_reused` when this key completed it (the key was sent with another body), `output_complete` otherwise. Up to 2,000 outputs a request, each at most 256 KiB (the JSON text of its outcome, error and metrics), the body at most 32 MiB: over a limit, 413 naming it. Metrics are finite numbers: NaN and infinity (as Python's json writes them, bare, or a number too big) are 422 `metric_not_finite`, and in an outcome 422 `outcome_not_finite`. Outputs can be completed after the run is finished. Answers each output's ID, in the order sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
$complete_outputs_request = new \Formyl\Model\CompleteOutputsRequest(); // \Formyl\Model\CompleteOutputsRequest

try {
    $result = $client->completeOutputs($run_id, $idempotency_key, $complete_outputs_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'completeOutputs: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->completeOutputsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->completeOutputsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **idempotency_key** | **string**| Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **complete_outputs_request** | [**\Formyl\Model\CompleteOutputsRequest**](../Model/CompleteOutputsRequest.md)|  | |

### Return type

[**\Formyl\Model\CompleteOutputs200Response**](../Model/CompleteOutputs200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAcceptance()`

> `createAcceptance($run_id, $idempotency_key, $acceptance_input): \Formyl\Model\Acceptance`

Record that a result of the run passed without being proven, and why

Needs the `write` scope and an `Idempotency-Key`. 1.38.0. `why` says how it passed: `accepted` (a person accepted it with the `formyl: accept` label; `by` is `label` with their login), `exception` (an exception in the policy file let it pass; `by` is `exception` with the file's path and the exception's line), `no_baseline` (there was no baseline to compare against) or `warn_mode` (the policy file's mode is `warn`); `by` is null for the last two, and any other `by` is 400 `bad_request`. `failures` says what failed and was let pass: at most 200, each `text` at most 1,000 characters (UTF-16 code units). A key's record names the key (`keyId`). The first request with an `Idempotency-Key` records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 acceptances: past that, a new one is 409 `too_many_acceptances`, while a repeat of a key already recorded still answers its record.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
$acceptance_input = new \Formyl\Model\AcceptanceInput(); // \Formyl\Model\AcceptanceInput

try {
    $result = $client->createAcceptance($run_id, $idempotency_key, $acceptance_input);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createAcceptance: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createAcceptanceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createAcceptanceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **idempotency_key** | **string**| Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **acceptance_input** | [**\Formyl\Model\AcceptanceInput**](../Model/AcceptanceInput.md)|  | |

### Return type

[**\Formyl\Model\Acceptance**](../Model/Acceptance.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createApiKey()`

> `createApiKey($create_api_key_request): \Formyl\Model\CreateApiKey201Response`

Make an API key; the secret is shown once

Needs the `admin` scope (a session has it). 1.34.0: a CLI sign-in makes keys of one project only (400 `project_required` without `projectId`) and never an `admin` one (403 `session_required`); the key records the sign-in (`createdBySignIn`) and is revoked with it unless the person keeps it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_api_key_request = new \Formyl\Model\CreateApiKeyRequest(); // \Formyl\Model\CreateApiKeyRequest

try {
    $result = $client->createApiKey($create_api_key_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createApiKey: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createApiKeyWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createApiKeyAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_api_key_request** | [**\Formyl\Model\CreateApiKeyRequest**](../Model/CreateApiKeyRequest.md)|  | |

### Return type

[**\Formyl\Model\CreateApiKey201Response**](../Model/CreateApiKey201Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createComputeMachine()`

> `createComputeMachine($compute_machine_input): \Formyl\Model\ComputeMachineChange`

Add a machine the workspace rents by the hour, with its first running period

Owners only: a signed-in owner, or an `admin` key of the whole workspace that an owner made, while its maker is still an owner, as setPrice (403 `owner_required`, `key_creator_not_owner`, `forbidden_scope`, or `forbidden_project` for a key limited to a project) (1.48.0). A name is unique among the workspace's machines (409 `name_taken`). A workspace has at most 50 machines (422 `too_many_machines`), a machine serves 1 to 20 models, and a model is served by at most 10 machines, counting each whose models claim its calls by the prices rule (422 `too_many_machines_for_model`, naming it). A period starts no earlier than the workspace's retained data and no later than a day from now (422 `period_out_of_range`, with `earliest` and `latest`), and ends after it starts (422 `invalid_period`); without `to` it is running now. 201 with the machine and the times whose calls are settled again (`resettles`): its period's, and when it joins a pool (machines whose models claim one call share their cost), every period of the pool's machines; null when neither.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$compute_machine_input = new \Formyl\Model\ComputeMachineInput(); // \Formyl\Model\ComputeMachineInput

try {
    $result = $client->createComputeMachine($compute_machine_input);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createComputeMachine: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createComputeMachineWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createComputeMachineAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **compute_machine_input** | [**\Formyl\Model\ComputeMachineInput**](../Model/ComputeMachineInput.md)|  | |

### Return type

[**\Formyl\Model\ComputeMachineChange**](../Model/ComputeMachineChange.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createDataset()`

> `createDataset($create_dataset_request): \Formyl\Model\Dataset`

Make a dataset, with version 1, an empty draft

Needs the `write` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_dataset_request = new \Formyl\Model\CreateDatasetRequest(); // \Formyl\Model\CreateDatasetRequest

try {
    $result = $client->createDataset($create_dataset_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createDataset: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createDatasetWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createDatasetAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_dataset_request** | [**\Formyl\Model\CreateDatasetRequest**](../Model/CreateDatasetRequest.md)|  | |

### Return type

[**\Formyl\Model\Dataset**](../Model/Dataset.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createDatasetVersion()`

> `createDatasetVersion($dataset_id, $create_dataset_version_request): \Formyl\Model\DatasetVersion`

Make the dataset's next version, a draft, empty or a copy of another version's cases

Needs the `write` scope. Versions are numbered 1, 2, … in the order they are made.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string
// Optional, by name: create_dataset_version_request (see Parameters).

try {
    $result = $client->createDatasetVersion($dataset_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createDatasetVersion: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createDatasetVersionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createDatasetVersionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |
| **create_dataset_version_request** | [**\Formyl\Model\CreateDatasetVersionRequest**](../Model/CreateDatasetVersionRequest.md)|  | [optional] |

### Return type

[**\Formyl\Model\DatasetVersion**](../Model/DatasetVersion.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createDecision()`

> `createDecision($run_id, $idempotency_key, $decision_record_input): \Formyl\Model\DecisionRecordSummary`

Record a check's decision on the run, with what it was decided on

Needs the `write` scope and an `Idempotency-Key`. 1.64.0. Records a decision a check made on the run, its candidate, with what it was decided on, so it can be read back and decided again: the colour and `why`, the decision itself (`result`), the comparison read (its body's text exactly as getComparison answered it, that text's SHA-256, the request and its `Formyl-Signature` header), the policy files, the other inputs, the pull request and the client. The record's format is `v` 1. While recording is off, the answer is 404 `decisions_off` and nothing is stored, so a client records an acceptance instead, as with an api that has no decision records. The first request with an `Idempotency-Key` records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 records: past that, a new one is 409 `too_many_decisions`, while a repeat of a key already recorded still answers its record. A body is at most 4 MiB: a client whose comparison would pass that sends its SHA-256 without its text (`leftOut` `too_large`). A comparison recorded on the run already can be sent again by its SHA-256 alone (`leftOut` `from_record`): the newest such record of the run against the same baseline lends its comparison and its signature's state; with none, the SHA-256 and the request as sent are kept, without the comparison's body or signature. A record is deleted with its run; when its baseline run is deleted, the record keeps what was decided and loses its comparison (`stripped`). It answers the record's summary, as listDecisions lists it. For a key limited to a project, a baseline run in another project is 403 `forbidden_project`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
$decision_record_input = new \Formyl\Model\DecisionRecordInput(); // \Formyl\Model\DecisionRecordInput

try {
    $result = $client->createDecision($run_id, $idempotency_key, $decision_record_input);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createDecision: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createDecisionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createDecisionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **idempotency_key** | **string**| Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **decision_record_input** | [**\Formyl\Model\DecisionRecordInput**](../Model/DecisionRecordInput.md)|  | |

### Return type

[**\Formyl\Model\DecisionRecordSummary**](../Model/DecisionRecordSummary.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createOutputs()`

> `createOutputs($run_id, $create_outputs_request): \Formyl\Model\CompleteOutputs200Response`

Reserve outputs before running them, so each has an ID

Needs the `write` scope. Up to 2,000 (case key, trial) pairs a request (413 `too_many_outputs_in_request`). A pair reserved (or completed) already answers its ID, so reserving again is safe; a pair sent twice is answered once. Trials are numbered from 1 to the run's `trials`. Answers in the order sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$create_outputs_request = new \Formyl\Model\CreateOutputsRequest(); // \Formyl\Model\CreateOutputsRequest

try {
    $result = $client->createOutputs($run_id, $create_outputs_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createOutputs: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createOutputsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createOutputsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **create_outputs_request** | [**\Formyl\Model\CreateOutputsRequest**](../Model/CreateOutputsRequest.md)|  | |

### Return type

[**\Formyl\Model\CompleteOutputs200Response**](../Model/CompleteOutputs200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPairing()`

> `createPairing($create_pairing_request): \Formyl\Model\PairingMade`

The pairing of two runs by a pairwise judge, made if there is none, and judged

Needs the `write` scope (1.19.0). `baseline` and `candidate` are two runs of one dataset version (so of one project) and `scorer` a pairwise judge of that project (a `judge` of value type `preference`). formyl judges the pairing on the team's own provider key: each pair (trial t of a case in both runs, both outputs `ok`; trial t from 1 to the smaller run's trials) in both orders, the baseline's output in A and then the candidate's, once per judge trial. A case in one run only, or with no trial `ok` in both, is counted (`notJudged`) and not judged. A run still running is judged for the outputs it has now, and the rest when it is finished (`finishRun`); outputs completed on a finished run are judged as they are completed. The same `scorer`, `baseline` and `candidate` again answer the pairing made, 200 with `made: false`, whatever has changed since. At most 10 pairings in a workspace are `judging` at once (422 `limit_pairings`, with `limit`). Each judgement's tokens and cost are stored with it and summed in the pairing's `judgeCost`. Its verdict and win rate are in each comparison of the two runs (`getComparison`'s `pairwise`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_pairing_request = new \Formyl\Model\CreatePairingRequest(); // \Formyl\Model\CreatePairingRequest

try {
    $result = $client->createPairing($create_pairing_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createPairing: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createPairingWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createPairingAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_pairing_request** | [**\Formyl\Model\CreatePairingRequest**](../Model/CreatePairingRequest.md)|  | |

### Return type

[**\Formyl\Model\PairingMade**](../Model/PairingMade.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPlaygroundEvaluation()`

> `createPlaygroundEvaluation($create_playground_evaluation_request): \Formyl\Model\Run`

Evaluate a prompt version over a dataset, its outputs generated with the team's own key

1.27.0. Needs the `write` scope; any member or key. Makes a run (`source` `playground`) of the dataset's version, `trials` times a case, scored by `scorers`, and one output per case and trial, which formyl generates: the prompt version `promptVersion` rendered with the case's input (each `{{name}}` replaced once by the input's field of that name; an input that is not an object gives no fields), sent to the version's model with its settings (`maxTokens` 1,024 when it gives none) on the workspace's provider key `providerKeyId`, from formyl's servers. The run answers `promptVersionId`, and `metadata` `{ provider, model, settings, prompt }` (`prompt` `{ name, version }`, the version's prompt and number, 1.28.0). An output is completed `ok` with the answer's text as its `outcome` and its tokens, time and cost in `metrics` (`input_tokens`, `cached_input_tokens`, `output_tokens`, `latency_ms`, and `cost_micros` when priced; a count the provider didn't report is left out), or `error` with why: a variable its case's input lacks (`missing_variable: <name>`), a request over 400,000 characters (`input_too_large`), the provider's refusal or failure (`provider_refused`, `provider_unavailable`, `provider_timeout`, `endpoint_refused`), the key deleted (`provider_key_missing`), or nothing heard for 30 minutes (`generate_lost`). Other outputs go on. Once every output is completed, the run is `finished` and its `ok` outputs are scored by its scorers (`failed`, with nothing to score, when no output was generated `ok`). `finishRun` on the run stops it: its outputs not yet generated are completed as `error` `cancelled`, and the rest are kept and scored. The name is the prompt's and version's (`<prompt> v<n>`) unless given. With `userMessage`, the test setup's user turn, each case's call is the version followed by the template as the last `user` message (a `text` version going as the `system` message), both filled from the case's input; a variable missing from either is the output's `missing_variable`, and 400,000 characters bound the two together. The run's `metadata` records the template as `userMessage`, so it is at most 64 KiB here, as `createRun` bounds a run's `metadata`, where `streamPlayground`, which keeps nothing, takes 100 KiB. The version is never changed by it. With `parseAnswer` `json` (1.28.0, \"Answer is JSON\"), each `ok` output's `outcome` is the answer read as JSON: its JSON value when the text, trimmed and one surrounding code fence stripped, parses, else that text. The run's `metadata` records it as `parseAnswer`.  Refused, nothing made: a malformed body (400); `project` as datasets name theirs (400 `project_required`, 404 `unknown_project`, 403 `forbidden_project`); a key the workspace hasn't got (404 `unknown_provider_key`); no such dataset or version (404 `unknown_dataset`, `unknown_version`; 422 `empty_version`); a prompt version not of the project (422 `unknown_prompt_version`); the scorers as `createRun` refuses them (422 `unknown_scorer`, `pairwise_scorer`, `scorer_archived`, `duplicate_scorer_name`, `too_many_scorers`); a version for another provider than the key's (422 `provider_mismatch`, with the version's `provider`); `temperature` with `topP` on an Anthropic key (422 `settings_conflict`, with `fields`); over 5 trials (422 `too_many_trials`, with `limit`); over 2,000 outputs, cases × trials (422 `limit_playground_outputs`, with `limit`); and 2 of the workspace's playground runs still generating (429 `limit_playground_runs`, with `limit`). A run counts until it finishes (by its last output, or by `finishRun`, which cancels its outputs not yet generated) or is deleted.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_playground_evaluation_request = new \Formyl\Model\CreatePlaygroundEvaluationRequest(); // \Formyl\Model\CreatePlaygroundEvaluationRequest

try {
    $result = $client->createPlaygroundEvaluation($create_playground_evaluation_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createPlaygroundEvaluation: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createPlaygroundEvaluationWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createPlaygroundEvaluationAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_playground_evaluation_request** | [**\Formyl\Model\CreatePlaygroundEvaluationRequest**](../Model/CreatePlaygroundEvaluationRequest.md)|  | |

### Return type

[**\Formyl\Model\Run**](../Model/Run.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createProject()`

> `createProject($create_project_request): \Formyl\Model\Project`

Make a project

Needs the `write` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_project_request = new \Formyl\Model\CreateProjectRequest(); // \Formyl\Model\CreateProjectRequest

try {
    $result = $client->createProject($create_project_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createProject: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createProjectWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createProjectAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_project_request** | [**\Formyl\Model\CreateProjectRequest**](../Model/CreateProjectRequest.md)|  | |

### Return type

[**\Formyl\Model\Project**](../Model/Project.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPromptVersion()`

> `createPromptVersion($name, $new_prompt_version, $project): \Formyl\Model\PromptVersionMade`

Make a prompt's next version, and the prompt with its first

Needs the `write` scope; any member or key. A version is never changed: a changed prompt is a new version, numbered 1, 2, … per prompt. The prompt is made with its first version if the project has none of that name (422 `invalid_name` for a name breaking `^[a-z0-9][a-z0-9._-]{0,99}$`). A version with the same content and model as the prompt's newest (the note aside, the model's settings in any order) is not made again: the answer is that version, 200 with `made` false. `variables` are found in the content: each `{{name}}` (spaces or tabs allowed inside the braces; a name matches `^[A-Za-z_][A-Za-z0-9_]{0,63}$`, and anything else between braces is text), each once, in the order they first appear. Limits: content (`text`, or the messages' contents together) 100 KiB as UTF-8 (413 `content_too_large`), the body 1 MiB (413 `request_too_large`); 100 messages, 50 variables, a 2,000-character note, 1,000 versions a prompt and 500 prompts a project (422 `limit_messages`, `limit_variables`, `limit_note`, `limit_versions`, `limit_prompts`), each with `limit`. Model settings out of range are 422 `invalid_model`, naming the setting in `field`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
$new_prompt_version = new \Formyl\Model\NewPromptVersion(); // \Formyl\Model\NewPromptVersion
// Optional, by name: project (see Parameters).

try {
    $result = $client->createPromptVersion($name, $new_prompt_version);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createPromptVersion: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createPromptVersionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createPromptVersionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **new_prompt_version** | [**\Formyl\Model\NewPromptVersion**](../Model/NewPromptVersion.md)|  | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\PromptVersionMade**](../Model/PromptVersionMade.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createProviderKey()`

> `createProviderKey($new_provider_key): \Formyl\Model\ProviderKey`

Save a model key for the workspace's judges

Owners only: a signed-in owner, or an `admin` key of the whole workspace that an owner made (403 `owner_required`; a key without `admin` is 403 `forbidden_scope`, a key limited to a project 403 `forbidden_project`, as provider keys are the workspace's), while its maker is still an owner (403 `key_creator_not_owner` once they are a member or have left, 1.45.0). A model key is pasted in the console: a CLI sign-in is 403 `session_required` (1.34.0). The key is encrypted under the workspace's own data key (AES-256-GCM; the data key made and kept encrypted by KMS) and never answered again: the answer, and every list, has its last four characters only. `openai_compatible` needs `baseUrl`, an HTTPS endpoint (its `/models` and `/chat/completions` are called under it) at a public address, checked when saved (422 `base_url_required` without one; 422 `endpoint_refused` with `reason` `not_https`, `blocked_address`, `unresolvable` or `invalid_url`); every other provider refuses one (422 `base_url_not_allowed`). A name is unique in the workspace (409 `name_taken`). At most 20 keys a workspace (422 `limit_provider_keys`, with `limit`). While formyl can't reach its key service the answer is 503 `unavailable` and nothing is saved; when the endpoint's lookup fails for now (EAI_AGAIN: the resolver, not the host, failed), 503 `provider_unavailable` (1.36.0), as `checkProviderKey` answers it, and nothing is saved. Both carry Retry-After: send it again then.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$new_provider_key = new \Formyl\Model\NewProviderKey(); // \Formyl\Model\NewProviderKey

try {
    $result = $client->createProviderKey($new_provider_key);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createProviderKey: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createProviderKeyWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createProviderKeyAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **new_provider_key** | [**\Formyl\Model\NewProviderKey**](../Model/NewProviderKey.md)|  | |

### Return type

[**\Formyl\Model\ProviderKey**](../Model/ProviderKey.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createReviewQueue()`

> `createReviewQueue($create_review_queue_request): \Formyl\Model\ReviewQueueMade`

A human scorer's review queue over a run, or over two runs side by side, made if there is none

Needs the `write` scope (1.20.0). `scorer` is a `human` scorer of the runs' project. With `run`, its value type is `number`, `boolean` or `label`: the queue has one item per output of the run completed `ok` that the scorer has no score of yet, and the scorer joins the run's scorers, so its verdicts are in the run's comparisons as its own scorer. With `baseline` and `candidate` (two runs of one dataset version), its value type is `preference`: the queue makes the scorer's pairing of the two runs (or finds it) and has one item per pair (trial t of a case in both runs, both outputs `ok`) the pairing has no verdict of yet; its verdicts are in the comparison's `pairwise` entry of that scorer. Items are given out in a random order fixed now. `reviewers` names the members (Clerk user IDs, each signed in to the workspace before) who get its emails; left out, every member does (any member may review any queue). The same `scorer` and `run` (or `baseline` and `candidate`) again answer the live queue, 200 with `made: false`, whatever else is sent. At most 50,000 items (422 `limit_queue_items`) and 20 reviewers (422 `limit_reviewers`). Its items are fixed now, so its runs must be finished or failed (422 `run_running`). A run's scorers have one name each, as `createRun` keeps them: a human scorer whose name another of the run's scorers has is refused (422 `duplicate_scorer_name`, with `names`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_review_queue_request = new \Formyl\Model\CreateReviewQueueRequest(); // \Formyl\Model\CreateReviewQueueRequest

try {
    $result = $client->createReviewQueue($create_review_queue_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createReviewQueue: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createReviewQueueWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createReviewQueueAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_review_queue_request** | [**\Formyl\Model\CreateReviewQueueRequest**](../Model/CreateReviewQueueRequest.md)|  | |

### Return type

[**\Formyl\Model\ReviewQueueMade**](../Model/ReviewQueueMade.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createRun()`

> `createRun($create_run_request): \Formyl\Model\Run`

Start a run of a dataset version; the version is frozen

Needs the `write` scope. The version is frozen when its first run is made: its cases never change after (addCases and deleteCase answer 409 `version_frozen`; make a new version from it). An empty version can't be run (422 `empty_version`), as freezing it would leave it empty for good. A run is `running` until `finishRun`; a run cut off partway stays `running` with the outputs it has.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_run_request = new \Formyl\Model\CreateRunRequest(); // \Formyl\Model\CreateRunRequest

try {
    $result = $client->createRun($create_run_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createRun: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createRunWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createRunAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_run_request** | [**\Formyl\Model\CreateRunRequest**](../Model/CreateRunRequest.md)|  | |

### Return type

[**\Formyl\Model\Run**](../Model/Run.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createScorer()`

> `createScorer($create_scorer_request): \Formyl\Model\Scorer`

The scorer of a definition, made if the project has none

Needs the `write` scope. A scorer's identity is its definition: its name, kind, value type and config. The same definition (its keys in any order) answers the scorer already made, 200; a changed one is a new scorer, 201. `configHash` is the SHA-256 of the definition's canonical JSON (keys sorted at every depth, no whitespace). An archived scorer's definition answers that scorer, still archived (`archivedAt` set; 1.14.0): unarchive it to use it again. Value type `preference` (1.19.0) makes a pairwise scorer, judging two runs side by side in a pairing (`createPairing`), never one run's outputs: only a `judge` or a `human` scorer takes it (422 `value_type`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$create_scorer_request = new \Formyl\Model\CreateScorerRequest(); // \Formyl\Model\CreateScorerRequest

try {
    $result = $client->createScorer($create_scorer_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'createScorer: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->createScorerWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->createScorerAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_scorer_request** | [**\Formyl\Model\CreateScorerRequest**](../Model/CreateScorerRequest.md)|  | |

### Return type

[**\Formyl\Model\Scorer**](../Model/Scorer.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteCase()`

> `deleteCase($dataset_id, $version, $key)`

Delete a case from a draft version

Needs the `write` scope. A frozen version is 409 `version_frozen`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string
$version = 56; // int | The version's number.
$key = 'key_example'; // string | The case's key, percent-encoded.

try {
    $client->deleteCase($dataset_id, $version, $key);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteCase: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteCaseWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deleteCaseAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |
| **version** | **int**| The version&#39;s number. | |
| **key** | **string**| The case&#39;s key, percent-encoded. | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteComputeMachine()`

> `deleteComputeMachine($machine_id): \Formyl\Model\ComputeResettled`

Delete a machine; its periods stop applying

Owners only, as createComputeMachine (1.48.0). The machine and its periods stop applying, and the calls of every period of every machine in its pool are settled again (the pool may split without it; `resettles`, null when they had none). Its settled hours stay in getComputeUsage. 404 for a machine that isn't one of the workspace's live machines.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).

try {
    $result = $client->deleteComputeMachine($machine_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteComputeMachine: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteComputeMachineWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->deleteComputeMachineAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |

### Return type

[**\Formyl\Model\ComputeResettled**](../Model/ComputeResettled.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteComputePeriod()`

> `deleteComputePeriod($machine_id, $period_id): \Formyl\Model\ComputeResettled`

Delete a period; its calls are priced as if the machine hadn't run then

Owners only, as createComputeMachine (1.48.0). The period stops applying, and its calls are settled again (`resettles`). 404 as updateComputePeriod.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).
$period_id = 'period_id_example'; // string

try {
    $result = $client->deleteComputePeriod($machine_id, $period_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteComputePeriod: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteComputePeriodWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->deleteComputePeriodAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |
| **period_id** | **string**|  | |

### Return type

[**\Formyl\Model\ComputeResettled**](../Model/ComputeResettled.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDataset()`

> `deleteDataset($dataset_id)`

Delete a dataset and its cases

Needs the `write` scope. The dataset is gone from every read at once, its name is free, and its cases, name and description are deleted. Refused with 409 `dataset_in_use` while a run that is not deleted uses one of its versions. Deleting it again is 404.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string

try {
    $client->deleteDataset($dataset_id);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteDataset: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteDatasetWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deleteDatasetAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteMetric()`

> `deleteMetric($project, $name)`

Take a metric's declared direction away

Needs the `write` scope; any member or key (1.51.0). The metric's direction is its name's guess again, or unset when the name isn't clear. 204 whether or not it was declared; `agent_error_rate` is 422 `reserved_metric`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project = 'project_example'; // string | The project's slug or ID.
$name = 'name_example'; // string | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.

try {
    $client->deleteMetric($project, $name);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteMetric: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteMetricWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deleteMetricAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or ID. | |
| **name** | **string**| The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePrice()`

> `deletePrice($provider, $model)`

Stop using the workspace's own price for a model

Owners only, as setPrice. Every version of the workspace's price for (provider, model) stops applying: the model's calls are priced by the built-in table, or not at all, from about 5 minutes on, and (1.13.0) the spans its versions priced are repriced the same way in the background (listRepricings). 404 when the workspace has no price for it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$provider = 'provider_example'; // string
$model = 'model_example'; // string

try {
    $client->deletePrice($provider, $model);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deletePrice: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deletePriceWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deletePriceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **provider** | **string**|  | |
| **model** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteProject()`

> `deleteProject($project_id): \Formyl\Model\Deletion`

Delete a project and everything in it

Needs the `write` scope. Answers at once with `deleting`; the deletion is complete when every step is. The project is hidden and its slug free at once, and its keys stop working. Deleting it again answers the same deletion. A CLI sign-in may not, nor may a key one made: 403 `session_required` (1.34.0).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project_id = 'project_id_example'; // string

try {
    $result = $client->deleteProject($project_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteProject: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteProjectWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->deleteProjectAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project_id** | **string**|  | |

### Return type

[**\Formyl\Model\Deletion**](../Model/Deletion.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePrompt()`

> `deletePrompt($name, $project)`

Delete a prompt, its versions, labels and their record

Needs the `write` scope. The prompt is gone from every read at once and its name is free (a version made under it again starts a new prompt, from version 1); its versions, labels and label moves are deleted, so the record of who moved its labels goes with it. Deleting it again is 404 `unknown_prompt`. Refused with 409 `prompt_in_use` (1.24.0) while a run that is not deleted names one of its versions (`promptVersionId`): delete those runs first. Spans are not checked: a span's `promptVersionId` is a plain ID kept with the trace, which may outlive the version (the trace view then shows the ID alone).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
// Optional, by name: project (see Parameters).

try {
    $client->deletePrompt($name);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deletePrompt: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deletePromptWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deletePromptAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteProviderKey()`

> `deleteProviderKey($provider_key_id)`

Delete a provider key

Owners only, as createProviderKey; never a CLI sign-in (403 `session_required`, 1.34.0). The key is deleted at once; judges that name it score `provider_key_missing` from their next job on. 404 for a key the workspace hasn't got.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$provider_key_id = 'provider_key_id_example'; // string

try {
    $client->deleteProviderKey($provider_key_id);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteProviderKey: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteProviderKeyWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deleteProviderKeyAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **provider_key_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteRun()`

> `deleteRun($run_id)`

Delete a run, its outputs and their scores

Needs the `write` scope. The run is gone from every read at once, and its outputs, their scores, its acceptances (1.38.0), its name, metadata and git are deleted. Deleting it again is 404. Its dataset can be deleted once no run that is not deleted uses it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string

try {
    $client->deleteRun($run_id);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteRun: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteRunWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->deleteRunAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteTrace()`

> `deleteTrace($trace_id, $project): \Formyl\Model\Deletion`

Delete one trace

Needs the `write` scope. The trace is hidden from reads at once; it is `complete` once its files are rewritten without it (see `Deletion`). Deleting it again answers the same deletion.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$trace_id = 'trace_id_example'; // string
// Optional, by name: project (see Parameters).

try {
    $result = $client->deleteTrace($trace_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'deleteTrace: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->deleteTraceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->deleteTraceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **trace_id** | **string**|  | |
| **project** | **string**| The project&#39;s slug or id, for a caller whose key is not limited to one. | [optional] |

### Return type

[**\Formyl\Model\Deletion**](../Model/Deletion.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `estimateComparison()`

> `estimateComparison($baseline, $candidate, $limit, $scorer, $metric, $effect, $power, $trials, $cases, $arms, $gain, $over, $under): \Formyl\Model\ComparisonEstimate`

How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost

Needs the `read` scope (1.49.0). From a pilot, a comparison of a baseline run and one candidate run of the same dataset version (else 422 `dataset_versions_differ`), for one target (`scorer`, a number or yes/no scorer, or `metric`, an output metric or `agent_error_rate`): how many cases a run needs for the quality-limit test to prove `limit`, the smallest limit a run of a given size would prove, and what the run would cost. Advice only: a verdict and the limit decision are unchanged by it. Computed when read, the same body for the same request while the runs don't change.  **The test sized** is the gate's: for a higher-is-better score with limit L, proven when the 95% interval of the mean difference has its low end above -L, with at least 10 cases; for lower-is-better, its high end below +L. Each case's difference is the target's exactly as `getComparison` forms it (candidate minus baseline, each side the mean of its usable trials). With an assumed true effect δ (`effect`) and a power P (`power`), the margin is m = L + δ (higher-is-better) or L - δ (lower), and the cases needed N = ceil(((z + z_P)·σ_T/m)²), at least 10, z = 1.96 and z_P the normal quantile of P. The smallest limit at N cases is (z + z_P)·σ_T/√N - δ (+ δ when lower is better), floored at 0, null under 10 cases.  **A range** (`gain`, 1.60.0): proven when the interval lies inside [-L, +G] (higher-is-better) or [-G, +L] (lower), with at least 10 cases, so both ends at once. Its margins are m_L as above and m_G = G - δ (higher-is-better) or G + δ (lower), and N is the smallest whole number of cases, at least 10, at which Φ(m_L·√N/σ_T - z) + Φ(m_G·√N/σ_T - z) - 1 reaches P. `effect_beyond_limit` when either margin is 0 or less, or too small to count; `smallestLimit` is null, since the two ends trade against each other.  **Cases and trials.** σ_T² = B + W_b/T_b + W_c/T_c: B the variance between cases, W each side's variance between trials of one case (pooled over its cases with 2 or more usable trials), T the trials a case. The split needs 2 or more usable trials on each side in at least 10 cases; otherwise `repeats` is unavailable (`single_trial`) and σ_T is the pilot's spread at its own trials. With `arms=both` both runs are planned at `trials`; with `arms=candidate` only the candidate is, the baseline's trials as in the pilot. `repeats` lists the cases needed at 1 to 10 trials a case, each with its cost, and `repeatingStopsHelpingAt`: the first trial count past which one more trial cuts the cases needed by less than 10%.  **Ranges, never one number.** The pilot's standard deviation of the differences has an 80% percentile-bootstrap interval over cases (1,000 resamples, seeded `<baseline run ID>:<candidate run ID>:estimate:<scorer ID or metric name>`); σ_T is scaled by its ends, and every count, limit and cost is given at both (`low` from the low end). A low end of 0 (a sparse pilot) is floored at the spread one disagreeing case gives at the pilot's size (its largest distance from the median), so a zero spread never drives the answer to 10 cases or a limit of 0. The answer is `rough` exactly when `pilot.roughBecause` isn't empty: `few_cases` (under 30 pilot cases), `one_case_dominates` (`pilot.topCaseShare`, the largest single case's share of the differences' squared deviations, is over 1/3; the approximation behind the cases needed can then miss either way, so plan for the high end). `pilot.estimate`, `low` and `high` are the target's mean difference and 95% interval, as `getComparison` gives them. `smallestLimit.atPilot` is at the pilot's own trials.  **The limit bound** (1.61.0). A target with a known range (a yes/no scorer, a number scorer with a scale, `agent_error_rate`) is judged on its verdict's `limitBound`, the limit bound, which allows for one more case at the worst value the range allows; the cases needed then add its cost B: the smallest N with (z + z_P)·σ_T/√N + B/N ≤ m (each margin less B/N for a range), B measured on the pilot's own differences resampled to the planned size (the median gap between the bound and the normal interval, times N; seeded `…:bound:<r>`), and `smallestLimit` adds B/N. `provable` is true. A target with no known range (an output metric, a number scorer with no scale) can't be proven, since its mean has no ceiling: `provable` is false, and `casesNeeded` is the cases for its 95% interval to fit the limit, which passes it gray (limits passed, not proven).  **Status** (a string; more values may come): `ok`; `not_comparable` (a label or pairwise scorer, or a target only one run has); `too_few_cases` (under 10 cases compared); `no_spread` (every case agreed, so no size can be said); `effect_beyond_limit` (m ≤ 0, or a margin so small no countable size proves it). `casesNeeded`, `smallestLimit`, `repeats` and `cost` come with `ok` only; `pilot` always.  **Cost,** from the pilot's realized costs, never a guessed price, for both runs (`arms=both`, the same run twice when it is both) or the candidate's only. Agent, per output: each matched case's mean cost of its priced traced trials (the breakdown's cost per case); judges, per output: each matched case's mean over all its outputs of their priced judge calls' cost (an unpriced call adds nothing and is counted). Each is the mean over cases with its 80% bootstrap interval, summed over the arms; the total is cases × trials × that, the low count with the low cost and the high with the high, in millionths of a dollar. With `arms=both` each end is the sum of the two runs' 80% ends, wider than an 80% interval of the sum, so it errs high. Agent trials with an unpriced call (a call still pending on a machine is unpriced), trials completed `ok` with no trace, and unpriced judge calls are counted and scaled to the planned outputs. No cost (`reason` `mostly_unpriced`) when over half of a run's agent trials and judge calls are unpriced, or a run was traced with no case priced. The judge part only when traces can't be read: `no_traces` (no matched case of a run is traced yet; every completed agent trial of that run is counted as unpriced and missing its trace), `unavailable` (query did not answer in time, or reading them would pass a limit; nothing counted). No cost either (`unavailable`) if an arm's judge cost can't be formed: never taken as 0.  **Limits** as `getComparison`'s, for one target: 422 `comparison_too_large` past its trial values (each run's completed outputs and the target's values only, a metric's own; `narrowWith` empty, nothing narrower to ask); 422 `unknown_scorer` when `scorer` is none of the runs' or the project's pairwise scorers; 400 `bad_request` (with a `message` and the `scorers`' IDs) when a name matches two scorers, since an estimate has one target; 503 `busy` while the pool is full.  **A metric's direction** (1.51.0) is the one `getComparison` gives it: `agent_error_rate` fixed at lower, then the project's declaration, then a clear guess from its name. A metric with no verdict has no limit to prove: one declared informational is 422 `metric_informational`, one with no declaration and no clear guess 422 `metric_direction_unset` (`setMetric` declares one), each with `metric`, told after `not_comparable`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$baseline = 'baseline_example'; // string | The pilot's baseline run.
$candidate = 'candidate_example'; // string | The pilot's candidate run (one).
$limit = 3.4; // float | The limit, in the score's own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points.
// Optional, by name: scorer, metric, effect, power, trials, cases, arms, gain, over, under (see Parameters).

try {
    $result = $client->estimateComparison($baseline, $candidate, $limit);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'estimateComparison: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->estimateComparisonWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->estimateComparisonAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **baseline** | **string**| The pilot&#39;s baseline run. | |
| **candidate** | **string**| The pilot&#39;s candidate run (one). | |
| **limit** | **float**| The limit, in the score&#39;s own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points. | |
| **scorer** | **string**| The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60; (else 400). | [optional] |
| **metric** | **string**| The target, a numeric metric of the runs&#39; outputs, or &#x60;agent_error_rate&#x60;. Its direction is the one &#x60;getComparison&#x60; gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is &#x60;not_comparable&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; (1.63.0), the target is that share of it instead. | [optional] |
| **effect** | **float**| The assumed true mean difference, candidate minus baseline, in the score&#39;s units. | [optional] [default to 0] |
| **power** | **float**| The share of runs of the planned size that should prove the limit. | [optional] [default to 0.8] |
| **trials** | **int**| Planned trials a case; the candidate run&#39;s &#x60;trials&#x60; when left out. | [optional] |
| **cases** | **int**| The size &#x60;smallestLimit.atCases&#x60; is given at; the dataset version&#39;s case count when left out. | [optional] |
| **arms** | **string**| &#x60;both&#x60;: both runs are planned (and costed) at &#x60;trials&#x60;. &#x60;candidate&#x60;: only the candidate is, the baseline kept as it was in the pilot (in CI, main&#39;s run is already paid for). | [optional] [default to &#39;both&#39;] |
| **gain** | **float**| A range&#39;s second end (1.60.0), in the same units, above 0 (0 and below are 400 &#x60;bad_request&#x60;): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range&#39;s; see the operation. | [optional] |
| **over** | **string**| 1.63.0. With &#x60;metric&#x60;, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric&#39;s units (else 422 &#x60;invalid_threshold&#x60;): lower is better whatever the metric&#39;s direction, so an informational or unset metric isn&#39;t refused, and its estimate is &#x60;provable&#x60;. One of &#x60;over&#x60; and &#x60;under&#x60; at most, and never with &#x60;scorer&#x60; (else 400). | [optional] |
| **under** | **string**| 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold. | [optional] |

### Return type

[**\Formyl\Model\ComparisonEstimate**](../Model/ComparisonEstimate.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `finishRun()`

> `finishRun($run_id, $finish_run_request): \Formyl\Model\Run`

Finish a run, finished or failed

Needs the `write` scope. Sets the run's status and `finishedAt`. Sent again with the same status it changes nothing; a failed run that was resumed can be finished again. Outputs can still be completed after.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$finish_run_request = new \Formyl\Model\FinishRunRequest(); // \Formyl\Model\FinishRunRequest

try {
    $result = $client->finishRun($run_id, $finish_run_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'finishRun: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->finishRunWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->finishRunAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **finish_run_request** | [**\Formyl\Model\FinishRunRequest**](../Model/FinishRunRequest.md)|  | |

### Return type

[**\Formyl\Model\Run**](../Model/Run.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCaseComparison()`

> `getCaseComparison($baseline, $candidate, $scorer, $order, $limit, $cursor, $side): \Formyl\Model\CaseComparisonPage`

One scorer's cases in a baseline and a candidate run, by how much they changed

Needs the `read` scope. For a scorer both runs are scored by (`scorer`, its ID or name; 422 `unknown_scorer` when neither run has it, `scorer_not_compared` when only one has), each case of either run: its score in each run (the mean of its usable trials; null for a label scorer or with none usable), each completed trial's status, outcome, the agent's error and the scorer's scores (value, reason, error), and `change`, candidate minus baseline (null unless both runs have a score). `order=change` (the default) lists the cases that changed most first (by size, then drops before rises, then case key), and those without a change after, by key; `order=key` by case key. A page holds at most `limit` cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow `nextCursor` until it is null. 422 `dataset_versions_differ` as for `getComparison`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$baseline = 'baseline_example'; // string
$candidate = 'candidate_example'; // string
$scorer = 'scorer_example'; // string | A scorer both runs are scored by, by ID or name.
// Optional, by name: order, limit, cursor, side (see Parameters).

try {
    $result = $client->getCaseComparison($baseline, $candidate, $scorer);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getCaseComparison: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getCaseComparisonWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getCaseComparisonAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **baseline** | **string**|  | |
| **candidate** | **string**|  | |
| **scorer** | **string**| A scorer both runs are scored by, by ID or name. | |
| **order** | **string**|  | [optional] [default to &#39;change&#39;] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |
| **side** | **string**| 1.67.0. Only the cases of this side, in the same order and paged the same way: &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; answers each case&#39;s side. A case without a change has no side and is in none. A label scorer&#39;s cases have none: &#x60;side&#x60; with one is 400. | [optional] |

### Return type

[**\Formyl\Model\CaseComparisonPage**](../Model/CaseComparisonPage.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getComparison()`

> `getComparison($baseline, $candidate, $scorer, $metrics, $group_by, $group_edges, $level, $over, $under): \Formyl\Model\Comparison`

Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric

Needs the `read` scope. Compares a baseline run with 1 to 5 candidate runs of the same dataset version (else 422 `dataset_versions_differ`), matched by case key, and computes every verdict when read: nothing is stored, and the same request answers the same body, byte for byte, while the runs don't change (each bootstrap is seeded `<baseline run ID>:<candidate run ID>:<scorer ID or metric name>`, and each limit bound, 1.61.0, that seed followed by `:limit`).  **Cases.** A case is in a run when the run has a completed output of it. Cases in both runs are matched; the others are counted (`onlyBaseline`, `onlyCandidate`) and never compared. A run that is not `finished`, or lacks a completed output of some case and trial of its version, is `unfinished`: it is compared over the cases it has, and flagged.  **Per scorer** (each of either run's scorers, by name; with `scorer=`, those only): a number or yes/no scorer (yes as 1, no as 0) both runs are scored by gets a `verdict` over its matched cases, each case's score the mean of its usable trials, the differences candidate minus baseline; a label scorer gets `labels`, each label's count in each run, and no verdict; a scorer of one run only is listed with `presentIn` naming that run and `verdict` null (not compared, never a difference). Every verdict is judged on its own: `better` or `worse` when the 95% paired-bootstrap interval of the mean difference (10,000 resamples) excludes zero and the sign test over the cases that changed agrees at 5%; `within_noise` otherwise (1.54.0: `noiseBecause` says whether the interval or the sign test held it back, or both); `too_few` below 10 matched cases. The interval and the counts always come with it.  **Counted, never silent:** `missing` and `errored` count trials of the matched cases, both runs together: a trial completed `ok` with no score from the scorer is missing; one whose scores are errors (a check that could not run) is errored; a trial whose agent failed (output `error`) is neither, and is counted in the candidate's `agentErrors`. A case with no usable trial in one run or the other is left out of that scorer's verdict (its `n` counts the cases compared).  **Metrics:** first the built-in `agent_error_rate` (`builtIn` true): per matched case, the share of its trials whose agent failed, lower is better, so a candidate that crashes more is `worse` even where its scorers leave the failed outputs out; the name is reserved, and an output metric called `agent_error_rate` is ignored. Then each numeric metric of the runs' outputs completed `ok` (none with `metrics=none`), judged the same way. A metric's direction (1.51.0) is decided in this order, and `directionSource` says which: `agent_error_rate` is fixed at lower (`fixed`); else the project's declaration (`declared`, `setMetric`); else a guess from the whole words of its name, made only when the name is clear (`name`); else none (`unset`). The words are split at anything not a letter or digit and at camelCase (`TTFTms` as ttft, ms), with `/` read as `per`. A word `error`, `errors`, `fail`, `fails`, `failed`, `failure`, `failures`, `wasted`, `miss`, `missed`, `misses`, `drop`, `dropped`, `drops`, `loss`, `reject`, `rejected`, `rejects`, `timeout`, `timeouts`, `retry` or `retries` is unclear and blocks a guess (`error_rate`, `timeout_ms`, `prefetch_wasted`). Otherwise, with `per`, the name is a rate, higher-is-better (`tokens_per_second`, `tokens/s`), unless `cost`, `duration`, `latency`, `ms` or `ttft` comes before `per` (`cost_per_token`: lower-is-better). Otherwise a word `accuracy`, `score`, `pass`, `success`, `throughput`, `rate`, `rps` or `qps` makes it higher-is-better, and a word `cost`, `duration`, `latency`, `ms`, `ttft`, `tokens` or `token` lower-is-better (`p95_latency_ms`); a name with both, or with neither (`items`), has no guess. A declared `informational` metric, or an `unset` one, gets no verdict (`verdict` null) and its numbers in `difference`, from the same seeded computation; its `direction` is the name's guess, else `higher_is_better`. A direction changes a verdict's label only, never its numbers. A number scorer is always higher-is-better.  **Pairwise** (1.18.0): each candidate's `pairwise` lists every pairwise scorer of the project (value type `preference`; an archived one only when it has a pairing of these runs), by name then ID. A pairing is of exactly this baseline and this candidate (one of the runs the other way round is another comparison's). Its pairs are trial t of the baseline with trial t of the candidate where both outputs are `ok`; a judge judges each pair in both orders (once with the baseline's output first, once with the candidate's), once per judge trial, and a person once. A pair's outcome for the candidate is a win or a loss when both orders agree, else a tie (win 1, tie 0, loss -1; the mean over its judge trials); a case's is the mean of its pairs', so each case counts once whatever its trials. `verdict` is over those per-case outcomes, judged as a scorer's (seeded `<baseline>:<candidate>:<scorer ID>`), and `winRate` is its mean and interval rescaled to (x + 1) / 2: 0.5 is no preference. `counts`: the pairs (`pairs`), those with an outcome (`judged`), those whose judgements are all in with none giving one (`errored`), and the cases that give no pair (`notJudged`: in one run only, or with no trial `ok` in both). `state` is `not_judged` while there is no pairing (`pairingId`, `verdict` and `winRate` null; `counts` the pairs a pairing would judge), `judging` while a pair waits for a judgement or either run is still running, and `judged` after. Each preference read counts as a trial value.  **Breakdown** (1.9.0): cost and time from the traces linked to the runs' outputs completed `ok`, over the matched cases both runs traced (`cases`), with the same paired treatment as a metric, every one lower-is-better: `costPerCase` (a case's traced trials' mean cost, in millionths of a dollar; a trace with an unpriced call is left out of cost, counted in `unpriced`), `durationPerCase` (their mean duration, first start to last end, in µs), and per model both runs called its calls' `cost` and `duration` per traced trial, per tool both called its `duration` per traced trial, with each run's totals; the 20 models and 20 tools with the most calls, the rest counted in `omitted`. Each verdict is seeded `<baseline>:<candidate>:trace:costPerCase`, `…:model:[\"<provider>\",\"<model>\"]:cost`, `…:tool:\"<tool>\":duration` and the like (the names as JSON, so no two share a seed). `breakdown` is null, and `breakdownReason` says why, when no matched case is traced in both runs (`no_traces`: links are resolved when a run finishes and 5 minutes and an hour after), when query did not answer, or not within 20 seconds (`unavailable`), when it was still reading more than 5 seconds after the runs' own reads were done (`slow`), when it would take the comparison past its limits (`too_large`), or while the pool is full (`busy`). A comparison is never refused or failed for its breakdown, nor held up more than 5 seconds by it.  **Order** (1.55.0): a run pair is two runs made together, the baseline's version of the agent and the candidate's run case by case on one dataset version, the case's order alternating under the rule `alternate-v1` (the dataset version's case keys sorted by `sha256(seed + \"\\n\" + key)`, the even places baseline first, the odd candidate first). Each run records `formyl.pairing` in its metadata (`id`, `role`, `rule`, `seed`). When the baseline and a candidate are the two roles of one pair, `orderControlled` is true, and each scorer and metric with per-case differences gets `orderEffect`: the mean difference over the cases where the candidate ran second, minus the same where it ran first, with a 95% bootstrap interval resampling cases within each order (10,000 resamples, seeded `<baseline>:<candidate>:<scorer ID or metric name>:order`), and the usable cases of each order. It is null when the runs aren't a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts (left out then, never the comparison refused for it). A run pair's order effects count toward the case verdicts before the breakdown, so a pair loses its breakdown sooner. The verdict is over both orders, and never reads it.  **Totals** (1.56.0): a metric declared a ratio (`setMetric`'s `ratio`) is a rate of two output metrics, and a rate is not the mean of each case's rate: the verdict above is that mean, which weighs a case with one request as much as one with a thousand. `pooled` is the other reading, each run's total, the sum of the numerator over the sum of the denominator (so a big case weighs more), with the candidate's `change` (its total over the baseline's, less 1) and `difference` (its total less the baseline's), each with a 95% interval from a paired bootstrap over the cases (10,000 resamples, each drawing cases with replacement and the same case for both runs, seeded `<baseline>:<candidate>:pooled:<metric name>`). A case's parts are the means over its usable trials: those completed `ok` that carry both parts, with a denominator that isn't negative. A case is used when both runs have a usable trial of it (`cases`); the trials of the matched cases that aren't usable are counted in `leftOut`, both runs together. A total never gets a verdict: `pooled` has numbers, never a `kind`, and nothing reads it to decide one. A run's total is null when its denominators sum to 0. `effectiveCases` is the number of equal-denominator cases that would give the same spread, the smaller of the two runs'. A total, an interval or `effectiveCases` that is missing is null, and `reason` says why: `no_cases` (no case used), `no_denominator` (a run's denominators sum to 0), `too_few` (under 10 cases), `few_denominators` (a resample left a quantity with a value undefined: a run's Σd of 0, or for `change` a baseline total of 0, as with a rare numerator), or `too_large` (past the comparison's case-verdict limit, or values too large to total; the counts stay, the totals are null): the totals themselves never refuse a comparison. Where neither run's outputs carry the ratio's own name but each carries at least one of its parts, the metric still has its row and verdict, from each trial's own rate (a trial with a denominator of 0 or less has none); that row counts toward the 50 metrics and its verdict toward the case verdicts limit, and a declared ratio whose row isn't derived counts for nothing. Every other metric has `pooled` null. Each ratio row's totals count toward the case verdicts limit as they are made, its matched cases before they are read, and again, twice their cases, after the verdicts and the order effects and before the breakdown: past it every total is `too_large`, with its `cases` and `leftOut`.  **Groups** (1.56.0): `groupBy=<key>` splits each candidate's matched cases by the value each holds of that key in the dataset version's case metadata (`groupEdges=a,b,…` bins a numeric key: a bin holds [low, high), and a bin no case falls in is not shown). `groups` lists them, each with its `cases` and, per metric both runs carry and per declared ratio (never `agent_error_rate`), a `GroupMetric`: a plain metric is each run's mean of its case means and the mean paired change (candidate less baseline), with `difference` null; a ratio is the totals as `pooled` has them, with each part's `share` of the whole comparison's sum (null when the whole's sum is 0 or not finite). A group never gets a verdict: a group is too small, and there are too many of them, for a verdict to mean what it does for the whole. Its interval is widened: the level is 1 − 0.05 / k, with k every group shown, `(not set)` and the small ones too, so the groups together hold about the 95% of one interval (`level` says it); a group's metric under 10 cases has its values and no interval (`reason` `too_few`, `level` null), and values too large to total are `too_large`. A value that is a string, a finite number or a boolean is set; anything else, and no key, is `(not set)`, the last group. Groups are in value order (booleans, then numbers ascending, then strings by code units). A numeric key without `groupEdges` groups by value with 8 or fewer distinct values, else in thirds. Empty groups aren't shown. The groups are decided once over the version's values, so every candidate shares labels and bins; a candidate whose matched cases never set the key has one `(not set)` group. At most 8 groups of values: more is 422 `too_many_groups`; a key no case of the version sets is 422 `unknown_group_key` (`groupBy` works on any key, listed in `groupable` or not); `groupEdges` that aren't numbers in increasing order (an edge over 32 characters isn't, 1.63.1), or on a key that isn't numeric, 400. Without `groupBy`, `groups` and `groupsReason` are null. The groups count toward the case verdicts limit as each metric is added (twice the matched cases for a ratio, a plain metric's cases), and their intervals again last, after the breakdown: past it every candidate answers `groups` null and `groupsReason` `too_large`, never a refused comparison. Their count starts from the verdicts' and the totals' so far, so when the totals go `too_large` early, the groups go `too_large` too.  **Flags** (1.57.0): each run, the baseline and every candidate, answers `flags`, what its completed outputs' own times (`startedAt`, `finishedAt`, the client's clock) say about how it ran; see `RunFlag`. Computed with one aggregate a run when the comparison is read; they never change a verdict, and no trial is dropped for them. `flags` is absent when they couldn't be computed in time (the runs of a comparison share 4 seconds for them), or when the run has more than 150,000 completed outputs; the comparison itself never fails or waits longer for them.  **Speed,** measured on api's half a CPU and 1 GiB: each run is read with one query, and the verdicts run on a pool of threads (one on half a CPU), off the request path, the comparison with the least work left first (but one waiting over 10 s before all; one with verdicts still waiting for a thread 50 s after it began is 503 `busy`). Two runs of 1,000 cases × 3 trials with 5 scorers and a metric answer in about 0.5 s, also while a large one runs; two runs of 50,000 cases, likewise, take about 30 s (a verdict is about 2.4 s at that size). A verdict's time grows with its matched cases, one per scorer and metric per candidate. Each run's flags are one more query beside the reads, made once for the same outputs: a repeat read answers them from memory. It was measured only on a development machine (under a second at 150,000 outputs); what is bound is its 4 second budget and the 150,000 outputs past which it isn't run, and a run whose read timed out isn't tried again for a minute.  **Limits,** each 422 naming it in `limit` (with `size`, what was asked, and `narrowWith`, the ways to ask for less): 5 candidates (`too_many_candidates`); 2,200,000 trial values read (each run's completed outputs, its scores, a judge's every one, and its metric values; `comparison_too_large`, `unit` `trial_values`); 400,000 case verdicts (matched cases summed over every verdict; `comparison_too_large`, `unit` `case_verdicts`, whose `size` is the count when the limit was passed, so at least that many); 50 metrics, `agent_error_rate` and derived ratio rows included, a declared ratio whose row isn't derived not counted (`too_many_metrics`). To get under a limit, compare fewer candidates at a time, name only the scorers wanted (`scorer=`), or leave out the outputs' metrics (`metrics=none`); each shrinks what is read. While other comparisons fill the pool the answer is 503 `busy` with Retry-After.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$baseline = 'baseline_example'; // string | The baseline run.
$candidate = array('candidate_example'); // string[] | The candidate runs, each compared with the baseline (`candidate=<id>&candidate=<id>`).
// Optional, by name: scorer, metrics, group_by, group_edges, level, over, under (see Parameters).

try {
    $result = $client->getComparison($baseline, $candidate);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getComparison: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getComparisonWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getComparisonAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **baseline** | **string**| The baseline run. | |
| **candidate** | **string[]**| The candidate runs, each compared with the baseline (&#x60;candidate&#x3D;&lt;id&gt;&amp;candidate&#x3D;&lt;id&gt;&#x60;). | |
| **scorer** | **string[]**| Only these scorers (each an ID or a name of one of the runs&#39; scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 &#x60;unknown_scorer&#x60;), and only their scores (and pairings) are read. All of them when left out. | [optional] |
| **metrics** | **string**| &#x60;none&#x60; leaves out the outputs&#39; metrics, and doesn&#39;t read them; the built-in &#x60;agent_error_rate&#x60; stays. | [optional] [default to &#39;all&#39;] |
| **group_by** | **string**| A key of the cases&#39; metadata to split each candidate&#39;s matched cases by (&#x60;groups&#x60;, 1.56.0). Any key works, listed in &#x60;groupable&#x60; or not; 422 &#x60;unknown_group_key&#x60; when no case of the version sets it, and &#x60;too_many_groups&#x60; over 8 groups of values. | [optional] |
| **group_edges** | **string**| With &#x60;groupBy&#x60; on a numeric key, comma-separated edges in increasing order (&#x60;11,21&#x60;), at most 7, to bin it (1.56.0): the bins are &#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60; and &#x60;≥ 21&#x60;. Edges asked for win over the key&#39;s own values. 400 on any other key or on edges that aren&#39;t numbers of at most 32 characters (1.63.1) in increasing order, and 400 &#x60;bad_request&#x60; without &#x60;groupBy&#x60;; 422 &#x60;too_many_groups&#x60; over 7 edges. | [optional] |
| **level** | **string**| 1.62.0. The confidence every scorer&#39;s and metric&#39;s verdict and limit bound is computed at, written &#x60;0.&#x60; and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 &#x60;bad_request&#x60;. A sequential run&#39;s looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict&#39;s interval is at &#x60;level&#x60; and its sign test at 1 − &#x60;level&#x60;. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (&#x60;too_many_values&#x60;). The breakdown, order effects, totals and groups keep their own levels. | [optional] |
| **over** | **string[]**| 1.63.0. A share past a threshold to compare, &#x60;&lt;metric&gt;:&lt;threshold&gt;&#x60; (&#x60;over&#x3D;latency_ms:5000&#x60;): the share of cases whose values are above the threshold, in the metric&#39;s own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 &#x60;invalid_threshold&#x60;), and no colon or an empty metric 400. Repeatable; with &#x60;under&#x60;, at most 8 distinct shares (else 422 &#x60;too_many_shares&#x60;); a share asked twice (&#x60;5000&#x60;, &#x60;5e3&#x60;) is answered once. 400 with &#x60;metrics&#x3D;none&#x60;. Each candidate then has &#x60;shares&#x60;. | [optional] |
| **under** | **string[]**| 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold (a throughput, where lower values are bad). | [optional] |

### Return type

[**\Formyl\Model\Comparison**](../Model/Comparison.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getComputeUsage()`

> `getComputeUsage($from, $to): \Formyl\Model\ComputeUsage`

The workspace's machines' settled cost by day, idle time apart

Needs the `read` scope (1.48.0). From the hours settled (each machine's hour is settled once the hour after it has closed), per machine per day (UTC): its running cost, and how it went (shared into calls, reported by calls that sent their own cost, of calls longer than an hour that stay unpriced, and idle: running is their sum exactly), and the calls settled, too long, and of its models outside every period. Each machine's totals, and each pool's: machines whose models can claim one call by the prices rule (the exact model, an alias, or the name without its date suffix, as listPrices matches, so `qwen` and `qwen-2026-01-01` are one pool), directly or through another, share their cost over the calls of every model they serve. `settledThrough` is the end of the workspace's latest settled hour, or null: how far settling has reached, not that every hour before it is settled as things now stand, since hours a change queued to settle again (`resettles`) keep their earlier figures until they are. The workspace's live machines are listed, and a deleted one with hours in the days; `days` holds the days with settled hours. `from` and `to` are days, both included, at most 90 (400 `range_too_long`); by default the 7 days to today. A key limited to a project may read it, as listPrices, and gets the workspace's figures.  `callsPending` (1.52.0) counts the model calls that a live machine will price once their hour is settled (about 2 to 3½ hours after the hour starts), read from the traces rather than the settled hours. Each call is counted on one machine: of its pool's machines, the one with the highest rate when the call starts (the first made, on a tie), as the settlement counts it, provided a machine serving its model has a period holding its start; so a pool's count is its machines' sum, each call once. A day is the UTC day of the call's start. A machine's totals count every pending call in the days, but a day with pending calls and no settled hour is not added to `days`, so totals can be more than the sum of the days'. A deleted machine has 0. The count can be low, never double: a request traced twice (a framework's model span around the client's) counts twice until it settles, as one call and one wrapper counted nowhere; a span written after its hour was settled counts in neither pending nor settled until the next run settles that hour again; and calls reach the count about a minute after they are sent. When an hour settles, its calls leave the pending count for `callsSettled`, for `callsTooLong` (over an hour) or for no count (a wrapper), so pending can fall by more than settled rises. `callsPending` is null in every place, never 0, when it isn't counted: days that end more than about a day ago, settlement more than a day behind, or a count that failed, took over 3 seconds, or was too large (more projects or period changes than one count reads). Counting adds up to 3 seconds to a read whose days hold today; its answer, or its failure, is kept about 30 seconds.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: from, to (see Parameters).

try {
    $result = $client->getComputeUsage();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getComputeUsage: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getComputeUsageWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getComputeUsageAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **\DateTime**|  | [optional] |
| **to** | **\DateTime**|  | [optional] |

### Return type

[**\Formyl\Model\ComputeUsage**](../Model/ComputeUsage.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConversation()`

> `getConversation($conversation_id, $project, $from, $to): \Formyl\Model\GetConversation200Response`

One conversation and its traces, oldest first

Needs the `read` scope. Looked for as far back as the workspace keeps traces (at least the last 30 days; 1.41.0) unless a window is given; at most 1,000 traces are listed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$conversation_id = 'conversation_id_example'; // string
// Optional, by name: project, from, to (see Parameters).

try {
    $result = $client->getConversation($conversation_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getConversation: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getConversationWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getConversationAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**|  | |
| **project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **\DateTime**| The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **\DateTime**| The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |

### Return type

[**\Formyl\Model\GetConversation200Response**](../Model/GetConversation200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDailyTotals()`

> `getDailyTotals($project, $from, $to, $group_by): \Formyl\Model\DailyTotals`

A project's daily totals, summed by day or by model

Needs the `read` scope. 1.40.0. The project's totals for each UTC day, per model, which formyl computes once a day after the day ends (so today has none yet) and keeps 13 months, after the traces they came from are gone. `groupBy=day` (the default) sums each day's models, and `groupBy=model` each model's days. The range is `from` to `to`, whole UTC days: at most 13 months (else 400 `range_too_long`), by default the last 30 days. A summed row's latency percentiles are its rows' percentiles averaged, weighted by spans: an estimate, exact only for a row that is one model on one day. A project of another workspace, or one being deleted, is 404 `unknown_project`; a key limited to another project is 403 `forbidden_project`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project = 'project_example'; // string | The project's slug or ID.
// Optional, by name: from, to, group_by (see Parameters).

try {
    $result = $client->getDailyTotals($project);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getDailyTotals: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getDailyTotalsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getDailyTotalsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or ID. | |
| **from** | **\DateTime**| The first day, yyyy-mm-dd (UTC). Defaults to 29 days before &#x60;to&#x60;. | [optional] |
| **to** | **\DateTime**| The last day, yyyy-mm-dd (UTC). Defaults to today. | [optional] |
| **group_by** | **string**|  | [optional] [default to &#39;day&#39;] |

### Return type

[**\Formyl\Model\DailyTotals**](../Model/DailyTotals.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDataset()`

> `getDataset($dataset_id): \Formyl\Model\Dataset`

One dataset and its versions

Needs the `read` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string

try {
    $result = $client->getDataset($dataset_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getDataset: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getDatasetWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getDatasetAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |

### Return type

[**\Formyl\Model\Dataset**](../Model/Dataset.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDecision()`

> `getDecision($decision_id): \Formyl\Model\DecisionRecord`

One decision record, whole

Needs the `read` scope. 1.64.0. The record as createDecision stored it: the comparison's body as it was read (without each candidate's `breakdown`), each policy file's text, whether the comparison's signature checked out (`verification`), the runs as they were when it was recorded, and the api that stored it. It answers whether recording is on or off. A key limited to a project doesn't see records whose baseline run is in another project: such a record is 404 `not_found`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$decision_id = 'decision_id_example'; // string

try {
    $result = $client->getDecision($decision_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getDecision: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getDecisionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getDecisionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **decision_id** | **string**|  | |

### Return type

[**\Formyl\Model\DecisionRecord**](../Model/DecisionRecord.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDeletion()`

> `getDeletion($deletion_id): \Formyl\Model\Deletion`

The status of a deletion

Needs no particular scope: any key or session of the workspace. It answers while the workspace is being deleted, too.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$deletion_id = 'deletion_id_example'; // string

try {
    $result = $client->getDeletion($deletion_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getDeletion: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getDeletionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getDeletionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **deletion_id** | **string**|  | |

### Return type

[**\Formyl\Model\Deletion**](../Model/Deletion.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEmailChoices()`

> `getEmailChoices(): \Formyl\Model\EmailChoices`

The caller's email choices in the workspace

Needs the `read` scope and a person: the member signed in (403 `person_required` for a key; a key has no choices). Each kind of email formyl sends (1.21.0: `review`, review items waiting for the member) and whether it is on: on until the member turns it off here or with an email's unsubscribe link. `suppressed` says whether the member's address (their primary one in Clerk, read now) can't be reached: it bounced, was complained of, or Resend refuses it; then no email goes to it, whatever the choices. It is null when formyl can't tell now.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->getEmailChoices();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getEmailChoices: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getEmailChoicesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getEmailChoicesAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\EmailChoices**](../Model/EmailChoices.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMe()`

> `getMe(): \Formyl\Model\Me`

The caller's workspace and role

Needs no particular scope: any key or session of the workspace, or a CLI sign-in with the workspace's header (1.34.0: it answers the sign-in in `signIn`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->getMe();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getMe: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getMeWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getMeAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\Me**](../Model/Me.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMetricCaseComparison()`

> `getMetricCaseComparison($baseline, $candidate, $metric, $over, $under, $order, $limit, $cursor, $side): \Formyl\Model\MetricCaseComparisonPage`

The cases behind a metric or a share in a baseline and a candidate run, by how much they changed

Needs the `read` scope. 1.65.0. For `metric` (`agent_error_rate`, a metric both runs' outputs carry, or a declared ratio's derived row, as `getComparison` lists them), each case of either run: its value in each run as the metric's verdict computes it (`agent_error_rate`: the share of its completed trials whose agent failed; a metric: the mean of its `ok` trials that carry it; null with none), each completed trial's status, outcome, error, trace and value, and `change`, candidate minus baseline (null unless both runs have a value), the differences the verdict is computed from. With `over` or `under` (at most one), the share of each case's `ok` trials with the metric whose values are past the threshold (strictly), each trial marked `past`, and `crossed` when none was past it in one run and some is in the other; a share needs a metric of both runs' outputs. `order=change` (the default) lists the cases that changed most first (by size, then worse before better: a rise first for a lower-is-better metric and any share, a drop first otherwise, then case key), and those without a change after, by key; `order=key` by case key. A page holds at most `limit` cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow `nextCursor` until it is null. Nothing is stored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$baseline = 'baseline_example'; // string
$candidate = 'candidate_example'; // string
$metric = 'metric_example'; // string | `agent_error_rate`, or a metric both runs' outputs carry, by name.
// Optional, by name: over, under, order, limit, cursor, side (see Parameters).

try {
    $result = $client->getMetricCaseComparison($baseline, $candidate, $metric);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getMetricCaseComparison: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getMetricCaseComparisonWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getMetricCaseComparisonAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **baseline** | **string**|  | |
| **candidate** | **string**|  | |
| **metric** | **string**| &#x60;agent_error_rate&#x60;, or a metric both runs&#39; outputs carry, by name. | |
| **over** | **string**| A share of the trials whose values are above this threshold, a decimal number; not with &#x60;under&#x60;. | [optional] |
| **under** | **string**| A share of the trials whose values are below this threshold, a decimal number; not with &#x60;over&#x60;. | [optional] |
| **order** | **string**|  | [optional] [default to &#39;change&#39;] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |
| **side** | **string**| 1.67.0. Only the cases of this side, in the same order and paged the same way: &#x60;worse&#x60;, &#x60;better&#x60; or &#x60;same&#x60;, as &#x60;listCaseChanges&#x60; answers each case&#39;s side. A case without a change has no side and is in none. For a share, &#x60;worse&#x60; is a case now past the threshold and &#x60;better&#x60; one no longer past it. | [optional] |

### Return type

[**\Formyl\Model\MetricCaseComparisonPage**](../Model/MetricCaseComparisonPage.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOverview()`

> `getOverview($project, $from, $to, $bucket): \Formyl\Model\Overview`

Cost and latency over the window

Needs the `read` scope. A trace counts in the bucket of its start (UTC). A model call with no known price is unpriced: spend and cost sum the priced calls only, and are null where every call they cover is unpriced, never 0. Ingest's refusals and cuts are counted over the whole UTC days the window touches.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, from, to, bucket (see Parameters).

try {
    $result = $client->getOverview();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getOverview: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getOverviewWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getOverviewAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **\DateTime**| The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **\DateTime**| The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **bucket** | **string**|  | [optional] [default to &#39;hour&#39;] |

### Return type

[**\Formyl\Model\Overview**](../Model/Overview.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPairing()`

> `getPairing($pairing_id): \Formyl\Model\Pairing`

One pairing, with its counts, status and judge cost

Needs the `read` scope (1.19.0). Its counts and status are derived now (`Pairing`): `done` once every pair has all its judgements and neither run is running. A pair whose jobs formyl gave up sending keeps it `judging` until they are sent again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$pairing_id = 'pairing_id_example'; // string

try {
    $result = $client->getPairing($pairing_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getPairing: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getPairingWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getPairingAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **pairing_id** | **string**|  | |

### Return type

[**\Formyl\Model\Pairing**](../Model/Pairing.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getProject()`

> `getProject($project_id): \Formyl\Model\Project`

One project

Needs the `read` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project_id = 'project_id_example'; // string

try {
    $result = $client->getProject($project_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getProject: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getProjectWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getProjectAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project_id** | **string**|  | |

### Return type

[**\Formyl\Model\Project**](../Model/Project.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPrompt()`

> `getPrompt($name, $label, $version, $x_formyl_project, $if_none_match): \Formyl\Model\PromptFetched`

Fetch a prompt's version by label or number, as an agent does

1.23.0. Needs the `read` scope, and an API key or (1.34.0) a CLI sign-in with its `x-formyl-workspace`: a session is 401 `api_key_required` (a person reads a prompt's record with getPromptRecord). The project is `x-formyl-project` (its slug), or the key's own project (400 `project_required` for a workspace key without it); a `project` query parameter is not read. By `label` (default `production`; `latest` is always the newest version) or by `version`, never both (400 `bad_request`); any other query parameter (a cache-buster) is ignored. The answer's strong `ETag` is the version's ID, quoted, so a label's ETag changes exactly when the label moves; `If-None-Match` with it answers 304 with no body. `Cache-Control: no-cache`, so no shared cache serves a label after it moves. A prompt deleted, or a workspace being deleted, is 404 `unknown_prompt`. 503 when the prompts service could read neither its cache nor S3 (`store_unavailable`) or could not verify the key (`unavailable`): ask again after `Retry-After`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
// Optional, by name: label, version, x_formyl_project, if_none_match (see Parameters).

try {
    $result = $client->getPrompt($name);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getPrompt: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getPromptWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getPromptAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **label** | **string**| The label to fetch (default &#x60;production&#x60;), or &#x60;latest&#x60;, the newest version. | [optional] |
| **version** | **int**| The version to fetch, by its number, in place of a label. | [optional] |
| **x_formyl_project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **if_none_match** | **string**| An ETag this fetch answered before; 304 when it is still the current one. | [optional] |

### Return type

[**\Formyl\Model\PromptFetched**](../Model/PromptFetched.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPromptRecord()`

> `getPromptRecord($name, $project): \Formyl\Model\PromptRecord`

A prompt's record, its labels and their last 50 moves

Needs the `read` scope. The prompt's summary (its newest version and its labels, each with when the prompts service took its current pointer, `publishedAt`, null until then) and its last 50 label moves, newest first: who moved which label from which version to which (`fromVersion` null when the label was set, `toVersion` null when it was removed). This is the console's view of a prompt; agents fetch a prompt's content from the prompts service.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
// Optional, by name: project (see Parameters).

try {
    $result = $client->getPromptRecord($name);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getPromptRecord: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getPromptRecordWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getPromptRecordAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\PromptRecord**](../Model/PromptRecord.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPromptVersion()`

> `getPromptVersion($name, $version, $project): \Formyl\Model\PromptVersion`

One version of a prompt

Needs the `read` scope. 404 `unknown_version` for a number the prompt hasn't got.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
$version = 56; // int | The version's number; anything but an integer of at least 1 is 400 `bad_request`.
// Optional, by name: project (see Parameters).

try {
    $result = $client->getPromptVersion($name, $version);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getPromptVersion: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getPromptVersionWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getPromptVersionAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **version** | **int**| The version&#39;s number; anything but an integer of at least 1 is 400 &#x60;bad_request&#x60;. | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\PromptVersion**](../Model/PromptVersion.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getReviewQueue()`

> `getReviewQueue($queue_id): \Formyl\Model\ReviewQueue`

One review queue, with its counts

Needs the `read` scope (1.20.0).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$queue_id = 'queue_id_example'; // string

try {
    $result = $client->getReviewQueue($queue_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getReviewQueue: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getReviewQueueWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getReviewQueueAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **queue_id** | **string**|  | |

### Return type

[**\Formyl\Model\ReviewQueue**](../Model/ReviewQueue.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getRun()`

> `getRun($run_id): \Formyl\Model\RunDetail`

One run, with how many outputs it has

Needs the `read` scope. Since 1.17.0 it also answers the run's `judgeCost`, and since 1.66.0 its `traceLinks`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string

try {
    $result = $client->getRun($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getRun: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getRunWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getRunAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |

### Return type

[**\Formyl\Model\RunDetail**](../Model/RunDetail.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSetup()`

> `getSetup(): \Formyl\Model\GetSetup200Response`

How far the workspace's setup has got

Needs the `read` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->getSetup();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getSetup: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getSetupWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getSetupAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\GetSetup200Response**](../Model/GetSetup200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTrace()`

> `getTrace($trace_id, $project, $start_us): \Formyl\Model\GetTrace200Response`

One trace, its summary and its spans as a tree

Needs the `read` scope. A trace another workspace or project holds answers exactly as one nobody holds: 404 not_found.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$trace_id = 'trace_id_example'; // string
// Optional, by name: project, start_us (see Parameters).

try {
    $result = $client->getTrace($trace_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getTrace: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getTraceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getTraceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **trace_id** | **string**|  | |
| **project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **start_us** | **int**| The trace&#39;s start (its TraceSummary&#39;s startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace&#39;s retention (at least 30 days; 1.41.0). | [optional] |

### Return type

[**\Formyl\Model\GetTrace200Response**](../Model/GetTrace200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWorkspaceUsage()`

> `getWorkspaceUsage($from, $to): \Formyl\Model\WorkspaceUsage`

The workspace's plan, its limits and its usage

Needs the `read` scope. 1.40.0. Any member's session or a key, a key limited to a project included; the workspace is the caller's own, never one the request names. It answers the plan and how the workspace stands, the limits a person reads, and the period: Team's billing period, or the calendar month (UTC) for Free, a Team at no charge, a lapsed Team and a workspace in early access, whose caps and ceilings are counted by it. `periodSpans` and `refusedSpans` are the period's, and `monthSpans` the calendar month's (Team's ceiling is the month's). They are counted from the hourly usage, so they are up to an hour behind ingest, whose own count is the one a cap is held to. `days` are the days of usage recorded in `from` to `to`: at most 90 days (else 400 `range_too_long`), by default the period's first day (at most 90 days back) to today.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: from, to (see Parameters).

try {
    $result = $client->getWorkspaceUsage();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'getWorkspaceUsage: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->getWorkspaceUsageWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->getWorkspaceUsageAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **\DateTime**| The first day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to the period&#39;s first day. | [optional] |
| **to** | **\DateTime**| The last day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to today. | [optional] |

### Return type

[**\Formyl\Model\WorkspaceUsage**](../Model/WorkspaceUsage.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAcceptances()`

> `listAcceptances($run_id, $limit, $cursor): \Formyl\Model\ListAcceptances200Response`

The run's acceptances, newest first

Needs the `read` scope. 1.38.0. Each result of the run that passed without being proven, and why, newest first. A page holds at most `limit` acceptances (default 50, at most 100), and fewer when their failures are large (about 8 MiB; always at least one); follow `nextCursor` until it is null. A run holds at most 100. It also answers (1.64.0) the run's decision records that let something pass (createDecision's gray `accepted`, `exception`, `no_baseline` and `warn_mode`), in this shape and merged newest first, the decision's ID as `id`; one that repeats an acceptance (the same baseline, `why`, `by` and head commit) is answered once, as the acceptance. A key limited to a project doesn't see decision records whose baseline run is in another project.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
// Optional, by name: limit, cursor (see Parameters).

try {
    $result = $client->listAcceptances($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listAcceptances: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listAcceptancesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listAcceptancesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListAcceptances200Response**](../Model/ListAcceptances200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listApiKeys()`

> `listApiKeys(): \Formyl\Model\ListApiKeys200Response`

The workspace's API keys, never their secrets

Needs the `admin` scope (a session has it).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->listApiKeys();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listApiKeys: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listApiKeysWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listApiKeysAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\ListApiKeys200Response**](../Model/ListApiKeys200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCaseChanges()`

> `listCaseChanges($baseline, $candidate, $scorer, $metric, $over, $under, $order, $side): \Formyl\Model\CaseChangeList`

Every case's change and side for one scorer, metric or share, in one light read

Needs the `read` scope. 1.67.0. For a scorer (`scorer`, as `getCaseComparison` takes it) or a metric or a share (`metric`, with `over` or `under`, as `getMetricCaseComparison` takes them), every case of either run with its `change` and its `side`, in the order those case lists answer them with the same `order` and `side`: a case's place here is its row there. A case's side is `worse`, `better` or `same`: for a scorer a drop is worse; for a metric a rise is worse when lower is better, a drop otherwise; for a share a case now past the threshold is worse, one no longer past it better, any other the same; a change of 0 is the same. A case without a change (in one run only, or of a label scorer) has no side, and `side` with a label scorer is 400. `counts` counts every case of each side, and `none` those with no side, whatever `side` asks for. Keys and numbers only: no outcomes, scores or traces, and no paging; over 8 MiB of answer it is 422 `comparison_too_large` with `unit` `case_changes_bytes`. Nothing is stored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$baseline = 'baseline_example'; // string
$candidate = 'candidate_example'; // string
// Optional, by name: scorer, metric, over, under, order, side (see Parameters).

try {
    $result = $client->listCaseChanges($baseline, $candidate);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listCaseChanges: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listCaseChangesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listCaseChangesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **baseline** | **string**|  | |
| **candidate** | **string**|  | |
| **scorer** | **string**| A scorer both runs are scored by, by ID or name. Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60;. | [optional] |
| **metric** | **string**| &#x60;agent_error_rate&#x60;, or a metric both runs&#39; outputs carry, by name. Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60;. | [optional] |
| **over** | **string**| With &#x60;metric&#x60;, a share of the trials whose values are above this threshold; not with &#x60;under&#x60;. | [optional] |
| **under** | **string**| With &#x60;metric&#x60;, a share of the trials whose values are below this threshold; not with &#x60;over&#x60;. | [optional] |
| **order** | **string**|  | [optional] [default to &#39;change&#39;] |
| **side** | **string**| Only the cases of this side, in the same order; &#x60;counts&#x60; still counts every case. | [optional] |

### Return type

[**\Formyl\Model\CaseChangeList**](../Model/CaseChangeList.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCases()`

> `listCases($dataset_id, $version, $limit, $cursor): \Formyl\Model\ListCases200Response`

The version's cases, by key

Needs the `read` scope. A page holds at most `limit` cases, and fewer when they are large (a page stops at about 8 MiB of cases, and always holds at least one); follow `nextCursor` until it is null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$dataset_id = 'dataset_id_example'; // string
$version = 56; // int | The version's number.
// Optional, by name: limit, cursor (see Parameters).

try {
    $result = $client->listCases($dataset_id, $version);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listCases: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listCasesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listCasesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dataset_id** | **string**|  | |
| **version** | **int**| The version&#39;s number. | |
| **limit** | **int**|  | [optional] [default to 100] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListCases200Response**](../Model/ListCases200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listComparableRuns()`

> `listComparableRuns($run_id, $comparable, $branch, $status, $limit, $cursor): \Formyl\Model\ComparableRuns`

The runs of the run's dataset, and whether each can be compared with it

1.58.0. Needs the `read` scope. The runs of the run's dataset, every version, newest first, not the run itself and not a deleted one. Each answers its `caseCount`, whether it is `comparable` with this run (the same dataset version, and not failed) and `reasons` when it isn't, one of `other_version`, `other_dataset`, `other_project` or `failed`. A run that is still running or has no completed output is listed as comparable. A reason is a plain string, not an enum: show one you don't know as it is. `comparable=true` or `false` lists only those that are or aren't.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
// Optional, by name: comparable, branch, status, limit, cursor (see Parameters).

try {
    $result = $client->listComparableRuns($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listComparableRuns: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listComparableRunsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listComparableRunsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **comparable** | **bool**| &#x60;true&#x60; for the runs that can be compared, &#x60;false&#x60; for those that can&#39;t. Both when left out. | [optional] |
| **branch** | **string**| Only the runs of this git branch. | [optional] |
| **status** | [**\Formyl\Model\RunStatus**](../Model/RunStatus.md)|  | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ComparableRuns**](../Model/ComparableRuns.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listComputeMachines()`

> `listComputeMachines(): \Formyl\Model\ListComputeMachines200Response`

The workspace's machines rented by the hour, each with its models and latest periods

Needs the `read` scope (1.48.0). The workspace's live machines, by name: a machine a team rents by the hour to serve its own models, the models it serves (`{provider, model}`, matched to calls as a workspace price is: the model as sent, an alias, or the model without a trailing date suffix) and when it ran, each running period with its hourly rate. Each carries its last 100 periods, newest first (`morePeriods` when it has more: listComputePeriods pages them). A key limited to a project may read it, as listPrices (machines are the workspace's). A machine's calls are not priced by it yet: a later version shares its hourly cost among the calls in flight on it, once each hour has closed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->listComputeMachines();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listComputeMachines: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listComputeMachinesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listComputeMachinesAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\ListComputeMachines200Response**](../Model/ListComputeMachines200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listComputePeriods()`

> `listComputePeriods($machine_id, $limit, $cursor): \Formyl\Model\ListComputePeriods200Response`

A machine's running periods, newest first

Needs the `read` scope (1.48.0). Every period of one of the workspace's live machines, newest first (by `from`), `limit` a page; follow `nextCursor` until it is null. 404 for a machine that isn't one of the workspace's live machines.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).
// Optional, by name: limit, cursor (see Parameters).

try {
    $result = $client->listComputePeriods($machine_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listComputePeriods: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listComputePeriodsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listComputePeriodsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListComputePeriods200Response**](../Model/ListComputePeriods200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConversations()`

> `listConversations($project, $from, $to, $limit, $cursor): \Formyl\Model\ListConversations200Response`

The project's conversations in the window, latest activity first

Needs the `read` scope. The window's traces grouped by their conversation ID; traces with none are left out.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, from, to, limit, cursor (see Parameters).

try {
    $result = $client->listConversations();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listConversations: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listConversationsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listConversationsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **\DateTime**| The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **\DateTime**| The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListConversations200Response**](../Model/ListConversations200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDatasets()`

> `listDatasets($project): \Formyl\Model\ListDatasets200Response`

The project's datasets, oldest first, each with its versions

Needs the `read` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project (see Parameters).

try {
    $result = $client->listDatasets();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listDatasets: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listDatasetsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listDatasetsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\ListDatasets200Response**](../Model/ListDatasets200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDecisions()`

> `listDecisions($run_id, $limit, $cursor): \Formyl\Model\DecisionsPage`

The run's decision records, newest first

Needs the `read` scope. 1.64.0. The decisions formyl's checks recorded on the run (the candidate each was made for), newest first, each as a summary: without its comparison's body or its policy files' text, which getDecision answers. A page holds at most `limit` records (default 20, at most 100), and fewer when they are large (always at least one); follow `nextCursor` until it is null. A run holds at most 100. It answers whether recording is on or off. A key limited to a project doesn't see records whose baseline run is in another project.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
// Optional, by name: limit, cursor (see Parameters).

try {
    $result = $client->listDecisions($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listDecisions: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listDecisionsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listDecisionsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **limit** | **int**|  | [optional] [default to 20] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\DecisionsPage**](../Model/DecisionsPage.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMetrics()`

> `listMetrics($project): \Formyl\Model\ProjectMetrics`

A project's metrics and their directions

Needs the `read` scope (1.51.0). Each metric name on the outputs sampled from the project's 100 latest runs that are not deleted (the first 200 outputs of each, by case key and trial, those completed `ok`), and every name the project has declared, by name in code-unit order: its declaration (`direction`, `unit`, `setBy`, `setAt`; null when there is none), where a comparison takes its direction from (`source`: `declared`, `name` or `unset`), and the direction its name alone gives (`guessed`, null when the name isn't clear; getComparison's description has the rule). `agent_error_rate`, built in and fixed at lower, isn't listed. A metric only on outputs outside the sample isn't listed, and can still be declared by name (`setMetric`). A project of another workspace, or one being deleted, is 404 `unknown_project`; a key limited to another project is 403 `forbidden_project`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project = 'project_example'; // string | The project's slug or ID.

try {
    $result = $client->listMetrics($project);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listMetrics: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listMetricsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listMetricsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or ID. | |

### Return type

[**\Formyl\Model\ProjectMetrics**](../Model/ProjectMetrics.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOutputs()`

> `listOutputs($run_id, $limit, $cursor): \Formyl\Model\ListOutputs200Response`

The run's outputs, by case key and trial

Needs the `read` scope. Reserved outputs not yet completed are listed with `status` null: with the version's cases and the run's trials, they tell a resumed run which (case, trial) pairs are left. A page holds at most `limit` outputs, and fewer when they are large (about 8 MiB; always at least one); follow `nextCursor` until it is null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
// Optional, by name: limit, cursor (see Parameters).

try {
    $result = $client->listOutputs($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listOutputs: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listOutputsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listOutputsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **limit** | **int**|  | [optional] [default to 100] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListOutputs200Response**](../Model/ListOutputs200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPairings()`

> `listPairings($project, $baseline, $candidate, $scorer, $limit, $cursor): \Formyl\Model\ListPairings200Response`

The project's pairings, newest first

Needs the `read` scope (1.19.0). Each with its counts, status and judge cost, derived now, as `getPairing` answers it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, baseline, candidate, scorer, limit, cursor (see Parameters).

try {
    $result = $client->listPairings();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listPairings: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listPairingsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listPairingsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **baseline** | **string**| Only the pairings of this baseline run. | [optional] |
| **candidate** | **string**| Only the pairings of this candidate run. | [optional] |
| **scorer** | **string**| Only the pairings of this pairwise scorer. | [optional] |
| **limit** | **int**|  | [optional] [default to 20] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListPairings200Response**](../Model/ListPairings200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPricedModels()`

> `listPricedModels($provider): \Formyl\Model\PricedModelListing`

The models a call to a provider can be priced by now, built-in and the workspace's own

Needs the `read` scope (1.31.0). The models of `provider` with a price that applies to a call starting now: formyl's built-in table's and the workspace's own (setPrice), by the provider names the prices rule matches a call's provider by (its name lowercased, then the table's vendor name for it, such as `google` for `gcp.gemini`). Each model once, `source` `workspace` where a call of it is priced by one of the workspace's own prices (it wins over the built-in one; an own price of another model naming it as an alias counts), else `builtin`, with the aliases of the version in force (at most 20); a price set only for a later date is listed once it applies. By model name, at most 1,200. The console's Playground lists them as its Model field's choices, so a model picked has a known price; a model not listed can still be called. A key limited to a project may read it, as listPrices (prices are the workspace's).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$provider = 'provider_example'; // string | As a model key names it (`openai`, `anthropic`, `google`, `openai_compatible`), or as a trace does (`vllm`).

try {
    $result = $client->listPricedModels($provider);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listPricedModels: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listPricedModelsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listPricedModelsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **provider** | **string**| As a model key names it (&#x60;openai&#x60;, &#x60;anthropic&#x60;, &#x60;google&#x60;, &#x60;openai_compatible&#x60;), or as a trace does (&#x60;vllm&#x60;). | |

### Return type

[**\Formyl\Model\PricedModelListing**](../Model/PricedModelListing.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPrices()`

> `listPrices($project): \Formyl\Model\PriceListing`

The models a project used lately, each with the price that applies and its source

Needs the `read` scope. Every model the project's calls used in the last 30 days (from its traces' summaries), with its calls and unpriced calls, the price a call of it would be priced by now and that price's source: `workspace` (the workspace's own, setPrice), `builtin` (formyl's table) or `none`. Also the workspace's own prices of models no call used (with `calls` 0), and for each the workspace's versions set for a later date (`upcoming`). Unpriced models first (`source` none), then by unpriced calls, by calls, then by provider and model; at most 1,000 (`truncated` past that). A price applies by the prices rule: the workspace's own before the built-in table, by the model as sent, an alias or the model without a trailing date suffix; with tiers, by the call's input tokens. While the trace reads can't be answered (during a deploy, say) the answer is 503 `unavailable`, never a list without the models used.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project (see Parameters).

try {
    $result = $client->listPrices();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listPrices: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listPricesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listPricesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\PriceListing**](../Model/PriceListing.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listProjects()`

> `listProjects(): \Formyl\Model\ListProjects200Response`

The workspace's projects

Needs the `read` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->listProjects();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listProjects: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listProjectsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listProjectsAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\ListProjects200Response**](../Model/ListProjects200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPromptVersions()`

> `listPromptVersions($name, $project, $limit, $cursor): \Formyl\Model\ListPromptVersions200Response`

A prompt's versions, newest first

Needs the `read` scope. A page at a time: at most `limit` (1 to 50, default 20); `nextCursor` is null on the last page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
// Optional, by name: project, limit, cursor (see Parameters).

try {
    $result = $client->listPromptVersions($name);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listPromptVersions: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listPromptVersionsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listPromptVersionsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **limit** | **int**|  | [optional] [default to 20] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListPromptVersions200Response**](../Model/ListPromptVersions200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPrompts()`

> `listPrompts($project, $limit, $cursor): \Formyl\Model\ListPrompts200Response`

The project's prompts by name, each with its newest version and its labels

Needs the `read` scope. The project's prompts (not those deleted), by name, a page at a time: at most `limit` (1 to 200, default 50); `nextCursor` is null on the last page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, limit, cursor (see Parameters).

try {
    $result = $client->listPrompts();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listPrompts: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listPromptsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listPromptsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListPrompts200Response**](../Model/ListPrompts200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listProviderKeys()`

> `listProviderKeys(): \Formyl\Model\ListProviderKeys200Response`

The workspace's provider keys, never the keys themselves

Needs the `read` scope; any member, and any key, a key limited to a project included (a project's judges pick a key of the workspace). The workspace's keys, oldest first, each with its name, provider, base URL, last four characters and when it was made and last used (by a judge, or from 1.25.0 the playground). A key itself is never answered after it is saved.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->listProviderKeys();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listProviderKeys: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listProviderKeysWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listProviderKeysAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\ListProviderKeys200Response**](../Model/ListProviderKeys200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listRepricings()`

> `listRepricings(): \Formyl\Model\RepricingListing`

The workspace's repricings of its stored spans, pending ones first

Needs the `read` scope. A price change (setPrice, deletePrice) or a change to formyl's built-in table reprices the workspace's stored spans of the model from `appliesFrom` on, within the retention, in the background: a compactor run every 15 minutes rewrites their cost and their traces' totals. Spans whose sender reported a cost are never repriced. Until a repricing is `complete` a trace may still show its old cost; it completes no sooner than about 40 minutes after it was made (spans priced by ingest's earlier price list are covered too). Pending repricings come first, oldest first, then those completed in the last 7 days, latest first; at most 200 (`truncated` past that). The workspace's own changes (`set_price`, `delete_price`, `seed`) are always listed; a `builtin` one (1.30.0) only once it is complete and changed some of its spans (`spansRepriced` over 0), since formyl writes one for every workspace that may have called the model and most change nothing. Each carries its price change (`change`, 1.30.0). A key limited to a project gets the repricings of the workspace's own prices (which are the workspace's, not a project's) but no `builtin` ones, which go only to workspaces that used the model, and `spansRepriced` null, a count over every project: either would tell it about other projects' calls.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();

try {
    $result = $client->listRepricings();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listRepricings: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listRepricingsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listRepricingsAsync()` returns a Guzzle promise of the answer.

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Formyl\Model\RepricingListing**](../Model/RepricingListing.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listReviewQueues()`

> `listReviewQueues($project, $archived, $limit, $cursor): \Formyl\Model\ListReviewQueues200Response`

The project's review queues, newest first

Needs the `read` scope (1.20.0). Each with its counts now: items `pending` and `done`, and `mine`, those the caller gave the verdict of. Archived queues only with `archived=true`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, archived, limit, cursor (see Parameters).

try {
    $result = $client->listReviewQueues();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listReviewQueues: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listReviewQueuesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listReviewQueuesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **archived** | **bool**| Include archived queues. | [optional] [default to false] |
| **limit** | **int**|  | [optional] [default to 20] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListReviewQueues200Response**](../Model/ListReviewQueues200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listRuns()`

> `listRuns($project, $dataset, $version, $branch, $status, $limit, $cursor): \Formyl\Model\ListRuns200Response`

The project's runs, newest first

Needs the `read` scope. Deleted runs are not listed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, dataset, version, branch, status, limit, cursor (see Parameters).

try {
    $result = $client->listRuns();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listRuns: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listRunsWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listRunsAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **dataset** | **string**| Only the runs of this dataset, by name or id (404 &#x60;unknown_dataset&#x60; when the project has none). | [optional] |
| **version** | **int**| With &#x60;dataset&#x60;, only the runs of this version. | [optional] |
| **branch** | **string**| Only the runs of this git branch. | [optional] |
| **status** | [**\Formyl\Model\RunStatus**](../Model/RunStatus.md)|  | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListRuns200Response**](../Model/ListRuns200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listScorers()`

> `listScorers($project, $name, $archived, $limit, $cursor): \Formyl\Model\ListScorers200Response`

The project's scorers, oldest first

Needs the `read` scope. Archived scorers are left out unless `archived=true` (1.14.0).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, name, archived, limit, cursor (see Parameters).

try {
    $result = $client->listScorers();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listScorers: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listScorersWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listScorersAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **name** | **string**| Only the scorers of this name (one name can have several definitions). | [optional] |
| **archived** | **bool**| With &#x60;true&#x60;, archived scorers are listed too (1.14.0). | [optional] [default to false] |
| **limit** | **int**|  | [optional] [default to 100] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListScorers200Response**](../Model/ListScorers200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listScores()`

> `listScores($run_id, $scorer, $limit, $cursor): \Formyl\Model\ListScores200Response`

The run's scores, by case key, trial, scorer and judge trial

Needs the `read` scope. Every score of the run's outputs, whatever its source; with `scorer` (an ID or a name of one of the run's scorers, else 422 `unknown_scorer`), that scorer's only. Ordered by case key, trial, scorer ID and judge trial. A page holds at most `limit` scores, and fewer when their reasons are long (about 8 MiB; always at least one); follow `nextCursor` until it is null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
// Optional, by name: scorer, limit, cursor (see Parameters).

try {
    $result = $client->listScores($run_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'listScores: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->listScoresWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->listScoresAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **scorer** | **string**| One of the run&#39;s scorers, by ID or name. | [optional] |
| **limit** | **int**|  | [optional] [default to 100] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\ListScores200Response**](../Model/ListScores200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `nextReviewItem()`

> `nextReviewItem($queue_id): \Formyl\Model\ReviewNext`

The next item to review, claimed for 15 minutes

Needs the `write` scope and a person (1.20.0): any member signed in, on the queue's `reviewers` or not; an API key is no person (403 `person_required`). Claims the next item for the caller for 15 minutes: the one they hold already, else the first nobody holds, in the queue's random order. Two reviewers asking at once get different items; a claim not answered in 15 minutes is given out again. The item is blind: the case's input and expected value, and the output (a run's queue) or the two outputs as `a` and `b` (a pairwise queue: which is the baseline is fixed per item, and never said). `item` is null once every item is done or held by another reviewer.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$queue_id = 'queue_id_example'; // string

try {
    $result = $client->nextReviewItem($queue_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'nextReviewItem: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->nextReviewItemWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->nextReviewItemAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **queue_id** | **string**|  | |

### Return type

[**\Formyl\Model\ReviewNext**](../Model/ReviewNext.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removePromptLabel()`

> `removePromptLabel($name, $label, $project)`

Remove a label

Needs the `write` scope; any member or key. The removal is recorded as a move to no version. 404 `unknown_label` for a label the prompt hasn't got.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
$label = 'label_example'; // string | The label (`production`, `staging`, …); never `latest`.
// Optional, by name: project (see Parameters).

try {
    $client->removePromptLabel($name, $label);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'removePromptLabel: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->removePromptLabelWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->removePromptLabelAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **label** | **string**| The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `reportBuiltinPrice()`

> `reportBuiltinPrice($report_builtin_price_request): \Formyl\Model\ReportBuiltinPrice201Response`

Tell formyl a built-in price is wrong, or missing

Needs the `write` scope. The report reaches formyl, which corrects the table; a corrected built-in price is used from its correction. Up to 100 reports a workspace a day (422 `too_many_reports`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$report_builtin_price_request = new \Formyl\Model\ReportBuiltinPriceRequest(); // \Formyl\Model\ReportBuiltinPriceRequest

try {
    $result = $client->reportBuiltinPrice($report_builtin_price_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'reportBuiltinPrice: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->reportBuiltinPriceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->reportBuiltinPriceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **report_builtin_price_request** | [**\Formyl\Model\ReportBuiltinPriceRequest**](../Model/ReportBuiltinPriceRequest.md)|  | |

### Return type

[**\Formyl\Model\ReportBuiltinPrice201Response**](../Model/ReportBuiltinPrice201Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeApiKey()`

> `revokeApiKey($key_id): \Formyl\Model\ApiKey`

Revoke a key

A member may revoke keys they made; an owner may revoke any; both need the `admin` scope (a session has it). A key may revoke itself without `admin` (1.33.0: `formyl logout`). A CLI sign-in revokes only keys its person made, whatever their role (403 `forbidden`; 1.34.0). Revoking a key that is already revoked answers 200 with the key as it is (its `revokedAt` is the first revocation).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$key_id = 'key_id_example'; // string

try {
    $result = $client->revokeApiKey($key_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'revokeApiKey: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->revokeApiKeyWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->revokeApiKeyAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **key_id** | **string**|  | |

### Return type

[**\Formyl\Model\ApiKey**](../Model/ApiKey.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchTraces()`

> `searchTraces($project, $from, $to, $status, $model, $tool, $min_cost_micros, $max_cost_micros, $min_duration_ms, $max_duration_ms, $conversation, $limit, $cursor): \Formyl\Model\SearchTraces200Response`

Search the project's traces, newest first

Needs the `read` scope. A trace's time is its first span's start; a trace is in the window when that is. The filters apply to the trace's whole summary. Metadata filters are sent as `meta.<key>=<value>` (repeatable; every one must match the trace's metadata value for that key), which OpenAPI cannot list as a parameter. A page may hold fewer than `limit` traces; follow `nextCursor` until it is null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
// Optional, by name: project, from, to, status, model, tool, min_cost_micros, max_cost_micros, min_duration_ms, max_duration_ms, conversation, limit, cursor (see Parameters).

try {
    $result = $client->searchTraces();
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'searchTraces: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->searchTracesWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->searchTracesAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **\DateTime**| The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **\DateTime**| The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **status** | **string**| error is a trace with at least one span in error; ok one with none. | [optional] |
| **model** | **string**| A model the trace called. | [optional] |
| **tool** | **string**| A tool the trace called. | [optional] |
| **min_cost_micros** | **int**|  | [optional] |
| **max_cost_micros** | **int**|  | [optional] |
| **min_duration_ms** | **float**|  | [optional] |
| **max_duration_ms** | **float**|  | [optional] |
| **conversation** | **string**|  | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| The previous page&#39;s nextCursor. | [optional] |

### Return type

[**\Formyl\Model\SearchTraces200Response**](../Model/SearchTraces200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setEmailChoice()`

> `setEmailChoice($kind, $set_email_choice_request): \Formyl\Model\EmailChoice`

Turn a kind of email on or off for the caller

Needs the `write` scope and a person, as `getEmailChoices`. For the caller in this workspace only: another workspace's choices, and other members', are their own. 404 for a kind formyl doesn't send.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$kind = \Formyl\Model\EmailKind::REVIEW; // \Formyl\Model\EmailKind
$set_email_choice_request = new \Formyl\Model\SetEmailChoiceRequest(); // \Formyl\Model\SetEmailChoiceRequest

try {
    $result = $client->setEmailChoice($kind, $set_email_choice_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'setEmailChoice: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->setEmailChoiceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->setEmailChoiceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **kind** | [**\Formyl\Model\EmailKind**](../Model/EmailKind.md)|  | |
| **set_email_choice_request** | [**\Formyl\Model\SetEmailChoiceRequest**](../Model/SetEmailChoiceRequest.md)|  | |

### Return type

[**\Formyl\Model\EmailChoice**](../Model/EmailChoice.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setMetric()`

> `setMetric($project, $name, $metric_declaration): \Formyl\Model\ProjectMetric`

Declare a metric's direction in a project

Needs the `write` scope; any member or key (1.51.0). Declares the metric's direction in the project, replacing any declaration of the name: `higher` or `lower`, or `informational` (shown in comparisons with its numbers, never given a verdict, never a limit). It applies to every comparison read after, the runs already made included: the label changes, never the numbers. The name need not be on any output yet. A metric named `.` or `..` can't be declared (no URL path can carry it; 400 `bad_request`): rename it. `direction` anything else is 400 `invalid_direction`; a `unit` that isn't 1 to 24 characters, or holds a control character, 400 `invalid_unit`; `agent_error_rate`, fixed at lower, 422 `reserved_metric`; a project's 1,001st declaration 422 `limit_metric_definitions`, with `limit`.  **Ratio** (1.56.0): `ratio` declares the metric a rate, `numerator` over `denominator`, each the name of an output metric, so comparisons also answer its totals (`MetricComparison.pooled`). Absent keeps the stored ratio, null removes it, an object sets it. Every ratio failure is 400 `invalid_ratio`: a ratio with other keys than the two, a part that isn't a name an output could carry, the two parts the same, a part that is this metric or `agent_error_rate`, a part that has a ratio of its own, or this metric being a part of another metric's ratio (no chains).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$project = 'project_example'; // string | The project's slug or ID.
$name = 'name_example'; // string | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
$metric_declaration = new \Formyl\Model\MetricDeclaration(); // \Formyl\Model\MetricDeclaration

try {
    $result = $client->setMetric($project, $name, $metric_declaration);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'setMetric: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->setMetricWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->setMetricAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **project** | **string**| The project&#39;s slug or ID. | |
| **name** | **string**| The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | |
| **metric_declaration** | [**\Formyl\Model\MetricDeclaration**](../Model/MetricDeclaration.md)|  | |

### Return type

[**\Formyl\Model\ProjectMetric**](../Model/ProjectMetric.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setPrice()`

> `setPrice($price_change): \Formyl\Model\Price`

Set the workspace's own price for a model, from a date

Owners only: a signed-in owner, or an `admin` key of the whole workspace that an owner made (403 `owner_required`; a key without `admin` is 403 `forbidden_scope`, a key limited to a project 403 `forbidden_project`, as prices are the workspace's), while its maker is still an owner (403 `key_creator_not_owner` once they are a member or have left, 1.45.0). The price is the (provider, model)'s next version. It applies to the workspace's calls of the model (its exact name, an alias, or the name with a trailing date suffix removed; `provider` as the trace shows it, such as `openai` or `vllm`, or the vendor's name, such as `google` for any of Google's) that start at or after `effectiveFrom`, in place of the built-in table, until a version from a later date starts. Of the versions whose `effectiveFrom` a call's start has reached, the latest date applies, so a correction back-dated to an earlier date does not replace a version already set from a later one; to replace a version, a scheduled one included, set one with the same `effectiveFrom` (the highest version of a date applies). An alias applies through the version in force: an alias a later version leaves out stops applying from that version's date. Without `effectiveFrom`, it is now when a price applies to the model now (the workspace's own or a built-in one; a price set only for a later date does not), and the start of the workspace's retained data when none does. Ingest uses it for the spans it receives from about 5 minutes on, and (1.13.0) the spans already stored from `effectiveFrom` on, within the retention, are repriced in the background (listRepricings); reported costs never are. A workspace has prices for at most 1,000 models (422 `too_many_prices`) and keeps at most 5,000 versions that can still apply to a span it keeps (422 `too_many_price_versions`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$price_change = new \Formyl\Model\PriceChange(); // \Formyl\Model\PriceChange

try {
    $result = $client->setPrice($price_change);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'setPrice: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->setPriceWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->setPriceAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **price_change** | [**\Formyl\Model\PriceChange**](../Model/PriceChange.md)|  | |

### Return type

[**\Formyl\Model\Price**](../Model/Price.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setPromptLabel()`

> `setPromptLabel($name, $label, $set_prompt_label_request, $project): \Formyl\Model\PromptLabel`

Point a label at a version

Needs the `write` scope; any member or key, `production` included (so CI can promote a prompt). The label is made, or moved, and the move is recorded with who made it (`getPromptRecord`); pointing it where it points already changes and records nothing. A label matches `^[a-z][a-z0-9_-]{0,31}$` (422 `invalid_label`) and is not `latest`, which is always the newest version (422 `reserved_label`). At most 20 labels a prompt (422 `limit_labels`, with `limit`). 404 `unknown_version` for a version the prompt hasn't got. The prompts service serves the move once it is published (`publishedAt`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$name = 'name_example'; // string | The prompt's name, unique in its project.
$label = 'label_example'; // string | The label (`production`, `staging`, …); never `latest`.
$set_prompt_label_request = new \Formyl\Model\SetPromptLabelRequest(); // \Formyl\Model\SetPromptLabelRequest
// Optional, by name: project (see Parameters).

try {
    $result = $client->setPromptLabel($name, $label, $set_prompt_label_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'setPromptLabel: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->setPromptLabelWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->setPromptLabelAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| The prompt&#39;s name, unique in its project. | |
| **label** | **string**| The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | |
| **set_prompt_label_request** | [**\Formyl\Model\SetPromptLabelRequest**](../Model/SetPromptLabelRequest.md)|  | |
| **project** | **string**| The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |

### Return type

[**\Formyl\Model\PromptLabel**](../Model/PromptLabel.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `skipReviewItem()`

> `skipReviewItem($item_id)`

Release the item and move it to the back of its queue

Needs the `write` scope and a person, as `nextReviewItem` (1.20.0). The caller's claim is released and the item given out after every other pending one. Only its holder skips it, as a verdict.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$item_id = 'item_id_example'; // string

try {
    $client->skipReviewItem($item_id);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'skipReviewItem: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->skipReviewItemWithHttpInfo()` takes the same parameters and returns an array: the answer (`null` here), its HTTP status and its headers. `$client->skipReviewItemAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **item_id** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `submitVerdict()`

> `submitVerdict($item_id, $submit_verdict_request): \Formyl\Model\ReviewVerdict`

The item's verdict, recorded once

Needs the `write` scope and a person, as `nextReviewItem` (1.20.0). `value` is checked as an uploaded score's, by the scorer's value type (422 `value_type`; NaN and infinity 422 `value_not_finite`); a pairwise queue's is `A`, `B` or `tie`. A run's item's verdict is a score of the queue's scorer (`source` `human`), in `listScores` and the run's comparisons; a pair's is the candidate's win, loss or tie in the pairing, in the comparison's `pairwise` entry. Only the item's holder gives its verdict: the caller must have claimed it with `nextReviewItem` (409 `item_not_claimed`; a claim of theirs that lapsed with nobody taking the item since still counts), and another reviewer's live claim is 409 `item_taken`. The same verdict (value and reason) again from the same reviewer is 200 with `made: false` and changes nothing; any other on an item with a verdict is 409 `verdict_exists`: a verdict is never replaced.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$item_id = 'item_id_example'; // string
$submit_verdict_request = new \Formyl\Model\SubmitVerdictRequest(); // \Formyl\Model\SubmitVerdictRequest

try {
    $result = $client->submitVerdict($item_id, $submit_verdict_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'submitVerdict: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->submitVerdictWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->submitVerdictAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **item_id** | **string**|  | |
| **submit_verdict_request** | [**\Formyl\Model\SubmitVerdictRequest**](../Model/SubmitVerdictRequest.md)|  | |

### Return type

[**\Formyl\Model\ReviewVerdict**](../Model/ReviewVerdict.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unarchiveScorer()`

> `unarchiveScorer($scorer_id): \Formyl\Model\Scorer`

Unarchive a scorer, so new runs can use it again

Owners only, as archiveScorer. Idempotent: unarchiving a scorer that isn't archived answers it as it is (1.14.0).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$scorer_id = 'scorer_id_example'; // string

try {
    $result = $client->unarchiveScorer($scorer_id);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'unarchiveScorer: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->unarchiveScorerWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->unarchiveScorerAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scorer_id** | **string**|  | |

### Return type

[**\Formyl\Model\Scorer**](../Model/Scorer.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateComputeMachine()`

> `updateComputeMachine($machine_id, $compute_machine_update): \Formyl\Model\ComputeMachineChange`

Rename a machine, or change the models it serves

Owners only, as createComputeMachine (1.48.0). `models`, when given, replaces the list. A change of models settles again the calls of every period of every machine in its pool before the change and after it (the pools it leaves and joins split their cost anew; `resettles`); a new name alone changes no cost (`resettles` null). 404 for a machine that isn't one of the workspace's live machines.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).
$compute_machine_update = new \Formyl\Model\ComputeMachineUpdate(); // \Formyl\Model\ComputeMachineUpdate

try {
    $result = $client->updateComputeMachine($machine_id, $compute_machine_update);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'updateComputeMachine: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->updateComputeMachineWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->updateComputeMachineAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |
| **compute_machine_update** | [**\Formyl\Model\ComputeMachineUpdate**](../Model/ComputeMachineUpdate.md)|  | |

### Return type

[**\Formyl\Model\ComputeMachineChange**](../Model/ComputeMachineChange.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateComputePeriod()`

> `updateComputePeriod($machine_id, $period_id, $compute_period_update): \Formyl\Model\ComputePeriodChange`

Change a period's start, end or rate; a machine stopped now is its period's `to` set to now

Owners only, as createComputeMachine (1.48.0). Each field given replaces the period's; `to` null is running now. A new `from` is held to the bounds of a new period's; the period still may not overlap another (409 `period_overlap`). The calls of the old range and the new are settled again (`resettles`; null when nothing changed). 404 for a period that isn't one of the machine's, or a machine that isn't one of the workspace's live machines.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$machine_id = 'machine_id_example'; // string | A machine of the workspace (listComputeMachines).
$period_id = 'period_id_example'; // string
$compute_period_update = new \Formyl\Model\ComputePeriodUpdate(); // \Formyl\Model\ComputePeriodUpdate

try {
    $result = $client->updateComputePeriod($machine_id, $period_id, $compute_period_update);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'updateComputePeriod: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->updateComputePeriodWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->updateComputePeriodAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **machine_id** | **string**| A machine of the workspace (listComputeMachines). | |
| **period_id** | **string**|  | |
| **compute_period_update** | [**\Formyl\Model\ComputePeriodUpdate**](../Model/ComputePeriodUpdate.md)|  | |

### Return type

[**\Formyl\Model\ComputePeriodChange**](../Model/ComputePeriodChange.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadScores()`

> `uploadScores($run_id, $idempotency_key, $upload_scores_request): \Formyl\Model\UploadScores200Response`

Upload scores of completed outputs, all or none

Needs the `write` scope and an `Idempotency-Key`, which is kept, for its run, on each score it records. A score is one output (`caseKey`, `trial`) scored by one of the run's scorers (`scorer`: its ID or its name; a run's scorers have one name each), of kind `upload`: `check` and `judge` scores are formyl's own, and `human` scores are people's verdicts, written by review (422 `scorer_not_uploadable`). The value is a number, a boolean or a label (a string of 1 to 200 characters), as the scorer's `valueType` says; anything else, or none, is 422 `value_type`, and NaN or infinity (as Python's json writes them, bare, or a number too big) 422 `value_not_finite`. The output must be completed (409 `output_not_complete`). A score is recorded once: one already recorded with the same value and reason is answered as if recorded now and nothing changes (a replay after a lost answer, under the same key or a new one); with another value or reason it is 409, `idempotency_key_reused` when this key recorded it and `score_exists` otherwise. A score is never replaced: to correct a run's scores, make a new run, send its outcomes again with `completeOutputs` and upload the corrected scores. Up to 10,000 scores a request, a reason at most 16 KiB, the body at most 32 MiB: over a limit, 413 naming it. Scores can be uploaded after the run is finished. Answers each score's ID, in the order sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
$run_id = 'run_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
$upload_scores_request = new \Formyl\Model\UploadScoresRequest(); // \Formyl\Model\UploadScoresRequest

try {
    $result = $client->uploadScores($run_id, $idempotency_key, $upload_scores_request);
    print_r($result);
} catch (Formyl\ApiException $e) {
    // An answer that isn't a success: its HTTP status, and its body (the API's JSON error).
    echo 'uploadScores: ', $e->getCode(), ' ', $e->getResponseBody(), PHP_EOL;
}
```

`$client->uploadScoresWithHttpInfo()` takes the same parameters and returns an array: the answer, its HTTP status and its headers. `$client->uploadScoresAsync()` returns a Guzzle promise of the answer.

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_id** | **string**|  | |
| **idempotency_key** | **string**| Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **upload_scores_request** | [**\Formyl\Model\UploadScoresRequest**](../Model/UploadScoresRequest.md)|  | |

### Return type

[**\Formyl\Model\UploadScores200Response**](../Model/UploadScores200Response.md)

### Authorization

[bearer](../../README.md#bearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
