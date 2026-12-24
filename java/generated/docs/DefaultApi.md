# DefaultApi

All URIs are relative to *https://api.formyl.ai*

| Method | HTTP request | Description |
|------------- | ------------- | -------------|
| [**addCases**](DefaultApi.md#addCases) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases | Add cases to a draft version, all or none |
| [**addCasesWithHttpInfo**](DefaultApi.md#addCasesWithHttpInfo) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases | Add cases to a draft version, all or none |
| [**addCasesFromTraces**](DefaultApi.md#addCasesFromTraces) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases/from-traces | Make cases of a draft version from traces |
| [**addCasesFromTracesWithHttpInfo**](DefaultApi.md#addCasesFromTracesWithHttpInfo) | **POST** /v1/datasets/{datasetId}/versions/{version}/cases/from-traces | Make cases of a draft version from traces |
| [**addComputePeriod**](DefaultApi.md#addComputePeriod) | **POST** /v1/compute/machines/{machineId}/periods | Add a time a machine ran, or runs from now, with its hourly rate |
| [**addComputePeriodWithHttpInfo**](DefaultApi.md#addComputePeriodWithHttpInfo) | **POST** /v1/compute/machines/{machineId}/periods | Add a time a machine ran, or runs from now, with its hourly rate |
| [**archiveReviewQueue**](DefaultApi.md#archiveReviewQueue) | **POST** /v1/review-queues/{queueId}/archive | Archive a review queue |
| [**archiveReviewQueueWithHttpInfo**](DefaultApi.md#archiveReviewQueueWithHttpInfo) | **POST** /v1/review-queues/{queueId}/archive | Archive a review queue |
| [**archiveScorer**](DefaultApi.md#archiveScorer) | **POST** /v1/scorers/{scorerId}/archive | Archive a scorer, so new runs can&#39;t use it |
| [**archiveScorerWithHttpInfo**](DefaultApi.md#archiveScorerWithHttpInfo) | **POST** /v1/scorers/{scorerId}/archive | Archive a scorer, so new runs can&#39;t use it |
| [**checkProviderKey**](DefaultApi.md#checkProviderKey) | **POST** /v1/provider-keys/{providerKeyId}/check | Whether the provider takes the key |
| [**checkProviderKeyWithHttpInfo**](DefaultApi.md#checkProviderKeyWithHttpInfo) | **POST** /v1/provider-keys/{providerKeyId}/check | Whether the provider takes the key |
| [**completeOutputs**](DefaultApi.md#completeOutputs) | **PUT** /v1/runs/{runId}/outputs | Complete outputs, reserved or not, all or none |
| [**completeOutputsWithHttpInfo**](DefaultApi.md#completeOutputsWithHttpInfo) | **PUT** /v1/runs/{runId}/outputs | Complete outputs, reserved or not, all or none |
| [**createAcceptance**](DefaultApi.md#createAcceptance) | **POST** /v1/runs/{runId}/acceptances | Record that a result of the run passed without being proven, and why |
| [**createAcceptanceWithHttpInfo**](DefaultApi.md#createAcceptanceWithHttpInfo) | **POST** /v1/runs/{runId}/acceptances | Record that a result of the run passed without being proven, and why |
| [**createApiKey**](DefaultApi.md#createApiKey) | **POST** /v1/api-keys | Make an API key; the secret is shown once |
| [**createApiKeyWithHttpInfo**](DefaultApi.md#createApiKeyWithHttpInfo) | **POST** /v1/api-keys | Make an API key; the secret is shown once |
| [**createComputeMachine**](DefaultApi.md#createComputeMachine) | **POST** /v1/compute/machines | Add a machine the workspace rents by the hour, with its first running period |
| [**createComputeMachineWithHttpInfo**](DefaultApi.md#createComputeMachineWithHttpInfo) | **POST** /v1/compute/machines | Add a machine the workspace rents by the hour, with its first running period |
| [**createDataset**](DefaultApi.md#createDataset) | **POST** /v1/datasets | Make a dataset, with version 1, an empty draft |
| [**createDatasetWithHttpInfo**](DefaultApi.md#createDatasetWithHttpInfo) | **POST** /v1/datasets | Make a dataset, with version 1, an empty draft |
| [**createDatasetVersion**](DefaultApi.md#createDatasetVersion) | **POST** /v1/datasets/{datasetId}/versions | Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases |
| [**createDatasetVersionWithHttpInfo**](DefaultApi.md#createDatasetVersionWithHttpInfo) | **POST** /v1/datasets/{datasetId}/versions | Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases |
| [**createDecision**](DefaultApi.md#createDecision) | **POST** /v1/runs/{runId}/decisions | Record a check&#39;s decision on the run, with what it was decided on |
| [**createDecisionWithHttpInfo**](DefaultApi.md#createDecisionWithHttpInfo) | **POST** /v1/runs/{runId}/decisions | Record a check&#39;s decision on the run, with what it was decided on |
| [**createOutputs**](DefaultApi.md#createOutputs) | **POST** /v1/runs/{runId}/outputs | Reserve outputs before running them, so each has an ID |
| [**createOutputsWithHttpInfo**](DefaultApi.md#createOutputsWithHttpInfo) | **POST** /v1/runs/{runId}/outputs | Reserve outputs before running them, so each has an ID |
| [**createPairing**](DefaultApi.md#createPairing) | **POST** /v1/pairings | The pairing of two runs by a pairwise judge, made if there is none, and judged |
| [**createPairingWithHttpInfo**](DefaultApi.md#createPairingWithHttpInfo) | **POST** /v1/pairings | The pairing of two runs by a pairwise judge, made if there is none, and judged |
| [**createPlaygroundEvaluation**](DefaultApi.md#createPlaygroundEvaluation) | **POST** /v1/playground/evaluations | Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key |
| [**createPlaygroundEvaluationWithHttpInfo**](DefaultApi.md#createPlaygroundEvaluationWithHttpInfo) | **POST** /v1/playground/evaluations | Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key |
| [**createProject**](DefaultApi.md#createProject) | **POST** /v1/projects | Make a project |
| [**createProjectWithHttpInfo**](DefaultApi.md#createProjectWithHttpInfo) | **POST** /v1/projects | Make a project |
| [**createPromptVersion**](DefaultApi.md#createPromptVersion) | **POST** /v1/prompts/{name}/versions | Make a prompt&#39;s next version, and the prompt with its first |
| [**createPromptVersionWithHttpInfo**](DefaultApi.md#createPromptVersionWithHttpInfo) | **POST** /v1/prompts/{name}/versions | Make a prompt&#39;s next version, and the prompt with its first |
| [**createProviderKey**](DefaultApi.md#createProviderKey) | **POST** /v1/provider-keys | Save a model key for the workspace&#39;s judges |
| [**createProviderKeyWithHttpInfo**](DefaultApi.md#createProviderKeyWithHttpInfo) | **POST** /v1/provider-keys | Save a model key for the workspace&#39;s judges |
| [**createReviewQueue**](DefaultApi.md#createReviewQueue) | **POST** /v1/review-queues | A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none |
| [**createReviewQueueWithHttpInfo**](DefaultApi.md#createReviewQueueWithHttpInfo) | **POST** /v1/review-queues | A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none |
| [**createRun**](DefaultApi.md#createRun) | **POST** /v1/runs | Start a run of a dataset version; the version is frozen |
| [**createRunWithHttpInfo**](DefaultApi.md#createRunWithHttpInfo) | **POST** /v1/runs | Start a run of a dataset version; the version is frozen |
| [**createScorer**](DefaultApi.md#createScorer) | **POST** /v1/scorers | The scorer of a definition, made if the project has none |
| [**createScorerWithHttpInfo**](DefaultApi.md#createScorerWithHttpInfo) | **POST** /v1/scorers | The scorer of a definition, made if the project has none |
| [**deleteCase**](DefaultApi.md#deleteCase) | **DELETE** /v1/datasets/{datasetId}/versions/{version}/cases/{key} | Delete a case from a draft version |
| [**deleteCaseWithHttpInfo**](DefaultApi.md#deleteCaseWithHttpInfo) | **DELETE** /v1/datasets/{datasetId}/versions/{version}/cases/{key} | Delete a case from a draft version |
| [**deleteComputeMachine**](DefaultApi.md#deleteComputeMachine) | **DELETE** /v1/compute/machines/{machineId} | Delete a machine; its periods stop applying |
| [**deleteComputeMachineWithHttpInfo**](DefaultApi.md#deleteComputeMachineWithHttpInfo) | **DELETE** /v1/compute/machines/{machineId} | Delete a machine; its periods stop applying |
| [**deleteComputePeriod**](DefaultApi.md#deleteComputePeriod) | **DELETE** /v1/compute/machines/{machineId}/periods/{periodId} | Delete a period; its calls are priced as if the machine hadn&#39;t run then |
| [**deleteComputePeriodWithHttpInfo**](DefaultApi.md#deleteComputePeriodWithHttpInfo) | **DELETE** /v1/compute/machines/{machineId}/periods/{periodId} | Delete a period; its calls are priced as if the machine hadn&#39;t run then |
| [**deleteDataset**](DefaultApi.md#deleteDataset) | **DELETE** /v1/datasets/{datasetId} | Delete a dataset and its cases |
| [**deleteDatasetWithHttpInfo**](DefaultApi.md#deleteDatasetWithHttpInfo) | **DELETE** /v1/datasets/{datasetId} | Delete a dataset and its cases |
| [**deleteMetric**](DefaultApi.md#deleteMetric) | **DELETE** /v1/projects/{project}/metrics/{name} | Take a metric&#39;s declared direction away |
| [**deleteMetricWithHttpInfo**](DefaultApi.md#deleteMetricWithHttpInfo) | **DELETE** /v1/projects/{project}/metrics/{name} | Take a metric&#39;s declared direction away |
| [**deletePrice**](DefaultApi.md#deletePrice) | **DELETE** /v1/prices | Stop using the workspace&#39;s own price for a model |
| [**deletePriceWithHttpInfo**](DefaultApi.md#deletePriceWithHttpInfo) | **DELETE** /v1/prices | Stop using the workspace&#39;s own price for a model |
| [**deleteProject**](DefaultApi.md#deleteProject) | **DELETE** /v1/projects/{projectId} | Delete a project and everything in it |
| [**deleteProjectWithHttpInfo**](DefaultApi.md#deleteProjectWithHttpInfo) | **DELETE** /v1/projects/{projectId} | Delete a project and everything in it |
| [**deletePrompt**](DefaultApi.md#deletePrompt) | **DELETE** /v1/prompts/{name} | Delete a prompt, its versions, labels and their record |
| [**deletePromptWithHttpInfo**](DefaultApi.md#deletePromptWithHttpInfo) | **DELETE** /v1/prompts/{name} | Delete a prompt, its versions, labels and their record |
| [**deleteProviderKey**](DefaultApi.md#deleteProviderKey) | **DELETE** /v1/provider-keys/{providerKeyId} | Delete a provider key |
| [**deleteProviderKeyWithHttpInfo**](DefaultApi.md#deleteProviderKeyWithHttpInfo) | **DELETE** /v1/provider-keys/{providerKeyId} | Delete a provider key |
| [**deleteRun**](DefaultApi.md#deleteRun) | **DELETE** /v1/runs/{runId} | Delete a run, its outputs and their scores |
| [**deleteRunWithHttpInfo**](DefaultApi.md#deleteRunWithHttpInfo) | **DELETE** /v1/runs/{runId} | Delete a run, its outputs and their scores |
| [**deleteTrace**](DefaultApi.md#deleteTrace) | **DELETE** /v1/traces/{traceId} | Delete one trace |
| [**deleteTraceWithHttpInfo**](DefaultApi.md#deleteTraceWithHttpInfo) | **DELETE** /v1/traces/{traceId} | Delete one trace |
| [**estimateComparison**](DefaultApi.md#estimateComparison) | **GET** /v1/comparisons/estimate | How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost |
| [**estimateComparisonWithHttpInfo**](DefaultApi.md#estimateComparisonWithHttpInfo) | **GET** /v1/comparisons/estimate | How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost |
| [**finishRun**](DefaultApi.md#finishRun) | **POST** /v1/runs/{runId}/finish | Finish a run, finished or failed |
| [**finishRunWithHttpInfo**](DefaultApi.md#finishRunWithHttpInfo) | **POST** /v1/runs/{runId}/finish | Finish a run, finished or failed |
| [**getCaseComparison**](DefaultApi.md#getCaseComparison) | **GET** /v1/comparisons/cases | One scorer&#39;s cases in a baseline and a candidate run, by how much they changed |
| [**getCaseComparisonWithHttpInfo**](DefaultApi.md#getCaseComparisonWithHttpInfo) | **GET** /v1/comparisons/cases | One scorer&#39;s cases in a baseline and a candidate run, by how much they changed |
| [**getComparison**](DefaultApi.md#getComparison) | **GET** /v1/comparisons | Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric |
| [**getComparisonWithHttpInfo**](DefaultApi.md#getComparisonWithHttpInfo) | **GET** /v1/comparisons | Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric |
| [**getComputeUsage**](DefaultApi.md#getComputeUsage) | **GET** /v1/compute/usage | The workspace&#39;s machines&#39; settled cost by day, idle time apart |
| [**getComputeUsageWithHttpInfo**](DefaultApi.md#getComputeUsageWithHttpInfo) | **GET** /v1/compute/usage | The workspace&#39;s machines&#39; settled cost by day, idle time apart |
| [**getConversation**](DefaultApi.md#getConversation) | **GET** /v1/conversations/{conversationId} | One conversation and its traces, oldest first |
| [**getConversationWithHttpInfo**](DefaultApi.md#getConversationWithHttpInfo) | **GET** /v1/conversations/{conversationId} | One conversation and its traces, oldest first |
| [**getDailyTotals**](DefaultApi.md#getDailyTotals) | **GET** /v1/projects/{project}/daily-totals | A project&#39;s daily totals, summed by day or by model |
| [**getDailyTotalsWithHttpInfo**](DefaultApi.md#getDailyTotalsWithHttpInfo) | **GET** /v1/projects/{project}/daily-totals | A project&#39;s daily totals, summed by day or by model |
| [**getDataset**](DefaultApi.md#getDataset) | **GET** /v1/datasets/{datasetId} | One dataset and its versions |
| [**getDatasetWithHttpInfo**](DefaultApi.md#getDatasetWithHttpInfo) | **GET** /v1/datasets/{datasetId} | One dataset and its versions |
| [**getDecision**](DefaultApi.md#getDecision) | **GET** /v1/decisions/{decisionId} | One decision record, whole |
| [**getDecisionWithHttpInfo**](DefaultApi.md#getDecisionWithHttpInfo) | **GET** /v1/decisions/{decisionId} | One decision record, whole |
| [**getDeletion**](DefaultApi.md#getDeletion) | **GET** /v1/deletions/{deletionId} | The status of a deletion |
| [**getDeletionWithHttpInfo**](DefaultApi.md#getDeletionWithHttpInfo) | **GET** /v1/deletions/{deletionId} | The status of a deletion |
| [**getEmailChoices**](DefaultApi.md#getEmailChoices) | **GET** /v1/email/choices | The caller&#39;s email choices in the workspace |
| [**getEmailChoicesWithHttpInfo**](DefaultApi.md#getEmailChoicesWithHttpInfo) | **GET** /v1/email/choices | The caller&#39;s email choices in the workspace |
| [**getMe**](DefaultApi.md#getMe) | **GET** /v1/me | The caller&#39;s workspace and role |
| [**getMeWithHttpInfo**](DefaultApi.md#getMeWithHttpInfo) | **GET** /v1/me | The caller&#39;s workspace and role |
| [**getMetricCaseComparison**](DefaultApi.md#getMetricCaseComparison) | **GET** /v1/comparisons/metric-cases | The cases behind a metric or a share in a baseline and a candidate run, by how much they changed |
| [**getMetricCaseComparisonWithHttpInfo**](DefaultApi.md#getMetricCaseComparisonWithHttpInfo) | **GET** /v1/comparisons/metric-cases | The cases behind a metric or a share in a baseline and a candidate run, by how much they changed |
| [**getOverview**](DefaultApi.md#getOverview) | **GET** /v1/overview | Cost and latency over the window |
| [**getOverviewWithHttpInfo**](DefaultApi.md#getOverviewWithHttpInfo) | **GET** /v1/overview | Cost and latency over the window |
| [**getPairing**](DefaultApi.md#getPairing) | **GET** /v1/pairings/{pairingId} | One pairing, with its counts, status and judge cost |
| [**getPairingWithHttpInfo**](DefaultApi.md#getPairingWithHttpInfo) | **GET** /v1/pairings/{pairingId} | One pairing, with its counts, status and judge cost |
| [**getProject**](DefaultApi.md#getProject) | **GET** /v1/projects/{projectId} | One project |
| [**getProjectWithHttpInfo**](DefaultApi.md#getProjectWithHttpInfo) | **GET** /v1/projects/{projectId} | One project |
| [**getPrompt**](DefaultApi.md#getPrompt) | **GET** /v1/prompts/{name} | Fetch a prompt&#39;s version by label or number, as an agent does |
| [**getPromptWithHttpInfo**](DefaultApi.md#getPromptWithHttpInfo) | **GET** /v1/prompts/{name} | Fetch a prompt&#39;s version by label or number, as an agent does |
| [**getPromptRecord**](DefaultApi.md#getPromptRecord) | **GET** /v1/prompts/{name}/record | A prompt&#39;s record, its labels and their last 50 moves |
| [**getPromptRecordWithHttpInfo**](DefaultApi.md#getPromptRecordWithHttpInfo) | **GET** /v1/prompts/{name}/record | A prompt&#39;s record, its labels and their last 50 moves |
| [**getPromptVersion**](DefaultApi.md#getPromptVersion) | **GET** /v1/prompts/{name}/versions/{version} | One version of a prompt |
| [**getPromptVersionWithHttpInfo**](DefaultApi.md#getPromptVersionWithHttpInfo) | **GET** /v1/prompts/{name}/versions/{version} | One version of a prompt |
| [**getReviewQueue**](DefaultApi.md#getReviewQueue) | **GET** /v1/review-queues/{queueId} | One review queue, with its counts |
| [**getReviewQueueWithHttpInfo**](DefaultApi.md#getReviewQueueWithHttpInfo) | **GET** /v1/review-queues/{queueId} | One review queue, with its counts |
| [**getRun**](DefaultApi.md#getRun) | **GET** /v1/runs/{runId} | One run, with how many outputs it has |
| [**getRunWithHttpInfo**](DefaultApi.md#getRunWithHttpInfo) | **GET** /v1/runs/{runId} | One run, with how many outputs it has |
| [**getSetup**](DefaultApi.md#getSetup) | **GET** /v1/setup | How far the workspace&#39;s setup has got |
| [**getSetupWithHttpInfo**](DefaultApi.md#getSetupWithHttpInfo) | **GET** /v1/setup | How far the workspace&#39;s setup has got |
| [**getTrace**](DefaultApi.md#getTrace) | **GET** /v1/traces/{traceId} | One trace, its summary and its spans as a tree |
| [**getTraceWithHttpInfo**](DefaultApi.md#getTraceWithHttpInfo) | **GET** /v1/traces/{traceId} | One trace, its summary and its spans as a tree |
| [**getWorkspaceUsage**](DefaultApi.md#getWorkspaceUsage) | **GET** /v1/workspace/usage | The workspace&#39;s plan, its limits and its usage |
| [**getWorkspaceUsageWithHttpInfo**](DefaultApi.md#getWorkspaceUsageWithHttpInfo) | **GET** /v1/workspace/usage | The workspace&#39;s plan, its limits and its usage |
| [**listAcceptances**](DefaultApi.md#listAcceptances) | **GET** /v1/runs/{runId}/acceptances | The run&#39;s acceptances, newest first |
| [**listAcceptancesWithHttpInfo**](DefaultApi.md#listAcceptancesWithHttpInfo) | **GET** /v1/runs/{runId}/acceptances | The run&#39;s acceptances, newest first |
| [**listApiKeys**](DefaultApi.md#listApiKeys) | **GET** /v1/api-keys | The workspace&#39;s API keys, never their secrets |
| [**listApiKeysWithHttpInfo**](DefaultApi.md#listApiKeysWithHttpInfo) | **GET** /v1/api-keys | The workspace&#39;s API keys, never their secrets |
| [**listCases**](DefaultApi.md#listCases) | **GET** /v1/datasets/{datasetId}/versions/{version}/cases | The version&#39;s cases, by key |
| [**listCasesWithHttpInfo**](DefaultApi.md#listCasesWithHttpInfo) | **GET** /v1/datasets/{datasetId}/versions/{version}/cases | The version&#39;s cases, by key |
| [**listComparableRuns**](DefaultApi.md#listComparableRuns) | **GET** /v1/runs/{runId}/comparable | The runs of the run&#39;s dataset, and whether each can be compared with it |
| [**listComparableRunsWithHttpInfo**](DefaultApi.md#listComparableRunsWithHttpInfo) | **GET** /v1/runs/{runId}/comparable | The runs of the run&#39;s dataset, and whether each can be compared with it |
| [**listComputeMachines**](DefaultApi.md#listComputeMachines) | **GET** /v1/compute/machines | The workspace&#39;s machines rented by the hour, each with its models and latest periods |
| [**listComputeMachinesWithHttpInfo**](DefaultApi.md#listComputeMachinesWithHttpInfo) | **GET** /v1/compute/machines | The workspace&#39;s machines rented by the hour, each with its models and latest periods |
| [**listComputePeriods**](DefaultApi.md#listComputePeriods) | **GET** /v1/compute/machines/{machineId}/periods | A machine&#39;s running periods, newest first |
| [**listComputePeriodsWithHttpInfo**](DefaultApi.md#listComputePeriodsWithHttpInfo) | **GET** /v1/compute/machines/{machineId}/periods | A machine&#39;s running periods, newest first |
| [**listConversations**](DefaultApi.md#listConversations) | **GET** /v1/conversations | The project&#39;s conversations in the window, latest activity first |
| [**listConversationsWithHttpInfo**](DefaultApi.md#listConversationsWithHttpInfo) | **GET** /v1/conversations | The project&#39;s conversations in the window, latest activity first |
| [**listDatasets**](DefaultApi.md#listDatasets) | **GET** /v1/datasets | The project&#39;s datasets, oldest first, each with its versions |
| [**listDatasetsWithHttpInfo**](DefaultApi.md#listDatasetsWithHttpInfo) | **GET** /v1/datasets | The project&#39;s datasets, oldest first, each with its versions |
| [**listDecisions**](DefaultApi.md#listDecisions) | **GET** /v1/runs/{runId}/decisions | The run&#39;s decision records, newest first |
| [**listDecisionsWithHttpInfo**](DefaultApi.md#listDecisionsWithHttpInfo) | **GET** /v1/runs/{runId}/decisions | The run&#39;s decision records, newest first |
| [**listMetrics**](DefaultApi.md#listMetrics) | **GET** /v1/projects/{project}/metrics | A project&#39;s metrics and their directions |
| [**listMetricsWithHttpInfo**](DefaultApi.md#listMetricsWithHttpInfo) | **GET** /v1/projects/{project}/metrics | A project&#39;s metrics and their directions |
| [**listOutputs**](DefaultApi.md#listOutputs) | **GET** /v1/runs/{runId}/outputs | The run&#39;s outputs, by case key and trial |
| [**listOutputsWithHttpInfo**](DefaultApi.md#listOutputsWithHttpInfo) | **GET** /v1/runs/{runId}/outputs | The run&#39;s outputs, by case key and trial |
| [**listPairings**](DefaultApi.md#listPairings) | **GET** /v1/pairings | The project&#39;s pairings, newest first |
| [**listPairingsWithHttpInfo**](DefaultApi.md#listPairingsWithHttpInfo) | **GET** /v1/pairings | The project&#39;s pairings, newest first |
| [**listPricedModels**](DefaultApi.md#listPricedModels) | **GET** /v1/prices/models | The models a call to a provider can be priced by now, built-in and the workspace&#39;s own |
| [**listPricedModelsWithHttpInfo**](DefaultApi.md#listPricedModelsWithHttpInfo) | **GET** /v1/prices/models | The models a call to a provider can be priced by now, built-in and the workspace&#39;s own |
| [**listPrices**](DefaultApi.md#listPrices) | **GET** /v1/prices | The models a project used lately, each with the price that applies and its source |
| [**listPricesWithHttpInfo**](DefaultApi.md#listPricesWithHttpInfo) | **GET** /v1/prices | The models a project used lately, each with the price that applies and its source |
| [**listProjects**](DefaultApi.md#listProjects) | **GET** /v1/projects | The workspace&#39;s projects |
| [**listProjectsWithHttpInfo**](DefaultApi.md#listProjectsWithHttpInfo) | **GET** /v1/projects | The workspace&#39;s projects |
| [**listPromptVersions**](DefaultApi.md#listPromptVersions) | **GET** /v1/prompts/{name}/versions | A prompt&#39;s versions, newest first |
| [**listPromptVersionsWithHttpInfo**](DefaultApi.md#listPromptVersionsWithHttpInfo) | **GET** /v1/prompts/{name}/versions | A prompt&#39;s versions, newest first |
| [**listPrompts**](DefaultApi.md#listPrompts) | **GET** /v1/prompts | The project&#39;s prompts by name, each with its newest version and its labels |
| [**listPromptsWithHttpInfo**](DefaultApi.md#listPromptsWithHttpInfo) | **GET** /v1/prompts | The project&#39;s prompts by name, each with its newest version and its labels |
| [**listProviderKeys**](DefaultApi.md#listProviderKeys) | **GET** /v1/provider-keys | The workspace&#39;s provider keys, never the keys themselves |
| [**listProviderKeysWithHttpInfo**](DefaultApi.md#listProviderKeysWithHttpInfo) | **GET** /v1/provider-keys | The workspace&#39;s provider keys, never the keys themselves |
| [**listRepricings**](DefaultApi.md#listRepricings) | **GET** /v1/prices/repricings | The workspace&#39;s repricings of its stored spans, pending ones first |
| [**listRepricingsWithHttpInfo**](DefaultApi.md#listRepricingsWithHttpInfo) | **GET** /v1/prices/repricings | The workspace&#39;s repricings of its stored spans, pending ones first |
| [**listReviewQueues**](DefaultApi.md#listReviewQueues) | **GET** /v1/review-queues | The project&#39;s review queues, newest first |
| [**listReviewQueuesWithHttpInfo**](DefaultApi.md#listReviewQueuesWithHttpInfo) | **GET** /v1/review-queues | The project&#39;s review queues, newest first |
| [**listRuns**](DefaultApi.md#listRuns) | **GET** /v1/runs | The project&#39;s runs, newest first |
| [**listRunsWithHttpInfo**](DefaultApi.md#listRunsWithHttpInfo) | **GET** /v1/runs | The project&#39;s runs, newest first |
| [**listScorers**](DefaultApi.md#listScorers) | **GET** /v1/scorers | The project&#39;s scorers, oldest first |
| [**listScorersWithHttpInfo**](DefaultApi.md#listScorersWithHttpInfo) | **GET** /v1/scorers | The project&#39;s scorers, oldest first |
| [**listScores**](DefaultApi.md#listScores) | **GET** /v1/runs/{runId}/scores | The run&#39;s scores, by case key, trial, scorer and judge trial |
| [**listScoresWithHttpInfo**](DefaultApi.md#listScoresWithHttpInfo) | **GET** /v1/runs/{runId}/scores | The run&#39;s scores, by case key, trial, scorer and judge trial |
| [**nextReviewItem**](DefaultApi.md#nextReviewItem) | **POST** /v1/review-queues/{queueId}/next | The next item to review, claimed for 15 minutes |
| [**nextReviewItemWithHttpInfo**](DefaultApi.md#nextReviewItemWithHttpInfo) | **POST** /v1/review-queues/{queueId}/next | The next item to review, claimed for 15 minutes |
| [**removePromptLabel**](DefaultApi.md#removePromptLabel) | **DELETE** /v1/prompts/{name}/labels/{label} | Remove a label |
| [**removePromptLabelWithHttpInfo**](DefaultApi.md#removePromptLabelWithHttpInfo) | **DELETE** /v1/prompts/{name}/labels/{label} | Remove a label |
| [**reportBuiltinPrice**](DefaultApi.md#reportBuiltinPrice) | **POST** /v1/prices/reports | Tell formyl a built-in price is wrong, or missing |
| [**reportBuiltinPriceWithHttpInfo**](DefaultApi.md#reportBuiltinPriceWithHttpInfo) | **POST** /v1/prices/reports | Tell formyl a built-in price is wrong, or missing |
| [**revokeApiKey**](DefaultApi.md#revokeApiKey) | **DELETE** /v1/api-keys/{keyId} | Revoke a key |
| [**revokeApiKeyWithHttpInfo**](DefaultApi.md#revokeApiKeyWithHttpInfo) | **DELETE** /v1/api-keys/{keyId} | Revoke a key |
| [**searchTraces**](DefaultApi.md#searchTraces) | **GET** /v1/traces | Search the project&#39;s traces, newest first |
| [**searchTracesWithHttpInfo**](DefaultApi.md#searchTracesWithHttpInfo) | **GET** /v1/traces | Search the project&#39;s traces, newest first |
| [**setEmailChoice**](DefaultApi.md#setEmailChoice) | **PUT** /v1/email/choices/{kind} | Turn a kind of email on or off for the caller |
| [**setEmailChoiceWithHttpInfo**](DefaultApi.md#setEmailChoiceWithHttpInfo) | **PUT** /v1/email/choices/{kind} | Turn a kind of email on or off for the caller |
| [**setMetric**](DefaultApi.md#setMetric) | **PUT** /v1/projects/{project}/metrics/{name} | Declare a metric&#39;s direction in a project |
| [**setMetricWithHttpInfo**](DefaultApi.md#setMetricWithHttpInfo) | **PUT** /v1/projects/{project}/metrics/{name} | Declare a metric&#39;s direction in a project |
| [**setPrice**](DefaultApi.md#setPrice) | **PUT** /v1/prices | Set the workspace&#39;s own price for a model, from a date |
| [**setPriceWithHttpInfo**](DefaultApi.md#setPriceWithHttpInfo) | **PUT** /v1/prices | Set the workspace&#39;s own price for a model, from a date |
| [**setPromptLabel**](DefaultApi.md#setPromptLabel) | **PUT** /v1/prompts/{name}/labels/{label} | Point a label at a version |
| [**setPromptLabelWithHttpInfo**](DefaultApi.md#setPromptLabelWithHttpInfo) | **PUT** /v1/prompts/{name}/labels/{label} | Point a label at a version |
| [**skipReviewItem**](DefaultApi.md#skipReviewItem) | **POST** /v1/review-items/{itemId}/skip | Release the item and move it to the back of its queue |
| [**skipReviewItemWithHttpInfo**](DefaultApi.md#skipReviewItemWithHttpInfo) | **POST** /v1/review-items/{itemId}/skip | Release the item and move it to the back of its queue |
| [**submitVerdict**](DefaultApi.md#submitVerdict) | **POST** /v1/review-items/{itemId}/verdict | The item&#39;s verdict, recorded once |
| [**submitVerdictWithHttpInfo**](DefaultApi.md#submitVerdictWithHttpInfo) | **POST** /v1/review-items/{itemId}/verdict | The item&#39;s verdict, recorded once |
| [**unarchiveScorer**](DefaultApi.md#unarchiveScorer) | **POST** /v1/scorers/{scorerId}/unarchive | Unarchive a scorer, so new runs can use it again |
| [**unarchiveScorerWithHttpInfo**](DefaultApi.md#unarchiveScorerWithHttpInfo) | **POST** /v1/scorers/{scorerId}/unarchive | Unarchive a scorer, so new runs can use it again |
| [**updateComputeMachine**](DefaultApi.md#updateComputeMachine) | **PATCH** /v1/compute/machines/{machineId} | Rename a machine, or change the models it serves |
| [**updateComputeMachineWithHttpInfo**](DefaultApi.md#updateComputeMachineWithHttpInfo) | **PATCH** /v1/compute/machines/{machineId} | Rename a machine, or change the models it serves |
| [**updateComputePeriod**](DefaultApi.md#updateComputePeriod) | **PATCH** /v1/compute/machines/{machineId}/periods/{periodId} | Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now |
| [**updateComputePeriodWithHttpInfo**](DefaultApi.md#updateComputePeriodWithHttpInfo) | **PATCH** /v1/compute/machines/{machineId}/periods/{periodId} | Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now |
| [**uploadScores**](DefaultApi.md#uploadScores) | **POST** /v1/runs/{runId}/scores | Upload scores of completed outputs, all or none |
| [**uploadScoresWithHttpInfo**](DefaultApi.md#uploadScoresWithHttpInfo) | **POST** /v1/runs/{runId}/scores | Upload scores of completed outputs, all or none |



## addCases

> AddCases201Response addCases(addCasesRequest)

Add cases to a draft version, all or none

Needs the &#x60;write&#x60; scope. Up to 2,000 cases a request, each at most 256 KiB (the JSON text of its &#x60;input&#x60;, and of its &#x60;expected&#x60; and &#x60;metadata&#x60; when given), and up to 50,000 in a version; the request body is at most 32 MiB. Over any limit the request is refused whole with 413 naming the limit. A key is unique in its version: a key the version holds, or one sent twice, refuses the request with 409 &#x60;duplicate_key&#x60; naming the keys (so a request retried after a lost answer names all of its keys). A frozen version (one a run has used) is 409 &#x60;version_frozen&#x60;: make a new version from it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        AddCasesRequest addCasesRequest = new AddCasesRequest(); // AddCasesRequest | 
        try {
            AddCases201Response result = formyl.addCases(datasetId, version, addCasesRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling addCases");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addCasesRequest | [**APIaddCasesRequest**](DefaultApi.md#APIaddCasesRequest)|-|-|

### Return type

[**AddCases201Response**](AddCases201Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The cases were added. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The version is frozen (&#x60;version_frozen&#x60;), or holds a key sent, or a key was sent twice (&#x60;duplicate_key&#x60;, with the keys). |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;case_too_large&#x60; (bytes a case, with the keys over it), &#x60;too_many_cases_in_request&#x60; (2,000), &#x60;too_many_cases_in_version&#x60; (50,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |

## addCasesWithHttpInfo

> ApiResponse<AddCases201Response> addCasesWithHttpInfo(addCasesRequest)

Add cases to a draft version, all or none

Needs the &#x60;write&#x60; scope. Up to 2,000 cases a request, each at most 256 KiB (the JSON text of its &#x60;input&#x60;, and of its &#x60;expected&#x60; and &#x60;metadata&#x60; when given), and up to 50,000 in a version; the request body is at most 32 MiB. Over any limit the request is refused whole with 413 naming the limit. A key is unique in its version: a key the version holds, or one sent twice, refuses the request with 409 &#x60;duplicate_key&#x60; naming the keys (so a request retried after a lost answer names all of its keys). A frozen version (one a run has used) is 409 &#x60;version_frozen&#x60;: make a new version from it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        AddCasesRequest addCasesRequest = new AddCasesRequest(); // AddCasesRequest | 
        try {
            ApiResponse<AddCases201Response> response = formyl.addCasesWithHttpInfo(datasetId, version, addCasesRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling addCases");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addCasesRequest | [**APIaddCasesRequest**](DefaultApi.md#APIaddCasesRequest)|-|-|

### Return type

ApiResponse<[**AddCases201Response**](AddCases201Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The cases were added. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The version is frozen (&#x60;version_frozen&#x60;), or holds a key sent, or a key was sent twice (&#x60;duplicate_key&#x60;, with the keys). |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;case_too_large&#x60; (bytes a case, with the keys over it), &#x60;too_many_cases_in_request&#x60; (2,000), &#x60;too_many_cases_in_version&#x60; (50,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |


<a id="APIaddCasesRequest"></a>
## APIaddCasesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |
| **version** | **Long** | The version&#39;s number. | |
| **addCasesRequest** | [**AddCasesRequest**](AddCasesRequest.md) |  | |



## addCasesFromTraces

> AddCasesFromTraces201Response addCasesFromTraces(addCasesFromTracesRequest)

Make cases of a draft version from traces

Needs the &#x60;read&#x60; and &#x60;write&#x60; scopes. Each trace of the project named (the dataset&#39;s own when &#x60;project&#x60; is left out) in the caller&#39;s workspace becomes a case: its input is the trace&#39;s root input (what its root span records, as its dialect reads it: GenAI&#39;s &#x60;gen_ai.input.messages&#x60;, the AI SDK&#39;s &#x60;ai.prompt&#x60;, OpenInference&#39;s &#x60;input.value&#x60;, OpenLLMetry&#39;s entity input), &#x60;expected&#x60; null, &#x60;metadata&#x60; empty, &#x60;source&#x60; &#x60;trace&#x60; and &#x60;traceId&#x60; the trace&#39;s. Up to 500 trace IDs a request (413 &#x60;too_many_traces&#x60;); a trace ID sent twice is one. Each case&#39;s key is its trace ID, or with &#x60;keyFrom: \&quot;metadata.&lt;k&gt;\&quot;&#x60; the trace&#39;s metadata value of key &#x60;k&#x60;: the trace&#39;s summary metadata (its root span&#39;s string attributes and any span&#39;s &#x60;formyl.metadata.&lt;k&gt;&#x60; attribute), which keeps only values of at most 256 bytes, so only those can key a case. Traces no case is made of are answered in &#x60;skipped&#x60;, with the reason (below), and the rest are made: never an empty case, a case of part of an input, or one keyed by something else. A trace is one case of a version: a trace that already has one is skipped (&#x60;already_in_version&#x60;), so the same request again adds nothing and refuses nothing. A trace not found in the project (another project&#39;s or workspace&#39;s, deleted, unknown, or not arrived yet) refuses the request whole with 404 &#x60;trace_not_found&#x60; naming the trace IDs. The cases follow &#x60;addCases&#x60;&#39; rules, all or none: a case over 256 KiB is 413 &#x60;case_too_large&#x60; naming its key (a string input near 256 KiB can pass it once JSON-encoded, its quotes and escapes counted), the inputs together over 32 MiB are 413 &#x60;request_too_large&#x60;, a key the version holds (from another case) or that two traces share is 409 &#x60;duplicate_key&#x60; naming the keys and the traces, over 50,000 cases in the version is 413 &#x60;too_many_cases_in_version&#x60;, and a frozen version is 409 &#x60;version_frozen&#x60;. 503 &#x60;unavailable&#x60; with Retry-After when the traces could not be read, including while a deploy still runs a query from before eval-traces 1.1.0 (it can&#39;t say an input was cut, nor read metadata), or when reading the traces takes over 45 seconds altogether; nothing was added, and sending the same request again is safe (the traces made into cases meanwhile, if any, are skipped &#x60;already_in_version&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        AddCasesFromTracesRequest addCasesFromTracesRequest = new AddCasesFromTracesRequest(); // AddCasesFromTracesRequest | 
        try {
            AddCasesFromTraces201Response result = formyl.addCasesFromTraces(datasetId, version, addCasesFromTracesRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling addCasesFromTraces");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addCasesFromTracesRequest | [**APIaddCasesFromTracesRequest**](DefaultApi.md#APIaddCasesFromTracesRequest)|-|-|

### Return type

[**AddCasesFromTraces201Response**](AddCasesFromTraces201Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The cases were added (&#x60;added&#x60; may be 0 when every trace was skipped). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such dataset or version (&#x60;not_found&#x60;), no such project (&#x60;unknown_project&#x60;), or a trace not found in the project (&#x60;trace_not_found&#x60;, with &#x60;traceIds&#x60;, those not found). |  -  |
| **409** | The version is frozen (&#x60;version_frozen&#x60;), or holds a key (another case&#39;s), or two traces share one (&#x60;duplicate_key&#x60;, with the keys and the traces made into them). |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;too_many_traces&#x60; (500), &#x60;case_too_large&#x60; (bytes a case, with the keys over it), &#x60;request_too_large&#x60; (bytes of the inputs together) or &#x60;too_many_cases_in_version&#x60; (50,000). |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## addCasesFromTracesWithHttpInfo

> ApiResponse<AddCasesFromTraces201Response> addCasesFromTracesWithHttpInfo(addCasesFromTracesRequest)

Make cases of a draft version from traces

Needs the &#x60;read&#x60; and &#x60;write&#x60; scopes. Each trace of the project named (the dataset&#39;s own when &#x60;project&#x60; is left out) in the caller&#39;s workspace becomes a case: its input is the trace&#39;s root input (what its root span records, as its dialect reads it: GenAI&#39;s &#x60;gen_ai.input.messages&#x60;, the AI SDK&#39;s &#x60;ai.prompt&#x60;, OpenInference&#39;s &#x60;input.value&#x60;, OpenLLMetry&#39;s entity input), &#x60;expected&#x60; null, &#x60;metadata&#x60; empty, &#x60;source&#x60; &#x60;trace&#x60; and &#x60;traceId&#x60; the trace&#39;s. Up to 500 trace IDs a request (413 &#x60;too_many_traces&#x60;); a trace ID sent twice is one. Each case&#39;s key is its trace ID, or with &#x60;keyFrom: \&quot;metadata.&lt;k&gt;\&quot;&#x60; the trace&#39;s metadata value of key &#x60;k&#x60;: the trace&#39;s summary metadata (its root span&#39;s string attributes and any span&#39;s &#x60;formyl.metadata.&lt;k&gt;&#x60; attribute), which keeps only values of at most 256 bytes, so only those can key a case. Traces no case is made of are answered in &#x60;skipped&#x60;, with the reason (below), and the rest are made: never an empty case, a case of part of an input, or one keyed by something else. A trace is one case of a version: a trace that already has one is skipped (&#x60;already_in_version&#x60;), so the same request again adds nothing and refuses nothing. A trace not found in the project (another project&#39;s or workspace&#39;s, deleted, unknown, or not arrived yet) refuses the request whole with 404 &#x60;trace_not_found&#x60; naming the trace IDs. The cases follow &#x60;addCases&#x60;&#39; rules, all or none: a case over 256 KiB is 413 &#x60;case_too_large&#x60; naming its key (a string input near 256 KiB can pass it once JSON-encoded, its quotes and escapes counted), the inputs together over 32 MiB are 413 &#x60;request_too_large&#x60;, a key the version holds (from another case) or that two traces share is 409 &#x60;duplicate_key&#x60; naming the keys and the traces, over 50,000 cases in the version is 413 &#x60;too_many_cases_in_version&#x60;, and a frozen version is 409 &#x60;version_frozen&#x60;. 503 &#x60;unavailable&#x60; with Retry-After when the traces could not be read, including while a deploy still runs a query from before eval-traces 1.1.0 (it can&#39;t say an input was cut, nor read metadata), or when reading the traces takes over 45 seconds altogether; nothing was added, and sending the same request again is safe (the traces made into cases meanwhile, if any, are skipped &#x60;already_in_version&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        AddCasesFromTracesRequest addCasesFromTracesRequest = new AddCasesFromTracesRequest(); // AddCasesFromTracesRequest | 
        try {
            ApiResponse<AddCasesFromTraces201Response> response = formyl.addCasesFromTracesWithHttpInfo(datasetId, version, addCasesFromTracesRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling addCasesFromTraces");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addCasesFromTracesRequest | [**APIaddCasesFromTracesRequest**](DefaultApi.md#APIaddCasesFromTracesRequest)|-|-|

### Return type

ApiResponse<[**AddCasesFromTraces201Response**](AddCasesFromTraces201Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The cases were added (&#x60;added&#x60; may be 0 when every trace was skipped). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such dataset or version (&#x60;not_found&#x60;), no such project (&#x60;unknown_project&#x60;), or a trace not found in the project (&#x60;trace_not_found&#x60;, with &#x60;traceIds&#x60;, those not found). |  -  |
| **409** | The version is frozen (&#x60;version_frozen&#x60;), or holds a key (another case&#39;s), or two traces share one (&#x60;duplicate_key&#x60;, with the keys and the traces made into them). |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;too_many_traces&#x60; (500), &#x60;case_too_large&#x60; (bytes a case, with the keys over it), &#x60;request_too_large&#x60; (bytes of the inputs together) or &#x60;too_many_cases_in_version&#x60; (50,000). |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIaddCasesFromTracesRequest"></a>
## APIaddCasesFromTracesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |
| **version** | **Long** | The version&#39;s number. | |
| **addCasesFromTracesRequest** | [**AddCasesFromTracesRequest**](AddCasesFromTracesRequest.md) |  | |



## addComputePeriod

> ComputePeriodChange addComputePeriod(addComputePeriodRequest)

Add a time a machine ran, or runs from now, with its hourly rate

Owners only, as createComputeMachine (1.48.0). A machine&#39;s periods never overlap (409 &#x60;period_overlap&#x60;, naming the period it would overlap); a machine has at most 2,000 (422 &#x60;too_many_periods&#x60;). The bounds as createComputeMachine&#39;s period. A new rate is a new period: end the running one (updateComputePeriod&#39;s &#x60;to&#x60;) and add one from then. 201 with the period and the times whose calls are settled again (&#x60;resettles&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        ComputePeriodInput computePeriodInput = new ComputePeriodInput(); // ComputePeriodInput | 
        try {
            ComputePeriodChange result = formyl.addComputePeriod(machineId, computePeriodInput);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling addComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addComputePeriodRequest | [**APIaddComputePeriodRequest**](DefaultApi.md#APIaddComputePeriodRequest)|-|-|

### Return type

[**ComputePeriodChange**](ComputePeriodChange.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The period, as added. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |

## addComputePeriodWithHttpInfo

> ApiResponse<ComputePeriodChange> addComputePeriodWithHttpInfo(addComputePeriodRequest)

Add a time a machine ran, or runs from now, with its hourly rate

Owners only, as createComputeMachine (1.48.0). A machine&#39;s periods never overlap (409 &#x60;period_overlap&#x60;, naming the period it would overlap); a machine has at most 2,000 (422 &#x60;too_many_periods&#x60;). The bounds as createComputeMachine&#39;s period. A new rate is a new period: end the running one (updateComputePeriod&#39;s &#x60;to&#x60;) and add one from then. 201 with the period and the times whose calls are settled again (&#x60;resettles&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        ComputePeriodInput computePeriodInput = new ComputePeriodInput(); // ComputePeriodInput | 
        try {
            ApiResponse<ComputePeriodChange> response = formyl.addComputePeriodWithHttpInfo(machineId, computePeriodInput);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling addComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| addComputePeriodRequest | [**APIaddComputePeriodRequest**](DefaultApi.md#APIaddComputePeriodRequest)|-|-|

### Return type

ApiResponse<[**ComputePeriodChange**](ComputePeriodChange.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The period, as added. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |


<a id="APIaddComputePeriodRequest"></a>
## APIaddComputePeriodRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |
| **computePeriodInput** | [**ComputePeriodInput**](ComputePeriodInput.md) |  | |



## archiveReviewQueue

> ReviewQueue archiveReviewQueue(archiveReviewQueueRequest)

Archive a review queue

Needs the &#x60;write&#x60; scope (1.20.0). An archived queue gives out no item and takes no verdict (409 &#x60;queue_archived&#x60;); its verdicts stay. Another queue of the same scorer and run (or runs) can then be made, its items the outputs (or pairs) with no verdict yet. Archiving an archived queue changes nothing.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ReviewQueue result = formyl.archiveReviewQueue(queueId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling archiveReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| archiveReviewQueueRequest | [**APIarchiveReviewQueueRequest**](DefaultApi.md#APIarchiveReviewQueueRequest)|-|-|

### Return type

[**ReviewQueue**](ReviewQueue.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The queue, archived. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## archiveReviewQueueWithHttpInfo

> ApiResponse<ReviewQueue> archiveReviewQueueWithHttpInfo(archiveReviewQueueRequest)

Archive a review queue

Needs the &#x60;write&#x60; scope (1.20.0). An archived queue gives out no item and takes no verdict (409 &#x60;queue_archived&#x60;); its verdicts stay. Another queue of the same scorer and run (or runs) can then be made, its items the outputs (or pairs) with no verdict yet. Archiving an archived queue changes nothing.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ReviewQueue> response = formyl.archiveReviewQueueWithHttpInfo(queueId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling archiveReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| archiveReviewQueueRequest | [**APIarchiveReviewQueueRequest**](DefaultApi.md#APIarchiveReviewQueueRequest)|-|-|

### Return type

ApiResponse<[**ReviewQueue**](ReviewQueue.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The queue, archived. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIarchiveReviewQueueRequest"></a>
## APIarchiveReviewQueueRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **queueId** | **UUID** |  | |



## archiveScorer

> Scorer archiveScorer(archiveScorerRequest)

Archive a scorer, so new runs can&#39;t use it

Owners only: a signed-in owner, or an &#x60;admin&#x60; key that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to another project 403 &#x60;forbidden_project&#x60;), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). An archived scorer is left out of listScorers unless &#x60;archived&#x3D;true&#x60;, and createRun refuses it (422 &#x60;scorer_archived&#x60;). Scorers are never deleted: the runs made before keep it, with their scores, their check scoring and their comparisons. Idempotent: archiving an archived scorer answers it as it is, &#x60;archivedAt&#x60; the first time (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID scorerId = UUID.randomUUID(); // UUID | 
        try {
            Scorer result = formyl.archiveScorer(scorerId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling archiveScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| archiveScorerRequest | [**APIarchiveScorerRequest**](DefaultApi.md#APIarchiveScorerRequest)|-|-|

### Return type

[**Scorer**](Scorer.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The scorer, archived. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## archiveScorerWithHttpInfo

> ApiResponse<Scorer> archiveScorerWithHttpInfo(archiveScorerRequest)

Archive a scorer, so new runs can&#39;t use it

Owners only: a signed-in owner, or an &#x60;admin&#x60; key that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to another project 403 &#x60;forbidden_project&#x60;), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). An archived scorer is left out of listScorers unless &#x60;archived&#x3D;true&#x60;, and createRun refuses it (422 &#x60;scorer_archived&#x60;). Scorers are never deleted: the runs made before keep it, with their scores, their check scoring and their comparisons. Idempotent: archiving an archived scorer answers it as it is, &#x60;archivedAt&#x60; the first time (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID scorerId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Scorer> response = formyl.archiveScorerWithHttpInfo(scorerId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling archiveScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| archiveScorerRequest | [**APIarchiveScorerRequest**](DefaultApi.md#APIarchiveScorerRequest)|-|-|

### Return type

ApiResponse<[**Scorer**](Scorer.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The scorer, archived. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIarchiveScorerRequest"></a>
## APIarchiveScorerRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **scorerId** | **UUID** |  | |



## checkProviderKey

> ProviderKeyCheck checkProviderKey(checkProviderKeyRequest)

Whether the provider takes the key

Needs the &#x60;read&#x60; scope; any member. formyl lists the provider&#39;s models with the key (Anthropic&#39;s, OpenAI&#39;s or the endpoint&#39;s &#x60;/models&#x60;, Google&#39;s &#x60;v1beta/models&#x60;), from its own servers, within 10 seconds, and answers &#x60;ok&#x60; true when the provider answers 200. Otherwise &#x60;ok&#x60; is false with &#x60;reason&#x60;: &#x60;provider_refused&#x60; (the provider&#39;s 4xx, such as 401 for a wrong or revoked key, with its &#x60;status&#x60;), &#x60;provider_unavailable&#x60; (a 429, a 5xx with its &#x60;status&#x60;, a timeout, no connection, or a lookup that failed for the provider&#39;s own host or failed for now) or &#x60;endpoint_refused&#x60; (an endpoint at an address formyl doesn&#39;t call, a redirect, or an OpenAI-compatible endpoint&#39;s host with no address). The provider&#39;s answer itself is never passed on. 404 for a key the workspace hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID providerKeyId = UUID.randomUUID(); // UUID | 
        try {
            ProviderKeyCheck result = formyl.checkProviderKey(providerKeyId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling checkProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| checkProviderKeyRequest | [**APIcheckProviderKeyRequest**](DefaultApi.md#APIcheckProviderKeyRequest)|-|-|

### Return type

[**ProviderKeyCheck**](ProviderKeyCheck.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Whether the provider took the key. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## checkProviderKeyWithHttpInfo

> ApiResponse<ProviderKeyCheck> checkProviderKeyWithHttpInfo(checkProviderKeyRequest)

Whether the provider takes the key

Needs the &#x60;read&#x60; scope; any member. formyl lists the provider&#39;s models with the key (Anthropic&#39;s, OpenAI&#39;s or the endpoint&#39;s &#x60;/models&#x60;, Google&#39;s &#x60;v1beta/models&#x60;), from its own servers, within 10 seconds, and answers &#x60;ok&#x60; true when the provider answers 200. Otherwise &#x60;ok&#x60; is false with &#x60;reason&#x60;: &#x60;provider_refused&#x60; (the provider&#39;s 4xx, such as 401 for a wrong or revoked key, with its &#x60;status&#x60;), &#x60;provider_unavailable&#x60; (a 429, a 5xx with its &#x60;status&#x60;, a timeout, no connection, or a lookup that failed for the provider&#39;s own host or failed for now) or &#x60;endpoint_refused&#x60; (an endpoint at an address formyl doesn&#39;t call, a redirect, or an OpenAI-compatible endpoint&#39;s host with no address). The provider&#39;s answer itself is never passed on. 404 for a key the workspace hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID providerKeyId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ProviderKeyCheck> response = formyl.checkProviderKeyWithHttpInfo(providerKeyId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling checkProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| checkProviderKeyRequest | [**APIcheckProviderKeyRequest**](DefaultApi.md#APIcheckProviderKeyRequest)|-|-|

### Return type

ApiResponse<[**ProviderKeyCheck**](ProviderKeyCheck.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Whether the provider took the key. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIcheckProviderKeyRequest"></a>
## APIcheckProviderKeyRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **providerKeyId** | **UUID** |  | |



## completeOutputs

> CompleteOutputs200Response completeOutputs(completeOutputsRequest)

Complete outputs, reserved or not, all or none

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;, which is kept, for its run, on each output it completes. An output is completed once. A request naming an output already completed with the same values answers as if it had completed it, and changes nothing: so a request sent again after a lost answer (under the same key or a new one) answers the same. With other values it is 409: &#x60;idempotency_key_reused&#x60; when this key completed it (the key was sent with another body), &#x60;output_complete&#x60; otherwise. Up to 2,000 outputs a request, each at most 256 KiB (the JSON text of its outcome, error and metrics), the body at most 32 MiB: over a limit, 413 naming it. Metrics are finite numbers: NaN and infinity (as Python&#39;s json writes them, bare, or a number too big) are 422 &#x60;metric_not_finite&#x60;, and in an outcome 422 &#x60;outcome_not_finite&#x60;. Outputs can be completed after the run is finished. Answers each output&#39;s ID, in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        CompleteOutputsRequest completeOutputsRequest = new CompleteOutputsRequest(); // CompleteOutputsRequest | 
        try {
            CompleteOutputs200Response result = formyl.completeOutputs(runId, idempotencyKey, completeOutputsRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling completeOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| completeOutputsRequest | [**APIcompleteOutputsRequest**](DefaultApi.md#APIcompleteOutputsRequest)|-|-|

### Return type

[**CompleteOutputs200Response**](CompleteOutputs200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each output&#39;s ID. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a finish before its start, or an &#x60;error&#x60; with status &#x60;ok&#x60;), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | An output sent is completed already with other values: under this key (&#x60;idempotency_key_reused&#x60;) or another (&#x60;output_complete&#x60;). Nothing was completed. |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;output_too_large&#x60; (bytes an output, with the outputs over it), &#x60;too_many_outputs_in_request&#x60; (2,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |
| **422** | A metric that is not a finite number (&#x60;metric_not_finite&#x60;, naming the outputs and metrics), a number in an outcome that is not (&#x60;outcome_not_finite&#x60;), a case key the run&#39;s version doesn&#39;t hold (&#x60;unknown_case&#x60;), a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;), or an output sent twice (&#x60;duplicate_output&#x60;). |  -  |

## completeOutputsWithHttpInfo

> ApiResponse<CompleteOutputs200Response> completeOutputsWithHttpInfo(completeOutputsRequest)

Complete outputs, reserved or not, all or none

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;, which is kept, for its run, on each output it completes. An output is completed once. A request naming an output already completed with the same values answers as if it had completed it, and changes nothing: so a request sent again after a lost answer (under the same key or a new one) answers the same. With other values it is 409: &#x60;idempotency_key_reused&#x60; when this key completed it (the key was sent with another body), &#x60;output_complete&#x60; otherwise. Up to 2,000 outputs a request, each at most 256 KiB (the JSON text of its outcome, error and metrics), the body at most 32 MiB: over a limit, 413 naming it. Metrics are finite numbers: NaN and infinity (as Python&#39;s json writes them, bare, or a number too big) are 422 &#x60;metric_not_finite&#x60;, and in an outcome 422 &#x60;outcome_not_finite&#x60;. Outputs can be completed after the run is finished. Answers each output&#39;s ID, in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        CompleteOutputsRequest completeOutputsRequest = new CompleteOutputsRequest(); // CompleteOutputsRequest | 
        try {
            ApiResponse<CompleteOutputs200Response> response = formyl.completeOutputsWithHttpInfo(runId, idempotencyKey, completeOutputsRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling completeOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| completeOutputsRequest | [**APIcompleteOutputsRequest**](DefaultApi.md#APIcompleteOutputsRequest)|-|-|

### Return type

ApiResponse<[**CompleteOutputs200Response**](CompleteOutputs200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each output&#39;s ID. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a finish before its start, or an &#x60;error&#x60; with status &#x60;ok&#x60;), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | An output sent is completed already with other values: under this key (&#x60;idempotency_key_reused&#x60;) or another (&#x60;output_complete&#x60;). Nothing was completed. |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;output_too_large&#x60; (bytes an output, with the outputs over it), &#x60;too_many_outputs_in_request&#x60; (2,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |
| **422** | A metric that is not a finite number (&#x60;metric_not_finite&#x60;, naming the outputs and metrics), a number in an outcome that is not (&#x60;outcome_not_finite&#x60;), a case key the run&#39;s version doesn&#39;t hold (&#x60;unknown_case&#x60;), a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;), or an output sent twice (&#x60;duplicate_output&#x60;). |  -  |


<a id="APIcompleteOutputsRequest"></a>
## APIcompleteOutputsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **idempotencyKey** | **String** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **completeOutputsRequest** | [**CompleteOutputsRequest**](CompleteOutputsRequest.md) |  | |



## createAcceptance

> Acceptance createAcceptance(createAcceptanceRequest)

Record that a result of the run passed without being proven, and why

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;. 1.38.0. &#x60;why&#x60; says how it passed: &#x60;accepted&#x60; (a person accepted it with the &#x60;formyl: accept&#x60; label; &#x60;by&#x60; is &#x60;label&#x60; with their login), &#x60;exception&#x60; (an exception in the policy file let it pass; &#x60;by&#x60; is &#x60;exception&#x60; with the file&#39;s path and the exception&#39;s line), &#x60;no_baseline&#x60; (there was no baseline to compare against) or &#x60;warn_mode&#x60; (the policy file&#39;s mode is &#x60;warn&#x60;); &#x60;by&#x60; is null for the last two, and any other &#x60;by&#x60; is 400 &#x60;bad_request&#x60;. &#x60;failures&#x60; says what failed and was let pass: at most 200, each &#x60;text&#x60; at most 1,000 characters (UTF-16 code units). A key&#39;s record names the key (&#x60;keyId&#x60;). The first request with an &#x60;Idempotency-Key&#x60; records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 acceptances: past that, a new one is 409 &#x60;too_many_acceptances&#x60;, while a repeat of a key already recorded still answers its record.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        AcceptanceInput acceptanceInput = new AcceptanceInput(); // AcceptanceInput | 
        try {
            Acceptance result = formyl.createAcceptance(runId, idempotencyKey, acceptanceInput);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createAcceptance");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createAcceptanceRequest | [**APIcreateAcceptanceRequest**](DefaultApi.md#APIcreateAcceptanceRequest)|-|-|

### Return type

[**Acceptance**](Acceptance.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Recorded already under this key; the record. |  -  |
| **201** | Recorded. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a &#x60;by&#x60; that doesn&#39;t go with &#x60;why&#x60;, over 200 failures, or a &#x60;text&#x60; over 1,000 characters), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The run holds 100 acceptances already (&#x60;too_many_acceptances&#x60;, with &#x60;limit&#x60;). Nothing was recorded. |  -  |
| **413** | A body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |

## createAcceptanceWithHttpInfo

> ApiResponse<Acceptance> createAcceptanceWithHttpInfo(createAcceptanceRequest)

Record that a result of the run passed without being proven, and why

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;. 1.38.0. &#x60;why&#x60; says how it passed: &#x60;accepted&#x60; (a person accepted it with the &#x60;formyl: accept&#x60; label; &#x60;by&#x60; is &#x60;label&#x60; with their login), &#x60;exception&#x60; (an exception in the policy file let it pass; &#x60;by&#x60; is &#x60;exception&#x60; with the file&#39;s path and the exception&#39;s line), &#x60;no_baseline&#x60; (there was no baseline to compare against) or &#x60;warn_mode&#x60; (the policy file&#39;s mode is &#x60;warn&#x60;); &#x60;by&#x60; is null for the last two, and any other &#x60;by&#x60; is 400 &#x60;bad_request&#x60;. &#x60;failures&#x60; says what failed and was let pass: at most 200, each &#x60;text&#x60; at most 1,000 characters (UTF-16 code units). A key&#39;s record names the key (&#x60;keyId&#x60;). The first request with an &#x60;Idempotency-Key&#x60; records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 acceptances: past that, a new one is 409 &#x60;too_many_acceptances&#x60;, while a repeat of a key already recorded still answers its record.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        AcceptanceInput acceptanceInput = new AcceptanceInput(); // AcceptanceInput | 
        try {
            ApiResponse<Acceptance> response = formyl.createAcceptanceWithHttpInfo(runId, idempotencyKey, acceptanceInput);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createAcceptance");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createAcceptanceRequest | [**APIcreateAcceptanceRequest**](DefaultApi.md#APIcreateAcceptanceRequest)|-|-|

### Return type

ApiResponse<[**Acceptance**](Acceptance.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Recorded already under this key; the record. |  -  |
| **201** | Recorded. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a &#x60;by&#x60; that doesn&#39;t go with &#x60;why&#x60;, over 200 failures, or a &#x60;text&#x60; over 1,000 characters), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The run holds 100 acceptances already (&#x60;too_many_acceptances&#x60;, with &#x60;limit&#x60;). Nothing was recorded. |  -  |
| **413** | A body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |


<a id="APIcreateAcceptanceRequest"></a>
## APIcreateAcceptanceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **idempotencyKey** | **String** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **acceptanceInput** | [**AcceptanceInput**](AcceptanceInput.md) |  | |



## createApiKey

> CreateApiKey201Response createApiKey(createApiKeyRequest)

Make an API key; the secret is shown once

Needs the &#x60;admin&#x60; scope (a session has it). 1.34.0: a CLI sign-in makes keys of one project only (400 &#x60;project_required&#x60; without &#x60;projectId&#x60;) and never an &#x60;admin&#x60; one (403 &#x60;session_required&#x60;); the key records the sign-in (&#x60;createdBySignIn&#x60;) and is revoked with it unless the person keeps it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateApiKeyRequest createApiKeyRequest = new CreateApiKeyRequest(); // CreateApiKeyRequest | 
        try {
            CreateApiKey201Response result = formyl.createApiKey(createApiKeyRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createApiKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createApiKeyRequest | [**APIcreateApiKeyRequest**](DefaultApi.md#APIcreateApiKeyRequest)|-|-|

### Return type

[**CreateApiKey201Response**](CreateApiKey201Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The key and its secret, with &#x60;Cache-Control: no-store&#x60; (1.33.0). |  * Cache-Control -  <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## createApiKeyWithHttpInfo

> ApiResponse<CreateApiKey201Response> createApiKeyWithHttpInfo(createApiKeyRequest)

Make an API key; the secret is shown once

Needs the &#x60;admin&#x60; scope (a session has it). 1.34.0: a CLI sign-in makes keys of one project only (400 &#x60;project_required&#x60; without &#x60;projectId&#x60;) and never an &#x60;admin&#x60; one (403 &#x60;session_required&#x60;); the key records the sign-in (&#x60;createdBySignIn&#x60;) and is revoked with it unless the person keeps it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateApiKeyRequest createApiKeyRequest = new CreateApiKeyRequest(); // CreateApiKeyRequest | 
        try {
            ApiResponse<CreateApiKey201Response> response = formyl.createApiKeyWithHttpInfo(createApiKeyRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createApiKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createApiKeyRequest | [**APIcreateApiKeyRequest**](DefaultApi.md#APIcreateApiKeyRequest)|-|-|

### Return type

ApiResponse<[**CreateApiKey201Response**](CreateApiKey201Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The key and its secret, with &#x60;Cache-Control: no-store&#x60; (1.33.0). |  * Cache-Control -  <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


<a id="APIcreateApiKeyRequest"></a>
## APIcreateApiKeyRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createApiKeyRequest** | [**CreateApiKeyRequest**](CreateApiKeyRequest.md) |  | |



## createComputeMachine

> ComputeMachineChange createComputeMachine(createComputeMachineRequest)

Add a machine the workspace rents by the hour, with its first running period

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made, while its maker is still an owner, as setPrice (403 &#x60;owner_required&#x60;, &#x60;key_creator_not_owner&#x60;, &#x60;forbidden_scope&#x60;, or &#x60;forbidden_project&#x60; for a key limited to a project) (1.48.0). A name is unique among the workspace&#39;s machines (409 &#x60;name_taken&#x60;). A workspace has at most 50 machines (422 &#x60;too_many_machines&#x60;), a machine serves 1 to 20 models, and a model is served by at most 10 machines, counting each whose models claim its calls by the prices rule (422 &#x60;too_many_machines_for_model&#x60;, naming it). A period starts no earlier than the workspace&#39;s retained data and no later than a day from now (422 &#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), and ends after it starts (422 &#x60;invalid_period&#x60;); without &#x60;to&#x60; it is running now. 201 with the machine and the times whose calls are settled again (&#x60;resettles&#x60;): its period&#39;s, and when it joins a pool (machines whose models claim one call share their cost), every period of the pool&#39;s machines; null when neither.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        ComputeMachineInput computeMachineInput = new ComputeMachineInput(); // ComputeMachineInput | 
        try {
            ComputeMachineChange result = formyl.createComputeMachine(computeMachineInput);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createComputeMachineRequest | [**APIcreateComputeMachineRequest**](DefaultApi.md#APIcreateComputeMachineRequest)|-|-|

### Return type

[**ComputeMachineChange**](ComputeMachineChange.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The machine, as made. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |

## createComputeMachineWithHttpInfo

> ApiResponse<ComputeMachineChange> createComputeMachineWithHttpInfo(createComputeMachineRequest)

Add a machine the workspace rents by the hour, with its first running period

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made, while its maker is still an owner, as setPrice (403 &#x60;owner_required&#x60;, &#x60;key_creator_not_owner&#x60;, &#x60;forbidden_scope&#x60;, or &#x60;forbidden_project&#x60; for a key limited to a project) (1.48.0). A name is unique among the workspace&#39;s machines (409 &#x60;name_taken&#x60;). A workspace has at most 50 machines (422 &#x60;too_many_machines&#x60;), a machine serves 1 to 20 models, and a model is served by at most 10 machines, counting each whose models claim its calls by the prices rule (422 &#x60;too_many_machines_for_model&#x60;, naming it). A period starts no earlier than the workspace&#39;s retained data and no later than a day from now (422 &#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), and ends after it starts (422 &#x60;invalid_period&#x60;); without &#x60;to&#x60; it is running now. 201 with the machine and the times whose calls are settled again (&#x60;resettles&#x60;): its period&#39;s, and when it joins a pool (machines whose models claim one call share their cost), every period of the pool&#39;s machines; null when neither.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        ComputeMachineInput computeMachineInput = new ComputeMachineInput(); // ComputeMachineInput | 
        try {
            ApiResponse<ComputeMachineChange> response = formyl.createComputeMachineWithHttpInfo(computeMachineInput);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createComputeMachineRequest | [**APIcreateComputeMachineRequest**](DefaultApi.md#APIcreateComputeMachineRequest)|-|-|

### Return type

ApiResponse<[**ComputeMachineChange**](ComputeMachineChange.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The machine, as made. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |


<a id="APIcreateComputeMachineRequest"></a>
## APIcreateComputeMachineRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **computeMachineInput** | [**ComputeMachineInput**](ComputeMachineInput.md) |  | |



## createDataset

> Dataset createDataset(createDatasetRequest)

Make a dataset, with version 1, an empty draft

Needs the &#x60;write&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateDatasetRequest createDatasetRequest = new CreateDatasetRequest(); // CreateDatasetRequest | 
        try {
            Dataset result = formyl.createDataset(createDatasetRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDatasetRequest | [**APIcreateDatasetRequest**](DefaultApi.md#APIcreateDatasetRequest)|-|-|

### Return type

[**Dataset**](Dataset.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The dataset. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **409** | The project has a dataset of that name. |  -  |

## createDatasetWithHttpInfo

> ApiResponse<Dataset> createDatasetWithHttpInfo(createDatasetRequest)

Make a dataset, with version 1, an empty draft

Needs the &#x60;write&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateDatasetRequest createDatasetRequest = new CreateDatasetRequest(); // CreateDatasetRequest | 
        try {
            ApiResponse<Dataset> response = formyl.createDatasetWithHttpInfo(createDatasetRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDatasetRequest | [**APIcreateDatasetRequest**](DefaultApi.md#APIcreateDatasetRequest)|-|-|

### Return type

ApiResponse<[**Dataset**](Dataset.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The dataset. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **409** | The project has a dataset of that name. |  -  |


<a id="APIcreateDatasetRequest"></a>
## APIcreateDatasetRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createDatasetRequest** | [**CreateDatasetRequest**](CreateDatasetRequest.md) |  | |



## createDatasetVersion

> DatasetVersion createDatasetVersion(createDatasetVersionRequest)

Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases

Needs the &#x60;write&#x60; scope. Versions are numbered 1, 2, … in the order they are made.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        CreateDatasetVersionRequest createDatasetVersionRequest = new CreateDatasetVersionRequest(); // CreateDatasetVersionRequest | 
        try {
            DatasetVersion result = formyl.createDatasetVersion(datasetId, createDatasetVersionRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createDatasetVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDatasetVersionRequest | [**APIcreateDatasetVersionRequest**](DefaultApi.md#APIcreateDatasetVersionRequest)|-|-|

### Return type

[**DatasetVersion**](DatasetVersion.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The new version. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such dataset in this workspace, or no version &#x60;from&#x60;. |  -  |

## createDatasetVersionWithHttpInfo

> ApiResponse<DatasetVersion> createDatasetVersionWithHttpInfo(createDatasetVersionRequest)

Make the dataset&#39;s next version, a draft, empty or a copy of another version&#39;s cases

Needs the &#x60;write&#x60; scope. Versions are numbered 1, 2, … in the order they are made.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        CreateDatasetVersionRequest createDatasetVersionRequest = new CreateDatasetVersionRequest(); // CreateDatasetVersionRequest | 
        try {
            ApiResponse<DatasetVersion> response = formyl.createDatasetVersionWithHttpInfo(datasetId, createDatasetVersionRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createDatasetVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDatasetVersionRequest | [**APIcreateDatasetVersionRequest**](DefaultApi.md#APIcreateDatasetVersionRequest)|-|-|

### Return type

ApiResponse<[**DatasetVersion**](DatasetVersion.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The new version. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such dataset in this workspace, or no version &#x60;from&#x60;. |  -  |


<a id="APIcreateDatasetVersionRequest"></a>
## APIcreateDatasetVersionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |
| **createDatasetVersionRequest** | [**CreateDatasetVersionRequest**](CreateDatasetVersionRequest.md) |  | [optional] |



## createDecision

> DecisionRecordSummary createDecision(createDecisionRequest)

Record a check&#39;s decision on the run, with what it was decided on

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;. 1.64.0. Records a decision a check made on the run, its candidate, with what it was decided on, so it can be read back and decided again: the colour and &#x60;why&#x60;, the decision itself (&#x60;result&#x60;), the comparison read (its body&#39;s text exactly as getComparison answered it, that text&#39;s SHA-256, the request and its &#x60;Formyl-Signature&#x60; header), the policy files, the other inputs, the pull request and the client. The record&#39;s format is &#x60;v&#x60; 1. While recording is off, the answer is 404 &#x60;decisions_off&#x60; and nothing is stored, so a client records an acceptance instead, as with an api that has no decision records. The first request with an &#x60;Idempotency-Key&#x60; records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 records: past that, a new one is 409 &#x60;too_many_decisions&#x60;, while a repeat of a key already recorded still answers its record. A body is at most 4 MiB: a client whose comparison would pass that sends its SHA-256 without its text (&#x60;leftOut&#x60; &#x60;too_large&#x60;). A comparison recorded on the run already can be sent again by its SHA-256 alone (&#x60;leftOut&#x60; &#x60;from_record&#x60;): the newest such record of the run against the same baseline lends its comparison and its signature&#39;s state; with none, the SHA-256 and the request as sent are kept, without the comparison&#39;s body or signature. A record is deleted with its run; when its baseline run is deleted, the record keeps what was decided and loses its comparison (&#x60;stripped&#x60;). It answers the record&#39;s summary, as listDecisions lists it. For a key limited to a project, a baseline run in another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        DecisionRecordInput decisionRecordInput = new DecisionRecordInput(); // DecisionRecordInput | 
        try {
            DecisionRecordSummary result = formyl.createDecision(runId, idempotencyKey, decisionRecordInput);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createDecision");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDecisionRequest | [**APIcreateDecisionRequest**](DefaultApi.md#APIcreateDecisionRequest)|-|-|

### Return type

[**DecisionRecordSummary**](DecisionRecordSummary.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Recorded already under this key; the record&#39;s summary. |  -  |
| **201** | Recorded; the record&#39;s summary. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a &#x60;v&#x60; other than 1, a client other than the four, a policy file&#39;s text over 65,536 bytes of UTF-8, a comparison whose &#x60;sha256&#x60; isn&#39;t its text&#39;s, or a comparison whose body or request names other runs than the record does), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The run, or the baseline run the record names, is none of the workspace&#39;s (&#x60;not_found&#x60;; a baseline deleted since is recorded, stripped); or recording is off (&#x60;decisions_off&#x60;), checked after the run: nothing was stored. |  -  |
| **409** | The run holds 100 decision records already (&#x60;too_many_decisions&#x60;, with &#x60;limit&#x60;). Nothing was recorded. |  -  |
| **413** | A body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |

## createDecisionWithHttpInfo

> ApiResponse<DecisionRecordSummary> createDecisionWithHttpInfo(createDecisionRequest)

Record a check&#39;s decision on the run, with what it was decided on

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;. 1.64.0. Records a decision a check made on the run, its candidate, with what it was decided on, so it can be read back and decided again: the colour and &#x60;why&#x60;, the decision itself (&#x60;result&#x60;), the comparison read (its body&#39;s text exactly as getComparison answered it, that text&#39;s SHA-256, the request and its &#x60;Formyl-Signature&#x60; header), the policy files, the other inputs, the pull request and the client. The record&#39;s format is &#x60;v&#x60; 1. While recording is off, the answer is 404 &#x60;decisions_off&#x60; and nothing is stored, so a client records an acceptance instead, as with an api that has no decision records. The first request with an &#x60;Idempotency-Key&#x60; records it, 201; one sent again with the same key on the same run answers that record, 200, and records nothing, whatever its body. A run holds at most 100 records: past that, a new one is 409 &#x60;too_many_decisions&#x60;, while a repeat of a key already recorded still answers its record. A body is at most 4 MiB: a client whose comparison would pass that sends its SHA-256 without its text (&#x60;leftOut&#x60; &#x60;too_large&#x60;). A comparison recorded on the run already can be sent again by its SHA-256 alone (&#x60;leftOut&#x60; &#x60;from_record&#x60;): the newest such record of the run against the same baseline lends its comparison and its signature&#39;s state; with none, the SHA-256 and the request as sent are kept, without the comparison&#39;s body or signature. A record is deleted with its run; when its baseline run is deleted, the record keeps what was decided and loses its comparison (&#x60;stripped&#x60;). It answers the record&#39;s summary, as listDecisions lists it. For a key limited to a project, a baseline run in another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        DecisionRecordInput decisionRecordInput = new DecisionRecordInput(); // DecisionRecordInput | 
        try {
            ApiResponse<DecisionRecordSummary> response = formyl.createDecisionWithHttpInfo(runId, idempotencyKey, decisionRecordInput);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createDecision");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createDecisionRequest | [**APIcreateDecisionRequest**](DefaultApi.md#APIcreateDecisionRequest)|-|-|

### Return type

ApiResponse<[**DecisionRecordSummary**](DecisionRecordSummary.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Recorded already under this key; the record&#39;s summary. |  -  |
| **201** | Recorded; the record&#39;s summary. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: also a &#x60;v&#x60; other than 1, a client other than the four, a policy file&#39;s text over 65,536 bytes of UTF-8, a comparison whose &#x60;sha256&#x60; isn&#39;t its text&#39;s, or a comparison whose body or request names other runs than the record does), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The run, or the baseline run the record names, is none of the workspace&#39;s (&#x60;not_found&#x60;; a baseline deleted since is recorded, stripped); or recording is off (&#x60;decisions_off&#x60;), checked after the run: nothing was stored. |  -  |
| **409** | The run holds 100 decision records already (&#x60;too_many_decisions&#x60;, with &#x60;limit&#x60;). Nothing was recorded. |  -  |
| **413** | A body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |


<a id="APIcreateDecisionRequest"></a>
## APIcreateDecisionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **idempotencyKey** | **String** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **decisionRecordInput** | [**DecisionRecordInput**](DecisionRecordInput.md) |  | |



## createOutputs

> CompleteOutputs200Response createOutputs(createOutputsRequest)

Reserve outputs before running them, so each has an ID

Needs the &#x60;write&#x60; scope. Up to 2,000 (case key, trial) pairs a request (413 &#x60;too_many_outputs_in_request&#x60;). A pair reserved (or completed) already answers its ID, so reserving again is safe; a pair sent twice is answered once. Trials are numbered from 1 to the run&#39;s &#x60;trials&#x60;. Answers in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        CreateOutputsRequest createOutputsRequest = new CreateOutputsRequest(); // CreateOutputsRequest | 
        try {
            CompleteOutputs200Response result = formyl.createOutputs(runId, createOutputsRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createOutputsRequest | [**APIcreateOutputsRequest**](DefaultApi.md#APIcreateOutputsRequest)|-|-|

### Return type

[**CompleteOutputs200Response**](CompleteOutputs200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each output&#39;s ID. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **413** | Over 2,000 outputs (&#x60;too_many_outputs_in_request&#x60;), or a body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |
| **422** | A case key the run&#39;s dataset version doesn&#39;t hold (&#x60;unknown_case&#x60;, with &#x60;keys&#x60;), or a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;, with &#x60;trials&#x60;). |  -  |

## createOutputsWithHttpInfo

> ApiResponse<CompleteOutputs200Response> createOutputsWithHttpInfo(createOutputsRequest)

Reserve outputs before running them, so each has an ID

Needs the &#x60;write&#x60; scope. Up to 2,000 (case key, trial) pairs a request (413 &#x60;too_many_outputs_in_request&#x60;). A pair reserved (or completed) already answers its ID, so reserving again is safe; a pair sent twice is answered once. Trials are numbered from 1 to the run&#39;s &#x60;trials&#x60;. Answers in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        CreateOutputsRequest createOutputsRequest = new CreateOutputsRequest(); // CreateOutputsRequest | 
        try {
            ApiResponse<CompleteOutputs200Response> response = formyl.createOutputsWithHttpInfo(runId, createOutputsRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createOutputsRequest | [**APIcreateOutputsRequest**](DefaultApi.md#APIcreateOutputsRequest)|-|-|

### Return type

ApiResponse<[**CompleteOutputs200Response**](CompleteOutputs200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each output&#39;s ID. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **413** | Over 2,000 outputs (&#x60;too_many_outputs_in_request&#x60;), or a body over 4 MiB (&#x60;request_too_large&#x60;). |  -  |
| **422** | A case key the run&#39;s dataset version doesn&#39;t hold (&#x60;unknown_case&#x60;, with &#x60;keys&#x60;), or a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;, with &#x60;trials&#x60;). |  -  |


<a id="APIcreateOutputsRequest"></a>
## APIcreateOutputsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **createOutputsRequest** | [**CreateOutputsRequest**](CreateOutputsRequest.md) |  | |



## createPairing

> PairingMade createPairing(createPairingRequest)

The pairing of two runs by a pairwise judge, made if there is none, and judged

Needs the &#x60;write&#x60; scope (1.19.0). &#x60;baseline&#x60; and &#x60;candidate&#x60; are two runs of one dataset version (so of one project) and &#x60;scorer&#x60; a pairwise judge of that project (a &#x60;judge&#x60; of value type &#x60;preference&#x60;). formyl judges the pairing on the team&#39;s own provider key: each pair (trial t of a case in both runs, both outputs &#x60;ok&#x60;; trial t from 1 to the smaller run&#39;s trials) in both orders, the baseline&#39;s output in A and then the candidate&#39;s, once per judge trial. A case in one run only, or with no trial &#x60;ok&#x60; in both, is counted (&#x60;notJudged&#x60;) and not judged. A run still running is judged for the outputs it has now, and the rest when it is finished (&#x60;finishRun&#x60;); outputs completed on a finished run are judged as they are completed. The same &#x60;scorer&#x60;, &#x60;baseline&#x60; and &#x60;candidate&#x60; again answer the pairing made, 200 with &#x60;made: false&#x60;, whatever has changed since. At most 10 pairings in a workspace are &#x60;judging&#x60; at once (422 &#x60;limit_pairings&#x60;, with &#x60;limit&#x60;). Each judgement&#39;s tokens and cost are stored with it and summed in the pairing&#39;s &#x60;judgeCost&#x60;. Its verdict and win rate are in each comparison of the two runs (&#x60;getComparison&#x60;&#39;s &#x60;pairwise&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreatePairingRequest createPairingRequest = new CreatePairingRequest(); // CreatePairingRequest | 
        try {
            PairingMade result = formyl.createPairing(createPairingRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createPairing");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPairingRequest | [**APIcreatePairingRequest**](DefaultApi.md#APIcreatePairingRequest)|-|-|

### Return type

[**PairingMade**](PairingMade.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The pairing made before (&#x60;made&#x60; false). |  -  |
| **201** | The pairing, made now; its pairs are being judged. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs are one (&#x60;same_run&#x60;) or of different dataset versions (&#x60;dataset_versions_differ&#x60;); the scorer is not one of the runs&#39; project&#39;s (&#x60;unknown_scorer&#x60;), not a pairwise judge (&#x60;not_pairwise_scorer&#x60;; a person&#39;s pairing is made by its review queue), or archived (&#x60;scorer_archived&#x60;); or 10 pairings of the workspace are judging already (&#x60;limit_pairings&#x60;, with &#x60;limit&#x60;). |  -  |

## createPairingWithHttpInfo

> ApiResponse<PairingMade> createPairingWithHttpInfo(createPairingRequest)

The pairing of two runs by a pairwise judge, made if there is none, and judged

Needs the &#x60;write&#x60; scope (1.19.0). &#x60;baseline&#x60; and &#x60;candidate&#x60; are two runs of one dataset version (so of one project) and &#x60;scorer&#x60; a pairwise judge of that project (a &#x60;judge&#x60; of value type &#x60;preference&#x60;). formyl judges the pairing on the team&#39;s own provider key: each pair (trial t of a case in both runs, both outputs &#x60;ok&#x60;; trial t from 1 to the smaller run&#39;s trials) in both orders, the baseline&#39;s output in A and then the candidate&#39;s, once per judge trial. A case in one run only, or with no trial &#x60;ok&#x60; in both, is counted (&#x60;notJudged&#x60;) and not judged. A run still running is judged for the outputs it has now, and the rest when it is finished (&#x60;finishRun&#x60;); outputs completed on a finished run are judged as they are completed. The same &#x60;scorer&#x60;, &#x60;baseline&#x60; and &#x60;candidate&#x60; again answer the pairing made, 200 with &#x60;made: false&#x60;, whatever has changed since. At most 10 pairings in a workspace are &#x60;judging&#x60; at once (422 &#x60;limit_pairings&#x60;, with &#x60;limit&#x60;). Each judgement&#39;s tokens and cost are stored with it and summed in the pairing&#39;s &#x60;judgeCost&#x60;. Its verdict and win rate are in each comparison of the two runs (&#x60;getComparison&#x60;&#39;s &#x60;pairwise&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreatePairingRequest createPairingRequest = new CreatePairingRequest(); // CreatePairingRequest | 
        try {
            ApiResponse<PairingMade> response = formyl.createPairingWithHttpInfo(createPairingRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createPairing");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPairingRequest | [**APIcreatePairingRequest**](DefaultApi.md#APIcreatePairingRequest)|-|-|

### Return type

ApiResponse<[**PairingMade**](PairingMade.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The pairing made before (&#x60;made&#x60; false). |  -  |
| **201** | The pairing, made now; its pairs are being judged. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs are one (&#x60;same_run&#x60;) or of different dataset versions (&#x60;dataset_versions_differ&#x60;); the scorer is not one of the runs&#39; project&#39;s (&#x60;unknown_scorer&#x60;), not a pairwise judge (&#x60;not_pairwise_scorer&#x60;; a person&#39;s pairing is made by its review queue), or archived (&#x60;scorer_archived&#x60;); or 10 pairings of the workspace are judging already (&#x60;limit_pairings&#x60;, with &#x60;limit&#x60;). |  -  |


<a id="APIcreatePairingRequest"></a>
## APIcreatePairingRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createPairingRequest** | [**CreatePairingRequest**](CreatePairingRequest.md) |  | |



## createPlaygroundEvaluation

> Run createPlaygroundEvaluation(createPlaygroundEvaluationRequest)

Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key

1.27.0. Needs the &#x60;write&#x60; scope; any member or key. Makes a run (&#x60;source&#x60; &#x60;playground&#x60;) of the dataset&#39;s version, &#x60;trials&#x60; times a case, scored by &#x60;scorers&#x60;, and one output per case and trial, which formyl generates: the prompt version &#x60;promptVersion&#x60; rendered with the case&#39;s input (each &#x60;{{name}}&#x60; replaced once by the input&#39;s field of that name; an input that is not an object gives no fields), sent to the version&#39;s model with its settings (&#x60;maxTokens&#x60; 1,024 when it gives none) on the workspace&#39;s provider key &#x60;providerKeyId&#x60;, from formyl&#39;s servers. The run answers &#x60;promptVersionId&#x60;, and &#x60;metadata&#x60; &#x60;{ provider, model, settings, prompt }&#x60; (&#x60;prompt&#x60; &#x60;{ name, version }&#x60;, the version&#39;s prompt and number, 1.28.0). An output is completed &#x60;ok&#x60; with the answer&#39;s text as its &#x60;outcome&#x60; and its tokens, time and cost in &#x60;metrics&#x60; (&#x60;input_tokens&#x60;, &#x60;cached_input_tokens&#x60;, &#x60;output_tokens&#x60;, &#x60;latency_ms&#x60;, and &#x60;cost_micros&#x60; when priced; a count the provider didn&#39;t report is left out), or &#x60;error&#x60; with why: a variable its case&#39;s input lacks (&#x60;missing_variable: &lt;name&gt;&#x60;), a request over 400,000 characters (&#x60;input_too_large&#x60;), the provider&#39;s refusal or failure (&#x60;provider_refused&#x60;, &#x60;provider_unavailable&#x60;, &#x60;provider_timeout&#x60;, &#x60;endpoint_refused&#x60;), the key deleted (&#x60;provider_key_missing&#x60;), or nothing heard for 30 minutes (&#x60;generate_lost&#x60;). Other outputs go on. Once every output is completed, the run is &#x60;finished&#x60; and its &#x60;ok&#x60; outputs are scored by its scorers (&#x60;failed&#x60;, with nothing to score, when no output was generated &#x60;ok&#x60;). &#x60;finishRun&#x60; on the run stops it: its outputs not yet generated are completed as &#x60;error&#x60; &#x60;cancelled&#x60;, and the rest are kept and scored. The name is the prompt&#39;s and version&#39;s (&#x60;&lt;prompt&gt; v&lt;n&gt;&#x60;) unless given. With &#x60;userMessage&#x60;, the test setup&#39;s user turn, each case&#39;s call is the version followed by the template as the last &#x60;user&#x60; message (a &#x60;text&#x60; version going as the &#x60;system&#x60; message), both filled from the case&#39;s input; a variable missing from either is the output&#39;s &#x60;missing_variable&#x60;, and 400,000 characters bound the two together. The run&#39;s &#x60;metadata&#x60; records the template as &#x60;userMessage&#x60;, so it is at most 64 KiB here, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;, where &#x60;streamPlayground&#x60;, which keeps nothing, takes 100 KiB. The version is never changed by it. With &#x60;parseAnswer&#x60; &#x60;json&#x60; (1.28.0, \&quot;Answer is JSON\&quot;), each &#x60;ok&#x60; output&#39;s &#x60;outcome&#x60; is the answer read as JSON: its JSON value when the text, trimmed and one surrounding code fence stripped, parses, else that text. The run&#39;s &#x60;metadata&#x60; records it as &#x60;parseAnswer&#x60;.  Refused, nothing made: a malformed body (400); &#x60;project&#x60; as datasets name theirs (400 &#x60;project_required&#x60;, 404 &#x60;unknown_project&#x60;, 403 &#x60;forbidden_project&#x60;); a key the workspace hasn&#39;t got (404 &#x60;unknown_provider_key&#x60;); no such dataset or version (404 &#x60;unknown_dataset&#x60;, &#x60;unknown_version&#x60;; 422 &#x60;empty_version&#x60;); a prompt version not of the project (422 &#x60;unknown_prompt_version&#x60;); the scorers as &#x60;createRun&#x60; refuses them (422 &#x60;unknown_scorer&#x60;, &#x60;pairwise_scorer&#x60;, &#x60;scorer_archived&#x60;, &#x60;duplicate_scorer_name&#x60;, &#x60;too_many_scorers&#x60;); a version for another provider than the key&#39;s (422 &#x60;provider_mismatch&#x60;, with the version&#39;s &#x60;provider&#x60;); &#x60;temperature&#x60; with &#x60;topP&#x60; on an Anthropic key (422 &#x60;settings_conflict&#x60;, with &#x60;fields&#x60;); over 5 trials (422 &#x60;too_many_trials&#x60;, with &#x60;limit&#x60;); over 2,000 outputs, cases × trials (422 &#x60;limit_playground_outputs&#x60;, with &#x60;limit&#x60;); and 2 of the workspace&#39;s playground runs still generating (429 &#x60;limit_playground_runs&#x60;, with &#x60;limit&#x60;). A run counts until it finishes (by its last output, or by &#x60;finishRun&#x60;, which cancels its outputs not yet generated) or is deleted.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreatePlaygroundEvaluationRequest createPlaygroundEvaluationRequest = new CreatePlaygroundEvaluationRequest(); // CreatePlaygroundEvaluationRequest | 
        try {
            Run result = formyl.createPlaygroundEvaluation(createPlaygroundEvaluationRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createPlaygroundEvaluation");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPlaygroundEvaluationRequest | [**APIcreatePlaygroundEvaluationRequest**](DefaultApi.md#APIcreatePlaygroundEvaluationRequest)|-|-|

### Return type

[**Run**](Run.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The run, &#x60;running&#x60;, its outputs made and being generated. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such project (&#x60;unknown_project&#x60;), provider key (&#x60;unknown_provider_key&#x60;), dataset (&#x60;unknown_dataset&#x60;) or version (&#x60;unknown_version&#x60;). |  -  |
| **413** | The user message is over 64 KiB (&#x60;user_message_too_large&#x60;), with &#x60;limit&#x60; in bytes. |  -  |
| **422** | As the description says, with &#x60;limit&#x60;, &#x60;scorers&#x60;, &#x60;names&#x60;, &#x60;provider&#x60; or &#x60;fields&#x60;. |  -  |
| **429** | The workspace has 2 playground runs generating (&#x60;limit_playground_runs&#x60;), with &#x60;limit&#x60;. |  -  |

## createPlaygroundEvaluationWithHttpInfo

> ApiResponse<Run> createPlaygroundEvaluationWithHttpInfo(createPlaygroundEvaluationRequest)

Evaluate a prompt version over a dataset, its outputs generated with the team&#39;s own key

1.27.0. Needs the &#x60;write&#x60; scope; any member or key. Makes a run (&#x60;source&#x60; &#x60;playground&#x60;) of the dataset&#39;s version, &#x60;trials&#x60; times a case, scored by &#x60;scorers&#x60;, and one output per case and trial, which formyl generates: the prompt version &#x60;promptVersion&#x60; rendered with the case&#39;s input (each &#x60;{{name}}&#x60; replaced once by the input&#39;s field of that name; an input that is not an object gives no fields), sent to the version&#39;s model with its settings (&#x60;maxTokens&#x60; 1,024 when it gives none) on the workspace&#39;s provider key &#x60;providerKeyId&#x60;, from formyl&#39;s servers. The run answers &#x60;promptVersionId&#x60;, and &#x60;metadata&#x60; &#x60;{ provider, model, settings, prompt }&#x60; (&#x60;prompt&#x60; &#x60;{ name, version }&#x60;, the version&#39;s prompt and number, 1.28.0). An output is completed &#x60;ok&#x60; with the answer&#39;s text as its &#x60;outcome&#x60; and its tokens, time and cost in &#x60;metrics&#x60; (&#x60;input_tokens&#x60;, &#x60;cached_input_tokens&#x60;, &#x60;output_tokens&#x60;, &#x60;latency_ms&#x60;, and &#x60;cost_micros&#x60; when priced; a count the provider didn&#39;t report is left out), or &#x60;error&#x60; with why: a variable its case&#39;s input lacks (&#x60;missing_variable: &lt;name&gt;&#x60;), a request over 400,000 characters (&#x60;input_too_large&#x60;), the provider&#39;s refusal or failure (&#x60;provider_refused&#x60;, &#x60;provider_unavailable&#x60;, &#x60;provider_timeout&#x60;, &#x60;endpoint_refused&#x60;), the key deleted (&#x60;provider_key_missing&#x60;), or nothing heard for 30 minutes (&#x60;generate_lost&#x60;). Other outputs go on. Once every output is completed, the run is &#x60;finished&#x60; and its &#x60;ok&#x60; outputs are scored by its scorers (&#x60;failed&#x60;, with nothing to score, when no output was generated &#x60;ok&#x60;). &#x60;finishRun&#x60; on the run stops it: its outputs not yet generated are completed as &#x60;error&#x60; &#x60;cancelled&#x60;, and the rest are kept and scored. The name is the prompt&#39;s and version&#39;s (&#x60;&lt;prompt&gt; v&lt;n&gt;&#x60;) unless given. With &#x60;userMessage&#x60;, the test setup&#39;s user turn, each case&#39;s call is the version followed by the template as the last &#x60;user&#x60; message (a &#x60;text&#x60; version going as the &#x60;system&#x60; message), both filled from the case&#39;s input; a variable missing from either is the output&#39;s &#x60;missing_variable&#x60;, and 400,000 characters bound the two together. The run&#39;s &#x60;metadata&#x60; records the template as &#x60;userMessage&#x60;, so it is at most 64 KiB here, as &#x60;createRun&#x60; bounds a run&#39;s &#x60;metadata&#x60;, where &#x60;streamPlayground&#x60;, which keeps nothing, takes 100 KiB. The version is never changed by it. With &#x60;parseAnswer&#x60; &#x60;json&#x60; (1.28.0, \&quot;Answer is JSON\&quot;), each &#x60;ok&#x60; output&#39;s &#x60;outcome&#x60; is the answer read as JSON: its JSON value when the text, trimmed and one surrounding code fence stripped, parses, else that text. The run&#39;s &#x60;metadata&#x60; records it as &#x60;parseAnswer&#x60;.  Refused, nothing made: a malformed body (400); &#x60;project&#x60; as datasets name theirs (400 &#x60;project_required&#x60;, 404 &#x60;unknown_project&#x60;, 403 &#x60;forbidden_project&#x60;); a key the workspace hasn&#39;t got (404 &#x60;unknown_provider_key&#x60;); no such dataset or version (404 &#x60;unknown_dataset&#x60;, &#x60;unknown_version&#x60;; 422 &#x60;empty_version&#x60;); a prompt version not of the project (422 &#x60;unknown_prompt_version&#x60;); the scorers as &#x60;createRun&#x60; refuses them (422 &#x60;unknown_scorer&#x60;, &#x60;pairwise_scorer&#x60;, &#x60;scorer_archived&#x60;, &#x60;duplicate_scorer_name&#x60;, &#x60;too_many_scorers&#x60;); a version for another provider than the key&#39;s (422 &#x60;provider_mismatch&#x60;, with the version&#39;s &#x60;provider&#x60;); &#x60;temperature&#x60; with &#x60;topP&#x60; on an Anthropic key (422 &#x60;settings_conflict&#x60;, with &#x60;fields&#x60;); over 5 trials (422 &#x60;too_many_trials&#x60;, with &#x60;limit&#x60;); over 2,000 outputs, cases × trials (422 &#x60;limit_playground_outputs&#x60;, with &#x60;limit&#x60;); and 2 of the workspace&#39;s playground runs still generating (429 &#x60;limit_playground_runs&#x60;, with &#x60;limit&#x60;). A run counts until it finishes (by its last output, or by &#x60;finishRun&#x60;, which cancels its outputs not yet generated) or is deleted.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreatePlaygroundEvaluationRequest createPlaygroundEvaluationRequest = new CreatePlaygroundEvaluationRequest(); // CreatePlaygroundEvaluationRequest | 
        try {
            ApiResponse<Run> response = formyl.createPlaygroundEvaluationWithHttpInfo(createPlaygroundEvaluationRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createPlaygroundEvaluation");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPlaygroundEvaluationRequest | [**APIcreatePlaygroundEvaluationRequest**](DefaultApi.md#APIcreatePlaygroundEvaluationRequest)|-|-|

### Return type

ApiResponse<[**Run**](Run.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The run, &#x60;running&#x60;, its outputs made and being generated. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such project (&#x60;unknown_project&#x60;), provider key (&#x60;unknown_provider_key&#x60;), dataset (&#x60;unknown_dataset&#x60;) or version (&#x60;unknown_version&#x60;). |  -  |
| **413** | The user message is over 64 KiB (&#x60;user_message_too_large&#x60;), with &#x60;limit&#x60; in bytes. |  -  |
| **422** | As the description says, with &#x60;limit&#x60;, &#x60;scorers&#x60;, &#x60;names&#x60;, &#x60;provider&#x60; or &#x60;fields&#x60;. |  -  |
| **429** | The workspace has 2 playground runs generating (&#x60;limit_playground_runs&#x60;), with &#x60;limit&#x60;. |  -  |


<a id="APIcreatePlaygroundEvaluationRequest"></a>
## APIcreatePlaygroundEvaluationRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createPlaygroundEvaluationRequest** | [**CreatePlaygroundEvaluationRequest**](CreatePlaygroundEvaluationRequest.md) |  | |



## createProject

> Project createProject(createProjectRequest)

Make a project

Needs the &#x60;write&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateProjectRequest createProjectRequest = new CreateProjectRequest(); // CreateProjectRequest | 
        try {
            Project result = formyl.createProject(createProjectRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createProjectRequest | [**APIcreateProjectRequest**](DefaultApi.md#APIcreateProjectRequest)|-|-|

### Return type

[**Project**](Project.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The project. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused for any reason &#x60;Forbidden&#x60; gives; or (documented in 1.42.1) the workspace&#39;s plan has reached its project limit (&#x60;plan_project_limit&#x60;): Free makes one project. Projects being deleted don&#39;t count. Its body adds &#x60;message&#x60; (a sentence to show), &#x60;limit&#x60; (how many projects the plan has), &#x60;plan&#x60; (&#x60;free&#x60;) and &#x60;upgradeAvailable&#x60; (true when Team can be bought now, and the message offers it). |  -  |
| **409** | The slug is taken in this workspace. |  -  |

## createProjectWithHttpInfo

> ApiResponse<Project> createProjectWithHttpInfo(createProjectRequest)

Make a project

Needs the &#x60;write&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateProjectRequest createProjectRequest = new CreateProjectRequest(); // CreateProjectRequest | 
        try {
            ApiResponse<Project> response = formyl.createProjectWithHttpInfo(createProjectRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createProjectRequest | [**APIcreateProjectRequest**](DefaultApi.md#APIcreateProjectRequest)|-|-|

### Return type

ApiResponse<[**Project**](Project.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The project. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused for any reason &#x60;Forbidden&#x60; gives; or (documented in 1.42.1) the workspace&#39;s plan has reached its project limit (&#x60;plan_project_limit&#x60;): Free makes one project. Projects being deleted don&#39;t count. Its body adds &#x60;message&#x60; (a sentence to show), &#x60;limit&#x60; (how many projects the plan has), &#x60;plan&#x60; (&#x60;free&#x60;) and &#x60;upgradeAvailable&#x60; (true when Team can be bought now, and the message offers it). |  -  |
| **409** | The slug is taken in this workspace. |  -  |


<a id="APIcreateProjectRequest"></a>
## APIcreateProjectRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createProjectRequest** | [**CreateProjectRequest**](CreateProjectRequest.md) |  | |



## createPromptVersion

> PromptVersionMade createPromptVersion(createPromptVersionRequest)

Make a prompt&#39;s next version, and the prompt with its first

Needs the &#x60;write&#x60; scope; any member or key. A version is never changed: a changed prompt is a new version, numbered 1, 2, … per prompt. The prompt is made with its first version if the project has none of that name (422 &#x60;invalid_name&#x60; for a name breaking &#x60;^[a-z0-9][a-z0-9._-]{0,99}$&#x60;). A version with the same content and model as the prompt&#39;s newest (the note aside, the model&#39;s settings in any order) is not made again: the answer is that version, 200 with &#x60;made&#x60; false. &#x60;variables&#x60; are found in the content: each &#x60;{{name}}&#x60; (spaces or tabs allowed inside the braces; a name matches &#x60;^[A-Za-z_][A-Za-z0-9_]{0,63}$&#x60;, and anything else between braces is text), each once, in the order they first appear. Limits: content (&#x60;text&#x60;, or the messages&#39; contents together) 100 KiB as UTF-8 (413 &#x60;content_too_large&#x60;), the body 1 MiB (413 &#x60;request_too_large&#x60;); 100 messages, 50 variables, a 2,000-character note, 1,000 versions a prompt and 500 prompts a project (422 &#x60;limit_messages&#x60;, &#x60;limit_variables&#x60;, &#x60;limit_note&#x60;, &#x60;limit_versions&#x60;, &#x60;limit_prompts&#x60;), each with &#x60;limit&#x60;. Model settings out of range are 422 &#x60;invalid_model&#x60;, naming the setting in &#x60;field&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        NewPromptVersion newPromptVersion = new NewPromptVersion(); // NewPromptVersion | 
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            PromptVersionMade result = formyl.createPromptVersion(name, newPromptVersion, project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createPromptVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPromptVersionRequest | [**APIcreatePromptVersionRequest**](DefaultApi.md#APIcreatePromptVersionRequest)|-|-|

### Return type

[**PromptVersionMade**](PromptVersionMade.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The newest version, which has this content and model already (&#x60;made&#x60; false). |  -  |
| **201** | The version made (&#x60;made&#x60; true). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **413** | The content or the body is over its limit (&#x60;content_too_large&#x60;, &#x60;request_too_large&#x60;). |  -  |
| **422** | The name breaks the pattern (&#x60;invalid_name&#x60;), a model setting is out of range (&#x60;invalid_model&#x60;, with &#x60;field&#x60;), or a count is over its limit (&#x60;limit_messages&#x60;, &#x60;limit_variables&#x60;, &#x60;limit_note&#x60;, &#x60;limit_versions&#x60;, &#x60;limit_prompts&#x60;, with &#x60;limit&#x60;). |  -  |

## createPromptVersionWithHttpInfo

> ApiResponse<PromptVersionMade> createPromptVersionWithHttpInfo(createPromptVersionRequest)

Make a prompt&#39;s next version, and the prompt with its first

Needs the &#x60;write&#x60; scope; any member or key. A version is never changed: a changed prompt is a new version, numbered 1, 2, … per prompt. The prompt is made with its first version if the project has none of that name (422 &#x60;invalid_name&#x60; for a name breaking &#x60;^[a-z0-9][a-z0-9._-]{0,99}$&#x60;). A version with the same content and model as the prompt&#39;s newest (the note aside, the model&#39;s settings in any order) is not made again: the answer is that version, 200 with &#x60;made&#x60; false. &#x60;variables&#x60; are found in the content: each &#x60;{{name}}&#x60; (spaces or tabs allowed inside the braces; a name matches &#x60;^[A-Za-z_][A-Za-z0-9_]{0,63}$&#x60;, and anything else between braces is text), each once, in the order they first appear. Limits: content (&#x60;text&#x60;, or the messages&#39; contents together) 100 KiB as UTF-8 (413 &#x60;content_too_large&#x60;), the body 1 MiB (413 &#x60;request_too_large&#x60;); 100 messages, 50 variables, a 2,000-character note, 1,000 versions a prompt and 500 prompts a project (422 &#x60;limit_messages&#x60;, &#x60;limit_variables&#x60;, &#x60;limit_note&#x60;, &#x60;limit_versions&#x60;, &#x60;limit_prompts&#x60;), each with &#x60;limit&#x60;. Model settings out of range are 422 &#x60;invalid_model&#x60;, naming the setting in &#x60;field&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        NewPromptVersion newPromptVersion = new NewPromptVersion(); // NewPromptVersion | 
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<PromptVersionMade> response = formyl.createPromptVersionWithHttpInfo(name, newPromptVersion, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createPromptVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createPromptVersionRequest | [**APIcreatePromptVersionRequest**](DefaultApi.md#APIcreatePromptVersionRequest)|-|-|

### Return type

ApiResponse<[**PromptVersionMade**](PromptVersionMade.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The newest version, which has this content and model already (&#x60;made&#x60; false). |  -  |
| **201** | The version made (&#x60;made&#x60; true). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **413** | The content or the body is over its limit (&#x60;content_too_large&#x60;, &#x60;request_too_large&#x60;). |  -  |
| **422** | The name breaks the pattern (&#x60;invalid_name&#x60;), a model setting is out of range (&#x60;invalid_model&#x60;, with &#x60;field&#x60;), or a count is over its limit (&#x60;limit_messages&#x60;, &#x60;limit_variables&#x60;, &#x60;limit_note&#x60;, &#x60;limit_versions&#x60;, &#x60;limit_prompts&#x60;, with &#x60;limit&#x60;). |  -  |


<a id="APIcreatePromptVersionRequest"></a>
## APIcreatePromptVersionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **newPromptVersion** | [**NewPromptVersion**](NewPromptVersion.md) |  | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## createProviderKey

> ProviderKey createProviderKey(createProviderKeyRequest)

Save a model key for the workspace&#39;s judges

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to a project 403 &#x60;forbidden_project&#x60;, as provider keys are the workspace&#39;s), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). A model key is pasted in the console: a CLI sign-in is 403 &#x60;session_required&#x60; (1.34.0). The key is encrypted under the workspace&#39;s own data key (AES-256-GCM; the data key made and kept encrypted by KMS) and never answered again: the answer, and every list, has its last four characters only. &#x60;openai_compatible&#x60; needs &#x60;baseUrl&#x60;, an HTTPS endpoint (its &#x60;/models&#x60; and &#x60;/chat/completions&#x60; are called under it) at a public address, checked when saved (422 &#x60;base_url_required&#x60; without one; 422 &#x60;endpoint_refused&#x60; with &#x60;reason&#x60; &#x60;not_https&#x60;, &#x60;blocked_address&#x60;, &#x60;unresolvable&#x60; or &#x60;invalid_url&#x60;); every other provider refuses one (422 &#x60;base_url_not_allowed&#x60;). A name is unique in the workspace (409 &#x60;name_taken&#x60;). At most 20 keys a workspace (422 &#x60;limit_provider_keys&#x60;, with &#x60;limit&#x60;). While formyl can&#39;t reach its key service the answer is 503 &#x60;unavailable&#x60; and nothing is saved; when the endpoint&#39;s lookup fails for now (EAI_AGAIN: the resolver, not the host, failed), 503 &#x60;provider_unavailable&#x60; (1.36.0), as &#x60;checkProviderKey&#x60; answers it, and nothing is saved. Both carry Retry-After: send it again then.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        NewProviderKey newProviderKey = new NewProviderKey(); // NewProviderKey | 
        try {
            ProviderKey result = formyl.createProviderKey(newProviderKey);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createProviderKeyRequest | [**APIcreateProviderKeyRequest**](DefaultApi.md#APIcreateProviderKeyRequest)|-|-|

### Return type

[**ProviderKey**](ProviderKey.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The key, as saved, without the key. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **409** | The workspace has a key of that name (&#x60;name_taken&#x60;). |  -  |
| **422** | The key can&#39;t be saved: &#x60;base_url_required&#x60;, &#x60;base_url_not_allowed&#x60;, &#x60;endpoint_refused&#x60; (with &#x60;reason&#x60;) or &#x60;limit_provider_keys&#x60; (with &#x60;limit&#x60;). |  -  |
| **503** | Try again after Retry-After seconds; nothing was saved: formyl can&#39;t reach its key service (&#x60;unavailable&#x60;), or the endpoint&#39;s lookup failed for now (&#x60;provider_unavailable&#x60;, 1.36.0). |  * Retry-After -  <br>  |

## createProviderKeyWithHttpInfo

> ApiResponse<ProviderKey> createProviderKeyWithHttpInfo(createProviderKeyRequest)

Save a model key for the workspace&#39;s judges

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to a project 403 &#x60;forbidden_project&#x60;, as provider keys are the workspace&#39;s), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). A model key is pasted in the console: a CLI sign-in is 403 &#x60;session_required&#x60; (1.34.0). The key is encrypted under the workspace&#39;s own data key (AES-256-GCM; the data key made and kept encrypted by KMS) and never answered again: the answer, and every list, has its last four characters only. &#x60;openai_compatible&#x60; needs &#x60;baseUrl&#x60;, an HTTPS endpoint (its &#x60;/models&#x60; and &#x60;/chat/completions&#x60; are called under it) at a public address, checked when saved (422 &#x60;base_url_required&#x60; without one; 422 &#x60;endpoint_refused&#x60; with &#x60;reason&#x60; &#x60;not_https&#x60;, &#x60;blocked_address&#x60;, &#x60;unresolvable&#x60; or &#x60;invalid_url&#x60;); every other provider refuses one (422 &#x60;base_url_not_allowed&#x60;). A name is unique in the workspace (409 &#x60;name_taken&#x60;). At most 20 keys a workspace (422 &#x60;limit_provider_keys&#x60;, with &#x60;limit&#x60;). While formyl can&#39;t reach its key service the answer is 503 &#x60;unavailable&#x60; and nothing is saved; when the endpoint&#39;s lookup fails for now (EAI_AGAIN: the resolver, not the host, failed), 503 &#x60;provider_unavailable&#x60; (1.36.0), as &#x60;checkProviderKey&#x60; answers it, and nothing is saved. Both carry Retry-After: send it again then.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        NewProviderKey newProviderKey = new NewProviderKey(); // NewProviderKey | 
        try {
            ApiResponse<ProviderKey> response = formyl.createProviderKeyWithHttpInfo(newProviderKey);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createProviderKeyRequest | [**APIcreateProviderKeyRequest**](DefaultApi.md#APIcreateProviderKeyRequest)|-|-|

### Return type

ApiResponse<[**ProviderKey**](ProviderKey.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The key, as saved, without the key. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **409** | The workspace has a key of that name (&#x60;name_taken&#x60;). |  -  |
| **422** | The key can&#39;t be saved: &#x60;base_url_required&#x60;, &#x60;base_url_not_allowed&#x60;, &#x60;endpoint_refused&#x60; (with &#x60;reason&#x60;) or &#x60;limit_provider_keys&#x60; (with &#x60;limit&#x60;). |  -  |
| **503** | Try again after Retry-After seconds; nothing was saved: formyl can&#39;t reach its key service (&#x60;unavailable&#x60;), or the endpoint&#39;s lookup failed for now (&#x60;provider_unavailable&#x60;, 1.36.0). |  * Retry-After -  <br>  |


<a id="APIcreateProviderKeyRequest"></a>
## APIcreateProviderKeyRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **newProviderKey** | [**NewProviderKey**](NewProviderKey.md) |  | |



## createReviewQueue

> ReviewQueueMade createReviewQueue(createReviewQueueRequest)

A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none

Needs the &#x60;write&#x60; scope (1.20.0). &#x60;scorer&#x60; is a &#x60;human&#x60; scorer of the runs&#39; project. With &#x60;run&#x60;, its value type is &#x60;number&#x60;, &#x60;boolean&#x60; or &#x60;label&#x60;: the queue has one item per output of the run completed &#x60;ok&#x60; that the scorer has no score of yet, and the scorer joins the run&#39;s scorers, so its verdicts are in the run&#39;s comparisons as its own scorer. With &#x60;baseline&#x60; and &#x60;candidate&#x60; (two runs of one dataset version), its value type is &#x60;preference&#x60;: the queue makes the scorer&#39;s pairing of the two runs (or finds it) and has one item per pair (trial t of a case in both runs, both outputs &#x60;ok&#x60;) the pairing has no verdict of yet; its verdicts are in the comparison&#39;s &#x60;pairwise&#x60; entry of that scorer. Items are given out in a random order fixed now. &#x60;reviewers&#x60; names the members (Clerk user IDs, each signed in to the workspace before) who get its emails; left out, every member does (any member may review any queue). The same &#x60;scorer&#x60; and &#x60;run&#x60; (or &#x60;baseline&#x60; and &#x60;candidate&#x60;) again answer the live queue, 200 with &#x60;made: false&#x60;, whatever else is sent. At most 50,000 items (422 &#x60;limit_queue_items&#x60;) and 20 reviewers (422 &#x60;limit_reviewers&#x60;). Its items are fixed now, so its runs must be finished or failed (422 &#x60;run_running&#x60;). A run&#39;s scorers have one name each, as &#x60;createRun&#x60; keeps them: a human scorer whose name another of the run&#39;s scorers has is refused (422 &#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateReviewQueueRequest createReviewQueueRequest = new CreateReviewQueueRequest(); // CreateReviewQueueRequest | 
        try {
            ReviewQueueMade result = formyl.createReviewQueue(createReviewQueueRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createReviewQueueRequest | [**APIcreateReviewQueueRequest**](DefaultApi.md#APIcreateReviewQueueRequest)|-|-|

### Return type

[**ReviewQueueMade**](ReviewQueueMade.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The live queue made before (&#x60;made&#x60; false). |  -  |
| **201** | The queue, made now with its items. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The scorer is not one of the runs&#39; project&#39;s (&#x60;unknown_scorer&#x60;), not a person&#39;s (&#x60;not_human_scorer&#x60;), a pairwise one for a run (&#x60;pairwise_scorer&#x60;) or not a pairwise one for two runs (&#x60;not_pairwise_scorer&#x60;), or archived (&#x60;scorer_archived&#x60;); the two runs are one (&#x60;same_run&#x60;) or of different dataset versions (&#x60;dataset_versions_differ&#x60;); a run is still running (&#x60;run_running&#x60;); the run has another scorer of the scorer&#39;s name (&#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;); a reviewer is no member the workspace knows (&#x60;unknown_reviewers&#x60;, naming them); or a limit is passed (&#x60;limit_queue_items&#x60;, &#x60;limit_reviewers&#x60;, with &#x60;limit&#x60;). |  -  |

## createReviewQueueWithHttpInfo

> ApiResponse<ReviewQueueMade> createReviewQueueWithHttpInfo(createReviewQueueRequest)

A human scorer&#39;s review queue over a run, or over two runs side by side, made if there is none

Needs the &#x60;write&#x60; scope (1.20.0). &#x60;scorer&#x60; is a &#x60;human&#x60; scorer of the runs&#39; project. With &#x60;run&#x60;, its value type is &#x60;number&#x60;, &#x60;boolean&#x60; or &#x60;label&#x60;: the queue has one item per output of the run completed &#x60;ok&#x60; that the scorer has no score of yet, and the scorer joins the run&#39;s scorers, so its verdicts are in the run&#39;s comparisons as its own scorer. With &#x60;baseline&#x60; and &#x60;candidate&#x60; (two runs of one dataset version), its value type is &#x60;preference&#x60;: the queue makes the scorer&#39;s pairing of the two runs (or finds it) and has one item per pair (trial t of a case in both runs, both outputs &#x60;ok&#x60;) the pairing has no verdict of yet; its verdicts are in the comparison&#39;s &#x60;pairwise&#x60; entry of that scorer. Items are given out in a random order fixed now. &#x60;reviewers&#x60; names the members (Clerk user IDs, each signed in to the workspace before) who get its emails; left out, every member does (any member may review any queue). The same &#x60;scorer&#x60; and &#x60;run&#x60; (or &#x60;baseline&#x60; and &#x60;candidate&#x60;) again answer the live queue, 200 with &#x60;made: false&#x60;, whatever else is sent. At most 50,000 items (422 &#x60;limit_queue_items&#x60;) and 20 reviewers (422 &#x60;limit_reviewers&#x60;). Its items are fixed now, so its runs must be finished or failed (422 &#x60;run_running&#x60;). A run&#39;s scorers have one name each, as &#x60;createRun&#x60; keeps them: a human scorer whose name another of the run&#39;s scorers has is refused (422 &#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateReviewQueueRequest createReviewQueueRequest = new CreateReviewQueueRequest(); // CreateReviewQueueRequest | 
        try {
            ApiResponse<ReviewQueueMade> response = formyl.createReviewQueueWithHttpInfo(createReviewQueueRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createReviewQueueRequest | [**APIcreateReviewQueueRequest**](DefaultApi.md#APIcreateReviewQueueRequest)|-|-|

### Return type

ApiResponse<[**ReviewQueueMade**](ReviewQueueMade.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The live queue made before (&#x60;made&#x60; false). |  -  |
| **201** | The queue, made now with its items. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The scorer is not one of the runs&#39; project&#39;s (&#x60;unknown_scorer&#x60;), not a person&#39;s (&#x60;not_human_scorer&#x60;), a pairwise one for a run (&#x60;pairwise_scorer&#x60;) or not a pairwise one for two runs (&#x60;not_pairwise_scorer&#x60;), or archived (&#x60;scorer_archived&#x60;); the two runs are one (&#x60;same_run&#x60;) or of different dataset versions (&#x60;dataset_versions_differ&#x60;); a run is still running (&#x60;run_running&#x60;); the run has another scorer of the scorer&#39;s name (&#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;); a reviewer is no member the workspace knows (&#x60;unknown_reviewers&#x60;, naming them); or a limit is passed (&#x60;limit_queue_items&#x60;, &#x60;limit_reviewers&#x60;, with &#x60;limit&#x60;). |  -  |


<a id="APIcreateReviewQueueRequest"></a>
## APIcreateReviewQueueRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createReviewQueueRequest** | [**CreateReviewQueueRequest**](CreateReviewQueueRequest.md) |  | |



## createRun

> Run createRun(createRunRequest)

Start a run of a dataset version; the version is frozen

Needs the &#x60;write&#x60; scope. The version is frozen when its first run is made: its cases never change after (addCases and deleteCase answer 409 &#x60;version_frozen&#x60;; make a new version from it). An empty version can&#39;t be run (422 &#x60;empty_version&#x60;), as freezing it would leave it empty for good. A run is &#x60;running&#x60; until &#x60;finishRun&#x60;; a run cut off partway stays &#x60;running&#x60; with the outputs it has.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateRunRequest createRunRequest = new CreateRunRequest(); // CreateRunRequest | 
        try {
            Run result = formyl.createRun(createRunRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createRunRequest | [**APIcreateRunRequest**](DefaultApi.md#APIcreateRunRequest)|-|-|

### Return type

[**Run**](Run.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The run, &#x60;running&#x60;. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no such project (&#x60;unknown_project&#x60;), the project no such dataset (&#x60;unknown_dataset&#x60;), or the dataset no such version (&#x60;unknown_version&#x60;). |  -  |
| **413** | The metadata is over 64 KiB. |  -  |
| **422** | Over 100 trials (&#x60;too_many_trials&#x60;) or 100 scorers (&#x60;too_many_scorers&#x60;), with &#x60;limit&#x60;; a scorer that is not the project&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60;); an archived scorer (&#x60;scorer_archived&#x60;, with &#x60;scorers&#x60;, 1.14.0); a pairwise scorer (&#x60;pairwise_scorer&#x60;, with &#x60;scorers&#x60;, 1.19.0); two scorers of one name (&#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;); an empty version (&#x60;empty_version&#x60;); or a prompt version that is not one of the project&#39;s (&#x60;unknown_prompt_version&#x60;, 1.24.0). |  -  |

## createRunWithHttpInfo

> ApiResponse<Run> createRunWithHttpInfo(createRunRequest)

Start a run of a dataset version; the version is frozen

Needs the &#x60;write&#x60; scope. The version is frozen when its first run is made: its cases never change after (addCases and deleteCase answer 409 &#x60;version_frozen&#x60;; make a new version from it). An empty version can&#39;t be run (422 &#x60;empty_version&#x60;), as freezing it would leave it empty for good. A run is &#x60;running&#x60; until &#x60;finishRun&#x60;; a run cut off partway stays &#x60;running&#x60; with the outputs it has.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateRunRequest createRunRequest = new CreateRunRequest(); // CreateRunRequest | 
        try {
            ApiResponse<Run> response = formyl.createRunWithHttpInfo(createRunRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createRunRequest | [**APIcreateRunRequest**](DefaultApi.md#APIcreateRunRequest)|-|-|

### Return type

ApiResponse<[**Run**](Run.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The run, &#x60;running&#x60;. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no such project (&#x60;unknown_project&#x60;), the project no such dataset (&#x60;unknown_dataset&#x60;), or the dataset no such version (&#x60;unknown_version&#x60;). |  -  |
| **413** | The metadata is over 64 KiB. |  -  |
| **422** | Over 100 trials (&#x60;too_many_trials&#x60;) or 100 scorers (&#x60;too_many_scorers&#x60;), with &#x60;limit&#x60;; a scorer that is not the project&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60;); an archived scorer (&#x60;scorer_archived&#x60;, with &#x60;scorers&#x60;, 1.14.0); a pairwise scorer (&#x60;pairwise_scorer&#x60;, with &#x60;scorers&#x60;, 1.19.0); two scorers of one name (&#x60;duplicate_scorer_name&#x60;, with &#x60;names&#x60;); an empty version (&#x60;empty_version&#x60;); or a prompt version that is not one of the project&#39;s (&#x60;unknown_prompt_version&#x60;, 1.24.0). |  -  |


<a id="APIcreateRunRequest"></a>
## APIcreateRunRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createRunRequest** | [**CreateRunRequest**](CreateRunRequest.md) |  | |



## createScorer

> Scorer createScorer(createScorerRequest)

The scorer of a definition, made if the project has none

Needs the &#x60;write&#x60; scope. A scorer&#39;s identity is its definition: its name, kind, value type and config. The same definition (its keys in any order) answers the scorer already made, 200; a changed one is a new scorer, 201. &#x60;configHash&#x60; is the SHA-256 of the definition&#39;s canonical JSON (keys sorted at every depth, no whitespace). An archived scorer&#39;s definition answers that scorer, still archived (&#x60;archivedAt&#x60; set; 1.14.0): unarchive it to use it again. Value type &#x60;preference&#x60; (1.19.0) makes a pairwise scorer, judging two runs side by side in a pairing (&#x60;createPairing&#x60;), never one run&#39;s outputs: only a &#x60;judge&#x60; or a &#x60;human&#x60; scorer takes it (422 &#x60;value_type&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateScorerRequest createScorerRequest = new CreateScorerRequest(); // CreateScorerRequest | 
        try {
            Scorer result = formyl.createScorer(createScorerRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling createScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createScorerRequest | [**APIcreateScorerRequest**](DefaultApi.md#APIcreateScorerRequest)|-|-|

### Return type

[**Scorer**](Scorer.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project&#39;s scorer of this definition, made before (archived when &#x60;archivedAt&#x60; is set). |  -  |
| **201** | The scorer, made now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **413** | The config is over 64 KiB. |  -  |
| **422** | A &#x60;check&#x60; scorer&#39;s config is not a built-in check with its params (&#x60;invalid_check&#x60;, 1.7.0); a &#x60;judge&#x60; scorer&#39;s config is not a judge&#39;s for its value type (&#x60;invalid_judge&#x60;, 1.17.0; a pairwise judge&#39;s for &#x60;preference&#x60;, 1.19.0) or names a provider key the workspace hasn&#39;t got (&#x60;no_provider_key&#x60;, 1.17.0); value type &#x60;preference&#x60; for a kind other than &#x60;judge&#x60; or &#x60;human&#x60; (&#x60;value_type&#x60;, 1.19.0); an &#x60;upload&#x60; or &#x60;human&#x60; scorer&#39;s &#x60;scale&#x60; not &#x60;{ min, max }&#x60; with min below max, or on a scorer whose value type isn&#39;t &#x60;number&#x60; (&#x60;invalid_scale&#x60;, 1.61.0). &#x60;problems&#x60; names the fields, never echoing a value. |  -  |

## createScorerWithHttpInfo

> ApiResponse<Scorer> createScorerWithHttpInfo(createScorerRequest)

The scorer of a definition, made if the project has none

Needs the &#x60;write&#x60; scope. A scorer&#39;s identity is its definition: its name, kind, value type and config. The same definition (its keys in any order) answers the scorer already made, 200; a changed one is a new scorer, 201. &#x60;configHash&#x60; is the SHA-256 of the definition&#39;s canonical JSON (keys sorted at every depth, no whitespace). An archived scorer&#39;s definition answers that scorer, still archived (&#x60;archivedAt&#x60; set; 1.14.0): unarchive it to use it again. Value type &#x60;preference&#x60; (1.19.0) makes a pairwise scorer, judging two runs side by side in a pairing (&#x60;createPairing&#x60;), never one run&#39;s outputs: only a &#x60;judge&#x60; or a &#x60;human&#x60; scorer takes it (422 &#x60;value_type&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        CreateScorerRequest createScorerRequest = new CreateScorerRequest(); // CreateScorerRequest | 
        try {
            ApiResponse<Scorer> response = formyl.createScorerWithHttpInfo(createScorerRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling createScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| createScorerRequest | [**APIcreateScorerRequest**](DefaultApi.md#APIcreateScorerRequest)|-|-|

### Return type

ApiResponse<[**Scorer**](Scorer.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project&#39;s scorer of this definition, made before (archived when &#x60;archivedAt&#x60; is set). |  -  |
| **201** | The scorer, made now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **413** | The config is over 64 KiB. |  -  |
| **422** | A &#x60;check&#x60; scorer&#39;s config is not a built-in check with its params (&#x60;invalid_check&#x60;, 1.7.0); a &#x60;judge&#x60; scorer&#39;s config is not a judge&#39;s for its value type (&#x60;invalid_judge&#x60;, 1.17.0; a pairwise judge&#39;s for &#x60;preference&#x60;, 1.19.0) or names a provider key the workspace hasn&#39;t got (&#x60;no_provider_key&#x60;, 1.17.0); value type &#x60;preference&#x60; for a kind other than &#x60;judge&#x60; or &#x60;human&#x60; (&#x60;value_type&#x60;, 1.19.0); an &#x60;upload&#x60; or &#x60;human&#x60; scorer&#39;s &#x60;scale&#x60; not &#x60;{ min, max }&#x60; with min below max, or on a scorer whose value type isn&#39;t &#x60;number&#x60; (&#x60;invalid_scale&#x60;, 1.61.0). &#x60;problems&#x60; names the fields, never echoing a value. |  -  |


<a id="APIcreateScorerRequest"></a>
## APIcreateScorerRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **createScorerRequest** | [**CreateScorerRequest**](CreateScorerRequest.md) |  | |



## deleteCase

> void deleteCase(deleteCaseRequest)

Delete a case from a draft version

Needs the &#x60;write&#x60; scope. A frozen version is 409 &#x60;version_frozen&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        String key = "key_example"; // String | The case's key, percent-encoded.
        try {
            formyl.deleteCase(datasetId, version, key);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteCase");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteCaseRequest | [**APIdeleteCaseRequest**](DefaultApi.md#APIdeleteCaseRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The version is frozen. |  -  |

## deleteCaseWithHttpInfo

> ApiResponse<Void> deleteCaseWithHttpInfo(deleteCaseRequest)

Delete a case from a draft version

Needs the &#x60;write&#x60; scope. A frozen version is 409 &#x60;version_frozen&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        String key = "key_example"; // String | The case's key, percent-encoded.
        try {
            ApiResponse<Void> response = formyl.deleteCaseWithHttpInfo(datasetId, version, key);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteCase");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteCaseRequest | [**APIdeleteCaseRequest**](DefaultApi.md#APIdeleteCaseRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The version is frozen. |  -  |


<a id="APIdeleteCaseRequest"></a>
## APIdeleteCaseRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |
| **version** | **Long** | The version&#39;s number. | |
| **key** | **String** | The case&#39;s key, percent-encoded. | |



## deleteComputeMachine

> ComputeResettled deleteComputeMachine(deleteComputeMachineRequest)

Delete a machine; its periods stop applying

Owners only, as createComputeMachine (1.48.0). The machine and its periods stop applying, and the calls of every period of every machine in its pool are settled again (the pool may split without it; &#x60;resettles&#x60;, null when they had none). Its settled hours stay in getComputeUsage. 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        try {
            ComputeResettled result = formyl.deleteComputeMachine(machineId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteComputeMachineRequest | [**APIdeleteComputeMachineRequest**](DefaultApi.md#APIdeleteComputeMachineRequest)|-|-|

### Return type

[**ComputeResettled**](ComputeResettled.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## deleteComputeMachineWithHttpInfo

> ApiResponse<ComputeResettled> deleteComputeMachineWithHttpInfo(deleteComputeMachineRequest)

Delete a machine; its periods stop applying

Owners only, as createComputeMachine (1.48.0). The machine and its periods stop applying, and the calls of every period of every machine in its pool are settled again (the pool may split without it; &#x60;resettles&#x60;, null when they had none). Its settled hours stay in getComputeUsage. 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        try {
            ApiResponse<ComputeResettled> response = formyl.deleteComputeMachineWithHttpInfo(machineId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteComputeMachineRequest | [**APIdeleteComputeMachineRequest**](DefaultApi.md#APIdeleteComputeMachineRequest)|-|-|

### Return type

ApiResponse<[**ComputeResettled**](ComputeResettled.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIdeleteComputeMachineRequest"></a>
## APIdeleteComputeMachineRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |



## deleteComputePeriod

> ComputeResettled deleteComputePeriod(deleteComputePeriodRequest)

Delete a period; its calls are priced as if the machine hadn&#39;t run then

Owners only, as createComputeMachine (1.48.0). The period stops applying, and its calls are settled again (&#x60;resettles&#x60;). 404 as updateComputePeriod.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        UUID periodId = UUID.randomUUID(); // UUID | 
        try {
            ComputeResettled result = formyl.deleteComputePeriod(machineId, periodId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteComputePeriodRequest | [**APIdeleteComputePeriodRequest**](DefaultApi.md#APIdeleteComputePeriodRequest)|-|-|

### Return type

[**ComputeResettled**](ComputeResettled.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## deleteComputePeriodWithHttpInfo

> ApiResponse<ComputeResettled> deleteComputePeriodWithHttpInfo(deleteComputePeriodRequest)

Delete a period; its calls are priced as if the machine hadn&#39;t run then

Owners only, as createComputeMachine (1.48.0). The period stops applying, and its calls are settled again (&#x60;resettles&#x60;). 404 as updateComputePeriod.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        UUID periodId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ComputeResettled> response = formyl.deleteComputePeriodWithHttpInfo(machineId, periodId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteComputePeriodRequest | [**APIdeleteComputePeriodRequest**](DefaultApi.md#APIdeleteComputePeriodRequest)|-|-|

### Return type

ApiResponse<[**ComputeResettled**](ComputeResettled.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIdeleteComputePeriodRequest"></a>
## APIdeleteComputePeriodRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |
| **periodId** | **UUID** |  | |



## deleteDataset

> void deleteDataset(deleteDatasetRequest)

Delete a dataset and its cases

Needs the &#x60;write&#x60; scope. The dataset is gone from every read at once, its name is free, and its cases, name and description are deleted. Refused with 409 &#x60;dataset_in_use&#x60; while a run that is not deleted uses one of its versions. Deleting it again is 404.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        try {
            formyl.deleteDataset(datasetId);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteDatasetRequest | [**APIdeleteDatasetRequest**](DefaultApi.md#APIdeleteDatasetRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | A run uses the dataset. |  -  |

## deleteDatasetWithHttpInfo

> ApiResponse<Void> deleteDatasetWithHttpInfo(deleteDatasetRequest)

Delete a dataset and its cases

Needs the &#x60;write&#x60; scope. The dataset is gone from every read at once, its name is free, and its cases, name and description are deleted. Refused with 409 &#x60;dataset_in_use&#x60; while a run that is not deleted uses one of its versions. Deleting it again is 404.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Void> response = formyl.deleteDatasetWithHttpInfo(datasetId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteDatasetRequest | [**APIdeleteDatasetRequest**](DefaultApi.md#APIdeleteDatasetRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | A run uses the dataset. |  -  |


<a id="APIdeleteDatasetRequest"></a>
## APIdeleteDatasetRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |



## deleteMetric

> void deleteMetric(deleteMetricRequest)

Take a metric&#39;s declared direction away

Needs the &#x60;write&#x60; scope; any member or key (1.51.0). The metric&#39;s direction is its name&#39;s guess again, or unset when the name isn&#39;t clear. 204 whether or not it was declared; &#x60;agent_error_rate&#x60; is 422 &#x60;reserved_metric&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        String name = "name_example"; // String | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
        try {
            formyl.deleteMetric(project, name);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteMetric");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteMetricRequest | [**APIdeleteMetricRequest**](DefaultApi.md#APIdeleteMetricRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Taken away, or there was none. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **422** | The name is &#x60;agent_error_rate&#x60; (&#x60;reserved_metric&#x60;). |  -  |

## deleteMetricWithHttpInfo

> ApiResponse<Void> deleteMetricWithHttpInfo(deleteMetricRequest)

Take a metric&#39;s declared direction away

Needs the &#x60;write&#x60; scope; any member or key (1.51.0). The metric&#39;s direction is its name&#39;s guess again, or unset when the name isn&#39;t clear. 204 whether or not it was declared; &#x60;agent_error_rate&#x60; is 422 &#x60;reserved_metric&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        String name = "name_example"; // String | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
        try {
            ApiResponse<Void> response = formyl.deleteMetricWithHttpInfo(project, name);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteMetric");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteMetricRequest | [**APIdeleteMetricRequest**](DefaultApi.md#APIdeleteMetricRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Taken away, or there was none. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **422** | The name is &#x60;agent_error_rate&#x60; (&#x60;reserved_metric&#x60;). |  -  |


<a id="APIdeleteMetricRequest"></a>
## APIdeleteMetricRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or ID. | |
| **name** | **String** | The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | |



## deletePrice

> void deletePrice(deletePriceRequest)

Stop using the workspace&#39;s own price for a model

Owners only, as setPrice. Every version of the workspace&#39;s price for (provider, model) stops applying: the model&#39;s calls are priced by the built-in table, or not at all, from about 5 minutes on, and (1.13.0) the spans its versions priced are repriced the same way in the background (listRepricings). 404 when the workspace has no price for it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String provider = "provider_example"; // String | 
        String model = "model_example"; // String | 
        try {
            formyl.deletePrice(provider, model);
        } catch (ApiException e) {
            System.err.println("Exception when calling deletePrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deletePriceRequest | [**APIdeletePriceRequest**](DefaultApi.md#APIdeletePriceRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## deletePriceWithHttpInfo

> ApiResponse<Void> deletePriceWithHttpInfo(deletePriceRequest)

Stop using the workspace&#39;s own price for a model

Owners only, as setPrice. Every version of the workspace&#39;s price for (provider, model) stops applying: the model&#39;s calls are priced by the built-in table, or not at all, from about 5 minutes on, and (1.13.0) the spans its versions priced are repriced the same way in the background (listRepricings). 404 when the workspace has no price for it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String provider = "provider_example"; // String | 
        String model = "model_example"; // String | 
        try {
            ApiResponse<Void> response = formyl.deletePriceWithHttpInfo(provider, model);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deletePrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deletePriceRequest | [**APIdeletePriceRequest**](DefaultApi.md#APIdeletePriceRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIdeletePriceRequest"></a>
## APIdeletePriceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **provider** | **String** |  | |
| **model** | **String** |  | |



## deleteProject

> Deletion deleteProject(deleteProjectRequest)

Delete a project and everything in it

Needs the &#x60;write&#x60; scope. Answers at once with &#x60;deleting&#x60;; the deletion is complete when every step is. The project is hidden and its slug free at once, and its keys stop working. Deleting it again answers the same deletion. A CLI sign-in may not, nor may a key one made: 403 &#x60;session_required&#x60; (1.34.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID projectId = UUID.randomUUID(); // UUID | 
        try {
            Deletion result = formyl.deleteProject(projectId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteProjectRequest | [**APIdeleteProjectRequest**](DefaultApi.md#APIdeleteProjectRequest)|-|-|

### Return type

[**Deletion**](Deletion.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **202** | The deletion has started. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |

## deleteProjectWithHttpInfo

> ApiResponse<Deletion> deleteProjectWithHttpInfo(deleteProjectRequest)

Delete a project and everything in it

Needs the &#x60;write&#x60; scope. Answers at once with &#x60;deleting&#x60;; the deletion is complete when every step is. The project is hidden and its slug free at once, and its keys stop working. Deleting it again answers the same deletion. A CLI sign-in may not, nor may a key one made: 403 &#x60;session_required&#x60; (1.34.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID projectId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Deletion> response = formyl.deleteProjectWithHttpInfo(projectId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteProjectRequest | [**APIdeleteProjectRequest**](DefaultApi.md#APIdeleteProjectRequest)|-|-|

### Return type

ApiResponse<[**Deletion**](Deletion.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **202** | The deletion has started. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |


<a id="APIdeleteProjectRequest"></a>
## APIdeleteProjectRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **projectId** | **UUID** |  | |



## deletePrompt

> void deletePrompt(deletePromptRequest)

Delete a prompt, its versions, labels and their record

Needs the &#x60;write&#x60; scope. The prompt is gone from every read at once and its name is free (a version made under it again starts a new prompt, from version 1); its versions, labels and label moves are deleted, so the record of who moved its labels goes with it. Deleting it again is 404 &#x60;unknown_prompt&#x60;. Refused with 409 &#x60;prompt_in_use&#x60; (1.24.0) while a run that is not deleted names one of its versions (&#x60;promptVersionId&#x60;): delete those runs first. Spans are not checked: a span&#39;s &#x60;promptVersionId&#x60; is a plain ID kept with the trace, which may outlive the version (the trace view then shows the ID alone).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            formyl.deletePrompt(name, project);
        } catch (ApiException e) {
            System.err.println("Exception when calling deletePrompt");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deletePromptRequest | [**APIdeletePromptRequest**](DefaultApi.md#APIdeletePromptRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **409** | A run names one of the prompt&#39;s versions (1.24.0). |  -  |

## deletePromptWithHttpInfo

> ApiResponse<Void> deletePromptWithHttpInfo(deletePromptRequest)

Delete a prompt, its versions, labels and their record

Needs the &#x60;write&#x60; scope. The prompt is gone from every read at once and its name is free (a version made under it again starts a new prompt, from version 1); its versions, labels and label moves are deleted, so the record of who moved its labels goes with it. Deleting it again is 404 &#x60;unknown_prompt&#x60;. Refused with 409 &#x60;prompt_in_use&#x60; (1.24.0) while a run that is not deleted names one of its versions (&#x60;promptVersionId&#x60;): delete those runs first. Spans are not checked: a span&#39;s &#x60;promptVersionId&#x60; is a plain ID kept with the trace, which may outlive the version (the trace view then shows the ID alone).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<Void> response = formyl.deletePromptWithHttpInfo(name, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deletePrompt");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deletePromptRequest | [**APIdeletePromptRequest**](DefaultApi.md#APIdeletePromptRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **409** | A run names one of the prompt&#39;s versions (1.24.0). |  -  |


<a id="APIdeletePromptRequest"></a>
## APIdeletePromptRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## deleteProviderKey

> void deleteProviderKey(deleteProviderKeyRequest)

Delete a provider key

Owners only, as createProviderKey; never a CLI sign-in (403 &#x60;session_required&#x60;, 1.34.0). The key is deleted at once; judges that name it score &#x60;provider_key_missing&#x60; from their next job on. 404 for a key the workspace hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID providerKeyId = UUID.randomUUID(); // UUID | 
        try {
            formyl.deleteProviderKey(providerKeyId);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteProviderKeyRequest | [**APIdeleteProviderKeyRequest**](DefaultApi.md#APIdeleteProviderKeyRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## deleteProviderKeyWithHttpInfo

> ApiResponse<Void> deleteProviderKeyWithHttpInfo(deleteProviderKeyRequest)

Delete a provider key

Owners only, as createProviderKey; never a CLI sign-in (403 &#x60;session_required&#x60;, 1.34.0). The key is deleted at once; judges that name it score &#x60;provider_key_missing&#x60; from their next job on. 404 for a key the workspace hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID providerKeyId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Void> response = formyl.deleteProviderKeyWithHttpInfo(providerKeyId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteProviderKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteProviderKeyRequest | [**APIdeleteProviderKeyRequest**](DefaultApi.md#APIdeleteProviderKeyRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIdeleteProviderKeyRequest"></a>
## APIdeleteProviderKeyRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **providerKeyId** | **UUID** |  | |



## deleteRun

> void deleteRun(deleteRunRequest)

Delete a run, its outputs and their scores

Needs the &#x60;write&#x60; scope. The run is gone from every read at once, and its outputs, their scores, its acceptances (1.38.0), its name, metadata and git are deleted. Deleting it again is 404. Its dataset can be deleted once no run that is not deleted uses it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        try {
            formyl.deleteRun(runId);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteRunRequest | [**APIdeleteRunRequest**](DefaultApi.md#APIdeleteRunRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## deleteRunWithHttpInfo

> ApiResponse<Void> deleteRunWithHttpInfo(deleteRunRequest)

Delete a run, its outputs and their scores

Needs the &#x60;write&#x60; scope. The run is gone from every read at once, and its outputs, their scores, its acceptances (1.38.0), its name, metadata and git are deleted. Deleting it again is 404. Its dataset can be deleted once no run that is not deleted uses it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Void> response = formyl.deleteRunWithHttpInfo(runId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteRunRequest | [**APIdeleteRunRequest**](DefaultApi.md#APIdeleteRunRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Deleted. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIdeleteRunRequest"></a>
## APIdeleteRunRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |



## deleteTrace

> Deletion deleteTrace(deleteTraceRequest)

Delete one trace

Needs the &#x60;write&#x60; scope. The trace is hidden from reads at once; it is &#x60;complete&#x60; once its files are rewritten without it (see &#x60;Deletion&#x60;). Deleting it again answers the same deletion.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String traceId = "traceId_example"; // String | 
        String project = "project_example"; // String | The project's slug or id, for a caller whose key is not limited to one.
        try {
            Deletion result = formyl.deleteTrace(traceId, project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteTrace");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteTraceRequest | [**APIdeleteTraceRequest**](DefaultApi.md#APIdeleteTraceRequest)|-|-|

### Return type

[**Deletion**](Deletion.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **202** | The deletion has started. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization. |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |

## deleteTraceWithHttpInfo

> ApiResponse<Deletion> deleteTraceWithHttpInfo(deleteTraceRequest)

Delete one trace

Needs the &#x60;write&#x60; scope. The trace is hidden from reads at once; it is &#x60;complete&#x60; once its files are rewritten without it (see &#x60;Deletion&#x60;). Deleting it again answers the same deletion.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String traceId = "traceId_example"; // String | 
        String project = "project_example"; // String | The project's slug or id, for a caller whose key is not limited to one.
        try {
            ApiResponse<Deletion> response = formyl.deleteTraceWithHttpInfo(traceId, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling deleteTrace");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| deleteTraceRequest | [**APIdeleteTraceRequest**](DefaultApi.md#APIdeleteTraceRequest)|-|-|

### Return type

ApiResponse<[**Deletion**](Deletion.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **202** | The deletion has started. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization. |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |


<a id="APIdeleteTraceRequest"></a>
## APIdeleteTraceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **traceId** | **String** |  | |
| **project** | **String** | The project&#39;s slug or id, for a caller whose key is not limited to one. | [optional] |



## estimateComparison

> ComparisonEstimate estimateComparison(estimateComparisonRequest)

How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost

Needs the &#x60;read&#x60; scope (1.49.0). From a pilot, a comparison of a baseline run and one candidate run of the same dataset version (else 422 &#x60;dataset_versions_differ&#x60;), for one target (&#x60;scorer&#x60;, a number or yes/no scorer, or &#x60;metric&#x60;, an output metric or &#x60;agent_error_rate&#x60;): how many cases a run needs for the quality-limit test to prove &#x60;limit&#x60;, the smallest limit a run of a given size would prove, and what the run would cost. Advice only: a verdict and the limit decision are unchanged by it. Computed when read, the same body for the same request while the runs don&#39;t change.  **The test sized** is the gate&#39;s: for a higher-is-better score with limit L, proven when the 95% interval of the mean difference has its low end above -L, with at least 10 cases; for lower-is-better, its high end below +L. Each case&#39;s difference is the target&#39;s exactly as &#x60;getComparison&#x60; forms it (candidate minus baseline, each side the mean of its usable trials). With an assumed true effect δ (&#x60;effect&#x60;) and a power P (&#x60;power&#x60;), the margin is m &#x3D; L + δ (higher-is-better) or L - δ (lower), and the cases needed N &#x3D; ceil(((z + z_P)·σ_T/m)²), at least 10, z &#x3D; 1.96 and z_P the normal quantile of P. The smallest limit at N cases is (z + z_P)·σ_T/√N - δ (+ δ when lower is better), floored at 0, null under 10 cases.  **A range** (&#x60;gain&#x60;, 1.60.0): proven when the interval lies inside [-L, +G] (higher-is-better) or [-G, +L] (lower), with at least 10 cases, so both ends at once. Its margins are m_L as above and m_G &#x3D; G - δ (higher-is-better) or G + δ (lower), and N is the smallest whole number of cases, at least 10, at which Φ(m_L·√N/σ_T - z) + Φ(m_G·√N/σ_T - z) - 1 reaches P. &#x60;effect_beyond_limit&#x60; when either margin is 0 or less, or too small to count; &#x60;smallestLimit&#x60; is null, since the two ends trade against each other.  **Cases and trials.** σ_T² &#x3D; B + W_b/T_b + W_c/T_c: B the variance between cases, W each side&#39;s variance between trials of one case (pooled over its cases with 2 or more usable trials), T the trials a case. The split needs 2 or more usable trials on each side in at least 10 cases; otherwise &#x60;repeats&#x60; is unavailable (&#x60;single_trial&#x60;) and σ_T is the pilot&#39;s spread at its own trials. With &#x60;arms&#x3D;both&#x60; both runs are planned at &#x60;trials&#x60;; with &#x60;arms&#x3D;candidate&#x60; only the candidate is, the baseline&#39;s trials as in the pilot. &#x60;repeats&#x60; lists the cases needed at 1 to 10 trials a case, each with its cost, and &#x60;repeatingStopsHelpingAt&#x60;: the first trial count past which one more trial cuts the cases needed by less than 10%.  **Ranges, never one number.** The pilot&#39;s standard deviation of the differences has an 80% percentile-bootstrap interval over cases (1,000 resamples, seeded &#x60;&lt;baseline run ID&gt;:&lt;candidate run ID&gt;:estimate:&lt;scorer ID or metric name&gt;&#x60;); σ_T is scaled by its ends, and every count, limit and cost is given at both (&#x60;low&#x60; from the low end). A low end of 0 (a sparse pilot) is floored at the spread one disagreeing case gives at the pilot&#39;s size (its largest distance from the median), so a zero spread never drives the answer to 10 cases or a limit of 0. The answer is &#x60;rough&#x60; exactly when &#x60;pilot.roughBecause&#x60; isn&#39;t empty: &#x60;few_cases&#x60; (under 30 pilot cases), &#x60;one_case_dominates&#x60; (&#x60;pilot.topCaseShare&#x60;, the largest single case&#39;s share of the differences&#39; squared deviations, is over 1/3; the approximation behind the cases needed can then miss either way, so plan for the high end). &#x60;pilot.estimate&#x60;, &#x60;low&#x60; and &#x60;high&#x60; are the target&#39;s mean difference and 95% interval, as &#x60;getComparison&#x60; gives them. &#x60;smallestLimit.atPilot&#x60; is at the pilot&#39;s own trials.  **The limit bound** (1.61.0). A target with a known range (a yes/no scorer, a number scorer with a scale, &#x60;agent_error_rate&#x60;) is judged on its verdict&#39;s &#x60;limitBound&#x60;, the limit bound, which allows for one more case at the worst value the range allows; the cases needed then add its cost B: the smallest N with (z + z_P)·σ_T/√N + B/N ≤ m (each margin less B/N for a range), B measured on the pilot&#39;s own differences resampled to the planned size (the median gap between the bound and the normal interval, times N; seeded &#x60;…:bound:&lt;r&gt;&#x60;), and &#x60;smallestLimit&#x60; adds B/N. &#x60;provable&#x60; is true. A target with no known range (an output metric, a number scorer with no scale) can&#39;t be proven, since its mean has no ceiling: &#x60;provable&#x60; is false, and &#x60;casesNeeded&#x60; is the cases for its 95% interval to fit the limit, which passes it gray (limits passed, not proven).  **Status** (a string; more values may come): &#x60;ok&#x60;; &#x60;not_comparable&#x60; (a label or pairwise scorer, or a target only one run has); &#x60;too_few_cases&#x60; (under 10 cases compared); &#x60;no_spread&#x60; (every case agreed, so no size can be said); &#x60;effect_beyond_limit&#x60; (m ≤ 0, or a margin so small no countable size proves it). &#x60;casesNeeded&#x60;, &#x60;smallestLimit&#x60;, &#x60;repeats&#x60; and &#x60;cost&#x60; come with &#x60;ok&#x60; only; &#x60;pilot&#x60; always.  **Cost,** from the pilot&#39;s realized costs, never a guessed price, for both runs (&#x60;arms&#x3D;both&#x60;, the same run twice when it is both) or the candidate&#39;s only. Agent, per output: each matched case&#39;s mean cost of its priced traced trials (the breakdown&#39;s cost per case); judges, per output: each matched case&#39;s mean over all its outputs of their priced judge calls&#39; cost (an unpriced call adds nothing and is counted). Each is the mean over cases with its 80% bootstrap interval, summed over the arms; the total is cases × trials × that, the low count with the low cost and the high with the high, in millionths of a dollar. With &#x60;arms&#x3D;both&#x60; each end is the sum of the two runs&#39; 80% ends, wider than an 80% interval of the sum, so it errs high. Agent trials with an unpriced call (a call still pending on a machine is unpriced), trials completed &#x60;ok&#x60; with no trace, and unpriced judge calls are counted and scaled to the planned outputs. No cost (&#x60;reason&#x60; &#x60;mostly_unpriced&#x60;) when over half of a run&#39;s agent trials and judge calls are unpriced, or a run was traced with no case priced. The judge part only when traces can&#39;t be read: &#x60;no_traces&#x60; (no matched case of a run is traced yet; every completed agent trial of that run is counted as unpriced and missing its trace), &#x60;unavailable&#x60; (query did not answer in time, or reading them would pass a limit; nothing counted). No cost either (&#x60;unavailable&#x60;) if an arm&#39;s judge cost can&#39;t be formed: never taken as 0.  **Limits** as &#x60;getComparison&#x60;&#39;s, for one target: 422 &#x60;comparison_too_large&#x60; past its trial values (each run&#39;s completed outputs and the target&#39;s values only, a metric&#39;s own; &#x60;narrowWith&#x60; empty, nothing narrower to ask); 422 &#x60;unknown_scorer&#x60; when &#x60;scorer&#x60; is none of the runs&#39; or the project&#39;s pairwise scorers; 400 &#x60;bad_request&#x60; (with a &#x60;message&#x60; and the &#x60;scorers&#x60;&#39; IDs) when a name matches two scorers, since an estimate has one target; 503 &#x60;busy&#x60; while the pool is full.  **A metric&#39;s direction** (1.51.0) is the one &#x60;getComparison&#x60; gives it: &#x60;agent_error_rate&#x60; fixed at lower, then the project&#39;s declaration, then a clear guess from its name. A metric with no verdict has no limit to prove: one declared informational is 422 &#x60;metric_informational&#x60;, one with no declaration and no clear guess 422 &#x60;metric_direction_unset&#x60; (&#x60;setMetric&#x60; declares one), each with &#x60;metric&#x60;, told after &#x60;not_comparable&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | The pilot's baseline run.
        UUID candidate = UUID.randomUUID(); // UUID | The pilot's candidate run (one).
        BigDecimal limit = new BigDecimal(78); // BigDecimal | The limit, in the score's own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points.
        String scorer = "scorer_example"; // String | The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of `scorer` and `metric` (else 400).
        String metric = "metric_example"; // String | The target, a numeric metric of the runs' outputs, or `agent_error_rate`. Its direction is the one `getComparison` gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is `not_comparable`. With `over` or `under` (1.63.0), the target is that share of it instead.
        BigDecimal effect = new BigDecimal("0"); // BigDecimal | The assumed true mean difference, candidate minus baseline, in the score's units.
        BigDecimal power = new BigDecimal("0.8"); // BigDecimal | The share of runs of the planned size that should prove the limit.
        Long trials = 56L; // Long | Planned trials a case; the candidate run's `trials` when left out.
        Long cases = 56L; // Long | The size `smallestLimit.atCases` is given at; the dataset version's case count when left out.
        String arms = "both"; // String | `both`: both runs are planned (and costed) at `trials`. `candidate`: only the candidate is, the baseline kept as it was in the pilot (in CI, main's run is already paid for).
        BigDecimal gain = new BigDecimal(78); // BigDecimal | A range's second end (1.60.0), in the same units, above 0 (0 and below are 400 `bad_request`): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range's; see the operation.
        String over = "over_example"; // String | 1.63.0. With `metric`, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric's units (else 422 `invalid_threshold`): lower is better whatever the metric's direction, so an informational or unset metric isn't refused, and its estimate is `provable`. One of `over` and `under` at most, and never with `scorer` (else 400).
        String under = "under_example"; // String | 1.63.0. As `over`, for the share of cases whose values are below the threshold.
        try {
            ComparisonEstimate result = formyl.estimateComparison(baseline, candidate, limit, scorer, metric, effect, power, trials, cases, arms, gain, over, under);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling estimateComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| estimateComparisonRequest | [**APIestimateComparisonRequest**](DefaultApi.md#APIestimateComparisonRequest)|-|-|

### Return type

[**ComparisonEstimate**](ComparisonEstimate.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The estimate. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;), the scorer is neither run&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60; as sent), or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values (&#x60;ComparisonRefused&#x60;); or (1.51.0) the metric has no verdict to size, informational (&#x60;metric_informational&#x60;) or with its direction unset (&#x60;metric_direction_unset&#x60;), with &#x60;metric&#x60; (&#x60;MetricDirectionRefusal&#x60;); or (1.63.0) the &#x60;over&#x60; or &#x60;under&#x60; threshold isn&#39;t a finite number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;, a &#x60;ThresholdRefusal&#x60;). |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |

## estimateComparisonWithHttpInfo

> ApiResponse<ComparisonEstimate> estimateComparisonWithHttpInfo(estimateComparisonRequest)

How many cases would prove a quality limit, the smallest limit a size proves, and what the run would cost

Needs the &#x60;read&#x60; scope (1.49.0). From a pilot, a comparison of a baseline run and one candidate run of the same dataset version (else 422 &#x60;dataset_versions_differ&#x60;), for one target (&#x60;scorer&#x60;, a number or yes/no scorer, or &#x60;metric&#x60;, an output metric or &#x60;agent_error_rate&#x60;): how many cases a run needs for the quality-limit test to prove &#x60;limit&#x60;, the smallest limit a run of a given size would prove, and what the run would cost. Advice only: a verdict and the limit decision are unchanged by it. Computed when read, the same body for the same request while the runs don&#39;t change.  **The test sized** is the gate&#39;s: for a higher-is-better score with limit L, proven when the 95% interval of the mean difference has its low end above -L, with at least 10 cases; for lower-is-better, its high end below +L. Each case&#39;s difference is the target&#39;s exactly as &#x60;getComparison&#x60; forms it (candidate minus baseline, each side the mean of its usable trials). With an assumed true effect δ (&#x60;effect&#x60;) and a power P (&#x60;power&#x60;), the margin is m &#x3D; L + δ (higher-is-better) or L - δ (lower), and the cases needed N &#x3D; ceil(((z + z_P)·σ_T/m)²), at least 10, z &#x3D; 1.96 and z_P the normal quantile of P. The smallest limit at N cases is (z + z_P)·σ_T/√N - δ (+ δ when lower is better), floored at 0, null under 10 cases.  **A range** (&#x60;gain&#x60;, 1.60.0): proven when the interval lies inside [-L, +G] (higher-is-better) or [-G, +L] (lower), with at least 10 cases, so both ends at once. Its margins are m_L as above and m_G &#x3D; G - δ (higher-is-better) or G + δ (lower), and N is the smallest whole number of cases, at least 10, at which Φ(m_L·√N/σ_T - z) + Φ(m_G·√N/σ_T - z) - 1 reaches P. &#x60;effect_beyond_limit&#x60; when either margin is 0 or less, or too small to count; &#x60;smallestLimit&#x60; is null, since the two ends trade against each other.  **Cases and trials.** σ_T² &#x3D; B + W_b/T_b + W_c/T_c: B the variance between cases, W each side&#39;s variance between trials of one case (pooled over its cases with 2 or more usable trials), T the trials a case. The split needs 2 or more usable trials on each side in at least 10 cases; otherwise &#x60;repeats&#x60; is unavailable (&#x60;single_trial&#x60;) and σ_T is the pilot&#39;s spread at its own trials. With &#x60;arms&#x3D;both&#x60; both runs are planned at &#x60;trials&#x60;; with &#x60;arms&#x3D;candidate&#x60; only the candidate is, the baseline&#39;s trials as in the pilot. &#x60;repeats&#x60; lists the cases needed at 1 to 10 trials a case, each with its cost, and &#x60;repeatingStopsHelpingAt&#x60;: the first trial count past which one more trial cuts the cases needed by less than 10%.  **Ranges, never one number.** The pilot&#39;s standard deviation of the differences has an 80% percentile-bootstrap interval over cases (1,000 resamples, seeded &#x60;&lt;baseline run ID&gt;:&lt;candidate run ID&gt;:estimate:&lt;scorer ID or metric name&gt;&#x60;); σ_T is scaled by its ends, and every count, limit and cost is given at both (&#x60;low&#x60; from the low end). A low end of 0 (a sparse pilot) is floored at the spread one disagreeing case gives at the pilot&#39;s size (its largest distance from the median), so a zero spread never drives the answer to 10 cases or a limit of 0. The answer is &#x60;rough&#x60; exactly when &#x60;pilot.roughBecause&#x60; isn&#39;t empty: &#x60;few_cases&#x60; (under 30 pilot cases), &#x60;one_case_dominates&#x60; (&#x60;pilot.topCaseShare&#x60;, the largest single case&#39;s share of the differences&#39; squared deviations, is over 1/3; the approximation behind the cases needed can then miss either way, so plan for the high end). &#x60;pilot.estimate&#x60;, &#x60;low&#x60; and &#x60;high&#x60; are the target&#39;s mean difference and 95% interval, as &#x60;getComparison&#x60; gives them. &#x60;smallestLimit.atPilot&#x60; is at the pilot&#39;s own trials.  **The limit bound** (1.61.0). A target with a known range (a yes/no scorer, a number scorer with a scale, &#x60;agent_error_rate&#x60;) is judged on its verdict&#39;s &#x60;limitBound&#x60;, the limit bound, which allows for one more case at the worst value the range allows; the cases needed then add its cost B: the smallest N with (z + z_P)·σ_T/√N + B/N ≤ m (each margin less B/N for a range), B measured on the pilot&#39;s own differences resampled to the planned size (the median gap between the bound and the normal interval, times N; seeded &#x60;…:bound:&lt;r&gt;&#x60;), and &#x60;smallestLimit&#x60; adds B/N. &#x60;provable&#x60; is true. A target with no known range (an output metric, a number scorer with no scale) can&#39;t be proven, since its mean has no ceiling: &#x60;provable&#x60; is false, and &#x60;casesNeeded&#x60; is the cases for its 95% interval to fit the limit, which passes it gray (limits passed, not proven).  **Status** (a string; more values may come): &#x60;ok&#x60;; &#x60;not_comparable&#x60; (a label or pairwise scorer, or a target only one run has); &#x60;too_few_cases&#x60; (under 10 cases compared); &#x60;no_spread&#x60; (every case agreed, so no size can be said); &#x60;effect_beyond_limit&#x60; (m ≤ 0, or a margin so small no countable size proves it). &#x60;casesNeeded&#x60;, &#x60;smallestLimit&#x60;, &#x60;repeats&#x60; and &#x60;cost&#x60; come with &#x60;ok&#x60; only; &#x60;pilot&#x60; always.  **Cost,** from the pilot&#39;s realized costs, never a guessed price, for both runs (&#x60;arms&#x3D;both&#x60;, the same run twice when it is both) or the candidate&#39;s only. Agent, per output: each matched case&#39;s mean cost of its priced traced trials (the breakdown&#39;s cost per case); judges, per output: each matched case&#39;s mean over all its outputs of their priced judge calls&#39; cost (an unpriced call adds nothing and is counted). Each is the mean over cases with its 80% bootstrap interval, summed over the arms; the total is cases × trials × that, the low count with the low cost and the high with the high, in millionths of a dollar. With &#x60;arms&#x3D;both&#x60; each end is the sum of the two runs&#39; 80% ends, wider than an 80% interval of the sum, so it errs high. Agent trials with an unpriced call (a call still pending on a machine is unpriced), trials completed &#x60;ok&#x60; with no trace, and unpriced judge calls are counted and scaled to the planned outputs. No cost (&#x60;reason&#x60; &#x60;mostly_unpriced&#x60;) when over half of a run&#39;s agent trials and judge calls are unpriced, or a run was traced with no case priced. The judge part only when traces can&#39;t be read: &#x60;no_traces&#x60; (no matched case of a run is traced yet; every completed agent trial of that run is counted as unpriced and missing its trace), &#x60;unavailable&#x60; (query did not answer in time, or reading them would pass a limit; nothing counted). No cost either (&#x60;unavailable&#x60;) if an arm&#39;s judge cost can&#39;t be formed: never taken as 0.  **Limits** as &#x60;getComparison&#x60;&#39;s, for one target: 422 &#x60;comparison_too_large&#x60; past its trial values (each run&#39;s completed outputs and the target&#39;s values only, a metric&#39;s own; &#x60;narrowWith&#x60; empty, nothing narrower to ask); 422 &#x60;unknown_scorer&#x60; when &#x60;scorer&#x60; is none of the runs&#39; or the project&#39;s pairwise scorers; 400 &#x60;bad_request&#x60; (with a &#x60;message&#x60; and the &#x60;scorers&#x60;&#39; IDs) when a name matches two scorers, since an estimate has one target; 503 &#x60;busy&#x60; while the pool is full.  **A metric&#39;s direction** (1.51.0) is the one &#x60;getComparison&#x60; gives it: &#x60;agent_error_rate&#x60; fixed at lower, then the project&#39;s declaration, then a clear guess from its name. A metric with no verdict has no limit to prove: one declared informational is 422 &#x60;metric_informational&#x60;, one with no declaration and no clear guess 422 &#x60;metric_direction_unset&#x60; (&#x60;setMetric&#x60; declares one), each with &#x60;metric&#x60;, told after &#x60;not_comparable&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | The pilot's baseline run.
        UUID candidate = UUID.randomUUID(); // UUID | The pilot's candidate run (one).
        BigDecimal limit = new BigDecimal(78); // BigDecimal | The limit, in the score's own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points.
        String scorer = "scorer_example"; // String | The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of `scorer` and `metric` (else 400).
        String metric = "metric_example"; // String | The target, a numeric metric of the runs' outputs, or `agent_error_rate`. Its direction is the one `getComparison` gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is `not_comparable`. With `over` or `under` (1.63.0), the target is that share of it instead.
        BigDecimal effect = new BigDecimal("0"); // BigDecimal | The assumed true mean difference, candidate minus baseline, in the score's units.
        BigDecimal power = new BigDecimal("0.8"); // BigDecimal | The share of runs of the planned size that should prove the limit.
        Long trials = 56L; // Long | Planned trials a case; the candidate run's `trials` when left out.
        Long cases = 56L; // Long | The size `smallestLimit.atCases` is given at; the dataset version's case count when left out.
        String arms = "both"; // String | `both`: both runs are planned (and costed) at `trials`. `candidate`: only the candidate is, the baseline kept as it was in the pilot (in CI, main's run is already paid for).
        BigDecimal gain = new BigDecimal(78); // BigDecimal | A range's second end (1.60.0), in the same units, above 0 (0 and below are 400 `bad_request`): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range's; see the operation.
        String over = "over_example"; // String | 1.63.0. With `metric`, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric's units (else 422 `invalid_threshold`): lower is better whatever the metric's direction, so an informational or unset metric isn't refused, and its estimate is `provable`. One of `over` and `under` at most, and never with `scorer` (else 400).
        String under = "under_example"; // String | 1.63.0. As `over`, for the share of cases whose values are below the threshold.
        try {
            ApiResponse<ComparisonEstimate> response = formyl.estimateComparisonWithHttpInfo(baseline, candidate, limit, scorer, metric, effect, power, trials, cases, arms, gain, over, under);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling estimateComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| estimateComparisonRequest | [**APIestimateComparisonRequest**](DefaultApi.md#APIestimateComparisonRequest)|-|-|

### Return type

ApiResponse<[**ComparisonEstimate**](ComparisonEstimate.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The estimate. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;), the scorer is neither run&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60; as sent), or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values (&#x60;ComparisonRefused&#x60;); or (1.51.0) the metric has no verdict to size, informational (&#x60;metric_informational&#x60;) or with its direction unset (&#x60;metric_direction_unset&#x60;), with &#x60;metric&#x60; (&#x60;MetricDirectionRefusal&#x60;); or (1.63.0) the &#x60;over&#x60; or &#x60;under&#x60; threshold isn&#39;t a finite number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;, a &#x60;ThresholdRefusal&#x60;). |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |


<a id="APIestimateComparisonRequest"></a>
## APIestimateComparisonRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **baseline** | **UUID** | The pilot&#39;s baseline run. | |
| **candidate** | **UUID** | The pilot&#39;s candidate run (one). | |
| **limit** | **BigDecimal** | The limit, in the score&#39;s own units (≥ 0): the loss tolerated (higher-is-better) or the increase (lower). A yes/no scorer is 0 to 1, so 0.02 is 2 points. | |
| **scorer** | **String** | The target, a scorer of the runs by ID or name (a name of two scorers is a 400: name one by ID). Exactly one of &#x60;scorer&#x60; and &#x60;metric&#x60; (else 400). | [optional] |
| **metric** | **String** | The target, a numeric metric of the runs&#39; outputs, or &#x60;agent_error_rate&#x60;. Its direction is the one &#x60;getComparison&#x60; gives it; an informational or unset one is 422 (1.51.0). A metric only one run carries, or neither, is &#x60;not_comparable&#x60;. With &#x60;over&#x60; or &#x60;under&#x60; (1.63.0), the target is that share of it instead. | [optional] |
| **effect** | **BigDecimal** | The assumed true mean difference, candidate minus baseline, in the score&#39;s units. | [optional] [default to 0] |
| **power** | **BigDecimal** | The share of runs of the planned size that should prove the limit. | [optional] [default to 0.8] |
| **trials** | **Long** | Planned trials a case; the candidate run&#39;s &#x60;trials&#x60; when left out. | [optional] |
| **cases** | **Long** | The size &#x60;smallestLimit.atCases&#x60; is given at; the dataset version&#39;s case count when left out. | [optional] |
| **arms** | **String** | &#x60;both&#x60;: both runs are planned (and costed) at &#x60;trials&#x60;. &#x60;candidate&#x60;: only the candidate is, the baseline kept as it was in the pilot (in CI, main&#39;s run is already paid for). | [optional] [default to both] [enum: both, candidate] |
| **gain** | **BigDecimal** | A range&#39;s second end (1.60.0), in the same units, above 0 (0 and below are 400 &#x60;bad_request&#x60;): the gain tolerated (higher-is-better) or the decrease (lower). With it the cases needed are a range&#39;s; see the operation. | [optional] |
| **over** | **String** | 1.63.0. With &#x60;metric&#x60;, the target is the share of cases whose values are above this threshold, a finite decimal number in the metric&#39;s units (else 422 &#x60;invalid_threshold&#x60;): lower is better whatever the metric&#39;s direction, so an informational or unset metric isn&#39;t refused, and its estimate is &#x60;provable&#x60;. One of &#x60;over&#x60; and &#x60;under&#x60; at most, and never with &#x60;scorer&#x60; (else 400). | [optional] |
| **under** | **String** | 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold. | [optional] |



## finishRun

> Run finishRun(finishRunRequest)

Finish a run, finished or failed

Needs the &#x60;write&#x60; scope. Sets the run&#39;s status and &#x60;finishedAt&#x60;. Sent again with the same status it changes nothing; a failed run that was resumed can be finished again. Outputs can still be completed after.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        FinishRunRequest finishRunRequest = new FinishRunRequest(); // FinishRunRequest | 
        try {
            Run result = formyl.finishRun(runId, finishRunRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling finishRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| finishRunRequest | [**APIfinishRunRequest**](DefaultApi.md#APIfinishRunRequest)|-|-|

### Return type

[**Run**](Run.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The run. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## finishRunWithHttpInfo

> ApiResponse<Run> finishRunWithHttpInfo(finishRunRequest)

Finish a run, finished or failed

Needs the &#x60;write&#x60; scope. Sets the run&#39;s status and &#x60;finishedAt&#x60;. Sent again with the same status it changes nothing; a failed run that was resumed can be finished again. Outputs can still be completed after.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        FinishRunRequest finishRunRequest = new FinishRunRequest(); // FinishRunRequest | 
        try {
            ApiResponse<Run> response = formyl.finishRunWithHttpInfo(runId, finishRunRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling finishRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| finishRunRequest | [**APIfinishRunRequest**](DefaultApi.md#APIfinishRunRequest)|-|-|

### Return type

ApiResponse<[**Run**](Run.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The run. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIfinishRunRequest"></a>
## APIfinishRunRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **finishRunRequest** | [**FinishRunRequest**](FinishRunRequest.md) |  | |



## getCaseComparison

> CaseComparisonPage getCaseComparison(getCaseComparisonRequest)

One scorer&#39;s cases in a baseline and a candidate run, by how much they changed

Needs the &#x60;read&#x60; scope. For a scorer both runs are scored by (&#x60;scorer&#x60;, its ID or name; 422 &#x60;unknown_scorer&#x60; when neither run has it, &#x60;scorer_not_compared&#x60; when only one has), each case of either run: its score in each run (the mean of its usable trials; null for a label scorer or with none usable), each completed trial&#39;s status, outcome, the agent&#39;s error and the scorer&#39;s scores (value, reason, error), and &#x60;change&#x60;, candidate minus baseline (null unless both runs have a score). &#x60;order&#x3D;change&#x60; (the default) lists the cases that changed most first (by size, then drops before rises, then case key), and those without a change after, by key; &#x60;order&#x3D;key&#x60; by case key. A page holds at most &#x60;limit&#x60; cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. 422 &#x60;dataset_versions_differ&#x60; as for &#x60;getComparison&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | 
        UUID candidate = UUID.randomUUID(); // UUID | 
        String scorer = "scorer_example"; // String | A scorer both runs are scored by, by ID or name.
        String order = "change"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            CaseComparisonPage result = formyl.getCaseComparison(baseline, candidate, scorer, order, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getCaseComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getCaseComparisonRequest | [**APIgetCaseComparisonRequest**](DefaultApi.md#APIgetCaseComparisonRequest)|-|-|

### Return type

[**CaseComparisonPage**](CaseComparisonPage.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;), the scorer is neither run&#39;s (&#x60;unknown_scorer&#x60;) or only one&#39;s (&#x60;scorer_not_compared&#x60;), with &#x60;scorers&#x60; as sent; or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values (each run&#39;s completed outputs, and this scorer&#39;s scores of them). |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |

## getCaseComparisonWithHttpInfo

> ApiResponse<CaseComparisonPage> getCaseComparisonWithHttpInfo(getCaseComparisonRequest)

One scorer&#39;s cases in a baseline and a candidate run, by how much they changed

Needs the &#x60;read&#x60; scope. For a scorer both runs are scored by (&#x60;scorer&#x60;, its ID or name; 422 &#x60;unknown_scorer&#x60; when neither run has it, &#x60;scorer_not_compared&#x60; when only one has), each case of either run: its score in each run (the mean of its usable trials; null for a label scorer or with none usable), each completed trial&#39;s status, outcome, the agent&#39;s error and the scorer&#39;s scores (value, reason, error), and &#x60;change&#x60;, candidate minus baseline (null unless both runs have a score). &#x60;order&#x3D;change&#x60; (the default) lists the cases that changed most first (by size, then drops before rises, then case key), and those without a change after, by key; &#x60;order&#x3D;key&#x60; by case key. A page holds at most &#x60;limit&#x60; cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. 422 &#x60;dataset_versions_differ&#x60; as for &#x60;getComparison&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | 
        UUID candidate = UUID.randomUUID(); // UUID | 
        String scorer = "scorer_example"; // String | A scorer both runs are scored by, by ID or name.
        String order = "change"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<CaseComparisonPage> response = formyl.getCaseComparisonWithHttpInfo(baseline, candidate, scorer, order, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getCaseComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getCaseComparisonRequest | [**APIgetCaseComparisonRequest**](DefaultApi.md#APIgetCaseComparisonRequest)|-|-|

### Return type

ApiResponse<[**CaseComparisonPage**](CaseComparisonPage.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;), the scorer is neither run&#39;s (&#x60;unknown_scorer&#x60;) or only one&#39;s (&#x60;scorer_not_compared&#x60;), with &#x60;scorers&#x60; as sent; or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values (each run&#39;s completed outputs, and this scorer&#39;s scores of them). |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |


<a id="APIgetCaseComparisonRequest"></a>
## APIgetCaseComparisonRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **baseline** | **UUID** |  | |
| **candidate** | **UUID** |  | |
| **scorer** | **String** | A scorer both runs are scored by, by ID or name. | |
| **order** | **String** |  | [optional] [default to change] [enum: change, key] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## getComparison

> Comparison getComparison(getComparisonRequest)

Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric

Needs the &#x60;read&#x60; scope. Compares a baseline run with 1 to 5 candidate runs of the same dataset version (else 422 &#x60;dataset_versions_differ&#x60;), matched by case key, and computes every verdict when read: nothing is stored, and the same request answers the same body, byte for byte, while the runs don&#39;t change (each bootstrap is seeded &#x60;&lt;baseline run ID&gt;:&lt;candidate run ID&gt;:&lt;scorer ID or metric name&gt;&#x60;, and each limit bound, 1.61.0, that seed followed by &#x60;:limit&#x60;).  **Cases.** A case is in a run when the run has a completed output of it. Cases in both runs are matched; the others are counted (&#x60;onlyBaseline&#x60;, &#x60;onlyCandidate&#x60;) and never compared. A run that is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version, is &#x60;unfinished&#x60;: it is compared over the cases it has, and flagged.  **Per scorer** (each of either run&#39;s scorers, by name; with &#x60;scorer&#x3D;&#x60;, those only): a number or yes/no scorer (yes as 1, no as 0) both runs are scored by gets a &#x60;verdict&#x60; over its matched cases, each case&#39;s score the mean of its usable trials, the differences candidate minus baseline; a label scorer gets &#x60;labels&#x60;, each label&#39;s count in each run, and no verdict; a scorer of one run only is listed with &#x60;presentIn&#x60; naming that run and &#x60;verdict&#x60; null (not compared, never a difference). Every verdict is judged on its own: &#x60;better&#x60; or &#x60;worse&#x60; when the 95% paired-bootstrap interval of the mean difference (10,000 resamples) excludes zero and the sign test over the cases that changed agrees at 5%; &#x60;within_noise&#x60; otherwise (1.54.0: &#x60;noiseBecause&#x60; says whether the interval or the sign test held it back, or both); &#x60;too_few&#x60; below 10 matched cases. The interval and the counts always come with it.  **Counted, never silent:** &#x60;missing&#x60; and &#x60;errored&#x60; count trials of the matched cases, both runs together: a trial completed &#x60;ok&#x60; with no score from the scorer is missing; one whose scores are errors (a check that could not run) is errored; a trial whose agent failed (output &#x60;error&#x60;) is neither, and is counted in the candidate&#39;s &#x60;agentErrors&#x60;. A case with no usable trial in one run or the other is left out of that scorer&#39;s verdict (its &#x60;n&#x60; counts the cases compared).  **Metrics:** first the built-in &#x60;agent_error_rate&#x60; (&#x60;builtIn&#x60; true): per matched case, the share of its trials whose agent failed, lower is better, so a candidate that crashes more is &#x60;worse&#x60; even where its scorers leave the failed outputs out; the name is reserved, and an output metric called &#x60;agent_error_rate&#x60; is ignored. Then each numeric metric of the runs&#39; outputs completed &#x60;ok&#x60; (none with &#x60;metrics&#x3D;none&#x60;), judged the same way. A metric&#39;s direction (1.51.0) is decided in this order, and &#x60;directionSource&#x60; says which: &#x60;agent_error_rate&#x60; is fixed at lower (&#x60;fixed&#x60;); else the project&#39;s declaration (&#x60;declared&#x60;, &#x60;setMetric&#x60;); else a guess from the whole words of its name, made only when the name is clear (&#x60;name&#x60;); else none (&#x60;unset&#x60;). The words are split at anything not a letter or digit and at camelCase (&#x60;TTFTms&#x60; as ttft, ms), with &#x60;/&#x60; read as &#x60;per&#x60;. A word &#x60;error&#x60;, &#x60;errors&#x60;, &#x60;fail&#x60;, &#x60;fails&#x60;, &#x60;failed&#x60;, &#x60;failure&#x60;, &#x60;failures&#x60;, &#x60;wasted&#x60;, &#x60;miss&#x60;, &#x60;missed&#x60;, &#x60;misses&#x60;, &#x60;drop&#x60;, &#x60;dropped&#x60;, &#x60;drops&#x60;, &#x60;loss&#x60;, &#x60;reject&#x60;, &#x60;rejected&#x60;, &#x60;rejects&#x60;, &#x60;timeout&#x60;, &#x60;timeouts&#x60;, &#x60;retry&#x60; or &#x60;retries&#x60; is unclear and blocks a guess (&#x60;error_rate&#x60;, &#x60;timeout_ms&#x60;, &#x60;prefetch_wasted&#x60;). Otherwise, with &#x60;per&#x60;, the name is a rate, higher-is-better (&#x60;tokens_per_second&#x60;, &#x60;tokens/s&#x60;), unless &#x60;cost&#x60;, &#x60;duration&#x60;, &#x60;latency&#x60;, &#x60;ms&#x60; or &#x60;ttft&#x60; comes before &#x60;per&#x60; (&#x60;cost_per_token&#x60;: lower-is-better). Otherwise a word &#x60;accuracy&#x60;, &#x60;score&#x60;, &#x60;pass&#x60;, &#x60;success&#x60;, &#x60;throughput&#x60;, &#x60;rate&#x60;, &#x60;rps&#x60; or &#x60;qps&#x60; makes it higher-is-better, and a word &#x60;cost&#x60;, &#x60;duration&#x60;, &#x60;latency&#x60;, &#x60;ms&#x60;, &#x60;ttft&#x60;, &#x60;tokens&#x60; or &#x60;token&#x60; lower-is-better (&#x60;p95_latency_ms&#x60;); a name with both, or with neither (&#x60;items&#x60;), has no guess. A declared &#x60;informational&#x60; metric, or an &#x60;unset&#x60; one, gets no verdict (&#x60;verdict&#x60; null) and its numbers in &#x60;difference&#x60;, from the same seeded computation; its &#x60;direction&#x60; is the name&#39;s guess, else &#x60;higher_is_better&#x60;. A direction changes a verdict&#39;s label only, never its numbers. A number scorer is always higher-is-better.  **Pairwise** (1.18.0): each candidate&#39;s &#x60;pairwise&#x60; lists every pairwise scorer of the project (value type &#x60;preference&#x60;; an archived one only when it has a pairing of these runs), by name then ID. A pairing is of exactly this baseline and this candidate (one of the runs the other way round is another comparison&#39;s). Its pairs are trial t of the baseline with trial t of the candidate where both outputs are &#x60;ok&#x60;; a judge judges each pair in both orders (once with the baseline&#39;s output first, once with the candidate&#39;s), once per judge trial, and a person once. A pair&#39;s outcome for the candidate is a win or a loss when both orders agree, else a tie (win 1, tie 0, loss -1; the mean over its judge trials); a case&#39;s is the mean of its pairs&#39;, so each case counts once whatever its trials. &#x60;verdict&#x60; is over those per-case outcomes, judged as a scorer&#39;s (seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:&lt;scorer ID&gt;&#x60;), and &#x60;winRate&#x60; is its mean and interval rescaled to (x + 1) / 2: 0.5 is no preference. &#x60;counts&#x60;: the pairs (&#x60;pairs&#x60;), those with an outcome (&#x60;judged&#x60;), those whose judgements are all in with none giving one (&#x60;errored&#x60;), and the cases that give no pair (&#x60;notJudged&#x60;: in one run only, or with no trial &#x60;ok&#x60; in both). &#x60;state&#x60; is &#x60;not_judged&#x60; while there is no pairing (&#x60;pairingId&#x60;, &#x60;verdict&#x60; and &#x60;winRate&#x60; null; &#x60;counts&#x60; the pairs a pairing would judge), &#x60;judging&#x60; while a pair waits for a judgement or either run is still running, and &#x60;judged&#x60; after. Each preference read counts as a trial value.  **Breakdown** (1.9.0): cost and time from the traces linked to the runs&#39; outputs completed &#x60;ok&#x60;, over the matched cases both runs traced (&#x60;cases&#x60;), with the same paired treatment as a metric, every one lower-is-better: &#x60;costPerCase&#x60; (a case&#39;s traced trials&#39; mean cost, in millionths of a dollar; a trace with an unpriced call is left out of cost, counted in &#x60;unpriced&#x60;), &#x60;durationPerCase&#x60; (their mean duration, first start to last end, in µs), and per model both runs called its calls&#39; &#x60;cost&#x60; and &#x60;duration&#x60; per traced trial, per tool both called its &#x60;duration&#x60; per traced trial, with each run&#39;s totals; the 20 models and 20 tools with the most calls, the rest counted in &#x60;omitted&#x60;. Each verdict is seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:trace:costPerCase&#x60;, &#x60;…:model:[\&quot;&lt;provider&gt;\&quot;,\&quot;&lt;model&gt;\&quot;]:cost&#x60;, &#x60;…:tool:\&quot;&lt;tool&gt;\&quot;:duration&#x60; and the like (the names as JSON, so no two share a seed). &#x60;breakdown&#x60; is null, and &#x60;breakdownReason&#x60; says why, when no matched case is traced in both runs (&#x60;no_traces&#x60;: links are resolved when a run finishes and 5 minutes and an hour after), when query did not answer, or not within 20 seconds (&#x60;unavailable&#x60;), when it was still reading more than 5 seconds after the runs&#39; own reads were done (&#x60;slow&#x60;), when it would take the comparison past its limits (&#x60;too_large&#x60;), or while the pool is full (&#x60;busy&#x60;). A comparison is never refused or failed for its breakdown, nor held up more than 5 seconds by it.  **Order** (1.55.0): a run pair is two runs made together, the baseline&#39;s version of the agent and the candidate&#39;s run case by case on one dataset version, the case&#39;s order alternating under the rule &#x60;alternate-v1&#x60; (the dataset version&#39;s case keys sorted by &#x60;sha256(seed + \&quot;\\n\&quot; + key)&#x60;, the even places baseline first, the odd candidate first). Each run records &#x60;formyl.pairing&#x60; in its metadata (&#x60;id&#x60;, &#x60;role&#x60;, &#x60;rule&#x60;, &#x60;seed&#x60;). When the baseline and a candidate are the two roles of one pair, &#x60;orderControlled&#x60; is true, and each scorer and metric with per-case differences gets &#x60;orderEffect&#x60;: the mean difference over the cases where the candidate ran second, minus the same where it ran first, with a 95% bootstrap interval resampling cases within each order (10,000 resamples, seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:&lt;scorer ID or metric name&gt;:order&#x60;), and the usable cases of each order. It is null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts (left out then, never the comparison refused for it). A run pair&#39;s order effects count toward the case verdicts before the breakdown, so a pair loses its breakdown sooner. The verdict is over both orders, and never reads it.  **Totals** (1.56.0): a metric declared a ratio (&#x60;setMetric&#x60;&#39;s &#x60;ratio&#x60;) is a rate of two output metrics, and a rate is not the mean of each case&#39;s rate: the verdict above is that mean, which weighs a case with one request as much as one with a thousand. &#x60;pooled&#x60; is the other reading, each run&#39;s total, the sum of the numerator over the sum of the denominator (so a big case weighs more), with the candidate&#39;s &#x60;change&#x60; (its total over the baseline&#39;s, less 1) and &#x60;difference&#x60; (its total less the baseline&#39;s), each with a 95% interval from a paired bootstrap over the cases (10,000 resamples, each drawing cases with replacement and the same case for both runs, seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:pooled:&lt;metric name&gt;&#x60;). A case&#39;s parts are the means over its usable trials: those completed &#x60;ok&#x60; that carry both parts, with a denominator that isn&#39;t negative. A case is used when both runs have a usable trial of it (&#x60;cases&#x60;); the trials of the matched cases that aren&#39;t usable are counted in &#x60;leftOut&#x60;, both runs together. A total never gets a verdict: &#x60;pooled&#x60; has numbers, never a &#x60;kind&#x60;, and nothing reads it to decide one. A run&#39;s total is null when its denominators sum to 0. &#x60;effectiveCases&#x60; is the number of equal-denominator cases that would give the same spread, the smaller of the two runs&#39;. A total, an interval or &#x60;effectiveCases&#x60; that is missing is null, and &#x60;reason&#x60; says why: &#x60;no_cases&#x60; (no case used), &#x60;no_denominator&#x60; (a run&#39;s denominators sum to 0), &#x60;too_few&#x60; (under 10 cases), &#x60;few_denominators&#x60; (a resample left a quantity with a value undefined: a run&#39;s Σd of 0, or for &#x60;change&#x60; a baseline total of 0, as with a rare numerator), or &#x60;too_large&#x60; (past the comparison&#39;s case-verdict limit, or values too large to total; the counts stay, the totals are null): the totals themselves never refuse a comparison. Where neither run&#39;s outputs carry the ratio&#39;s own name but each carries at least one of its parts, the metric still has its row and verdict, from each trial&#39;s own rate (a trial with a denominator of 0 or less has none); that row counts toward the 50 metrics and its verdict toward the case verdicts limit, and a declared ratio whose row isn&#39;t derived counts for nothing. Every other metric has &#x60;pooled&#x60; null. Each ratio row&#39;s totals count toward the case verdicts limit as they are made, its matched cases before they are read, and again, twice their cases, after the verdicts and the order effects and before the breakdown: past it every total is &#x60;too_large&#x60;, with its &#x60;cases&#x60; and &#x60;leftOut&#x60;.  **Groups** (1.56.0): &#x60;groupBy&#x3D;&lt;key&gt;&#x60; splits each candidate&#39;s matched cases by the value each holds of that key in the dataset version&#39;s case metadata (&#x60;groupEdges&#x3D;a,b,…&#x60; bins a numeric key: a bin holds [low, high), and a bin no case falls in is not shown). &#x60;groups&#x60; lists them, each with its &#x60;cases&#x60; and, per metric both runs carry and per declared ratio (never &#x60;agent_error_rate&#x60;), a &#x60;GroupMetric&#x60;: a plain metric is each run&#39;s mean of its case means and the mean paired change (candidate less baseline), with &#x60;difference&#x60; null; a ratio is the totals as &#x60;pooled&#x60; has them, with each part&#39;s &#x60;share&#x60; of the whole comparison&#39;s sum (null when the whole&#39;s sum is 0 or not finite). A group never gets a verdict: a group is too small, and there are too many of them, for a verdict to mean what it does for the whole. Its interval is widened: the level is 1 − 0.05 / k, with k every group shown, &#x60;(not set)&#x60; and the small ones too, so the groups together hold about the 95% of one interval (&#x60;level&#x60; says it); a group&#39;s metric under 10 cases has its values and no interval (&#x60;reason&#x60; &#x60;too_few&#x60;, &#x60;level&#x60; null), and values too large to total are &#x60;too_large&#x60;. A value that is a string, a finite number or a boolean is set; anything else, and no key, is &#x60;(not set)&#x60;, the last group. Groups are in value order (booleans, then numbers ascending, then strings by code units). A numeric key without &#x60;groupEdges&#x60; groups by value with 8 or fewer distinct values, else in thirds. Empty groups aren&#39;t shown. The groups are decided once over the version&#39;s values, so every candidate shares labels and bins; a candidate whose matched cases never set the key has one &#x60;(not set)&#x60; group. At most 8 groups of values: more is 422 &#x60;too_many_groups&#x60;; a key no case of the version sets is 422 &#x60;unknown_group_key&#x60; (&#x60;groupBy&#x60; works on any key, listed in &#x60;groupable&#x60; or not); &#x60;groupEdges&#x60; that aren&#39;t numbers in increasing order (an edge over 32 characters isn&#39;t, 1.63.1), or on a key that isn&#39;t numeric, 400. Without &#x60;groupBy&#x60;, &#x60;groups&#x60; and &#x60;groupsReason&#x60; are null. The groups count toward the case verdicts limit as each metric is added (twice the matched cases for a ratio, a plain metric&#39;s cases), and their intervals again last, after the breakdown: past it every candidate answers &#x60;groups&#x60; null and &#x60;groupsReason&#x60; &#x60;too_large&#x60;, never a refused comparison. Their count starts from the verdicts&#39; and the totals&#39; so far, so when the totals go &#x60;too_large&#x60; early, the groups go &#x60;too_large&#x60; too.  **Flags** (1.57.0): each run, the baseline and every candidate, answers &#x60;flags&#x60;, what its completed outputs&#39; own times (&#x60;startedAt&#x60;, &#x60;finishedAt&#x60;, the client&#39;s clock) say about how it ran; see &#x60;RunFlag&#x60;. Computed with one aggregate a run when the comparison is read; they never change a verdict, and no trial is dropped for them. &#x60;flags&#x60; is absent when they couldn&#39;t be computed in time (the runs of a comparison share 4 seconds for them), or when the run has more than 150,000 completed outputs; the comparison itself never fails or waits longer for them.  **Speed,** measured on api&#39;s half a CPU and 1 GiB: each run is read with one query, and the verdicts run on a pool of threads (one on half a CPU), off the request path, the comparison with the least work left first (but one waiting over 10 s before all; one with verdicts still waiting for a thread 50 s after it began is 503 &#x60;busy&#x60;). Two runs of 1,000 cases × 3 trials with 5 scorers and a metric answer in about 0.5 s, also while a large one runs; two runs of 50,000 cases, likewise, take about 30 s (a verdict is about 2.4 s at that size). A verdict&#39;s time grows with its matched cases, one per scorer and metric per candidate. Each run&#39;s flags are one more query beside the reads, made once for the same outputs: a repeat read answers them from memory. It was measured only on a development machine (under a second at 150,000 outputs); what is bound is its 4 second budget and the 150,000 outputs past which it isn&#39;t run, and a run whose read timed out isn&#39;t tried again for a minute.  **Limits,** each 422 naming it in &#x60;limit&#x60; (with &#x60;size&#x60;, what was asked, and &#x60;narrowWith&#x60;, the ways to ask for less): 5 candidates (&#x60;too_many_candidates&#x60;); 2,200,000 trial values read (each run&#39;s completed outputs, its scores, a judge&#39;s every one, and its metric values; &#x60;comparison_too_large&#x60;, &#x60;unit&#x60; &#x60;trial_values&#x60;); 400,000 case verdicts (matched cases summed over every verdict; &#x60;comparison_too_large&#x60;, &#x60;unit&#x60; &#x60;case_verdicts&#x60;, whose &#x60;size&#x60; is the count when the limit was passed, so at least that many); 50 metrics, &#x60;agent_error_rate&#x60; and derived ratio rows included, a declared ratio whose row isn&#39;t derived not counted (&#x60;too_many_metrics&#x60;). To get under a limit, compare fewer candidates at a time, name only the scorers wanted (&#x60;scorer&#x3D;&#x60;), or leave out the outputs&#39; metrics (&#x60;metrics&#x3D;none&#x60;); each shrinks what is read. While other comparisons fill the pool the answer is 503 &#x60;busy&#x60; with Retry-After.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | The baseline run.
        List<UUID> candidate = Arrays.asList(); // List<UUID> | The candidate runs, each compared with the baseline (`candidate=<id>&candidate=<id>`).
        List<String> scorer = Arrays.asList(); // List<String> | Only these scorers (each an ID or a name of one of the runs' scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 `unknown_scorer`), and only their scores (and pairings) are read. All of them when left out.
        String metrics = "all"; // String | `none` leaves out the outputs' metrics, and doesn't read them; the built-in `agent_error_rate` stays.
        String groupBy = "groupBy_example"; // String | A key of the cases' metadata to split each candidate's matched cases by (`groups`, 1.56.0). Any key works, listed in `groupable` or not; 422 `unknown_group_key` when no case of the version sets it, and `too_many_groups` over 8 groups of values.
        String groupEdges = "groupEdges_example"; // String | With `groupBy` on a numeric key, comma-separated edges in increasing order (`11,21`), at most 7, to bin it (1.56.0): the bins are `< 11`, `11 to < 21` and `≥ 21`. Edges asked for win over the key's own values. 400 on any other key or on edges that aren't numbers of at most 32 characters (1.63.1) in increasing order, and 400 `bad_request` without `groupBy`; 422 `too_many_groups` over 7 edges.
        String level = "level_example"; // String | 1.62.0. The confidence every scorer's and metric's verdict and limit bound is computed at, written `0.` and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 `bad_request`. A sequential run's looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict's interval is at `level` and its sign test at 1 − `level`. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (`too_many_values`). The breakdown, order effects, totals and groups keep their own levels.
        List<String> over = Arrays.asList(); // List<String> | 1.63.0. A share past a threshold to compare, `<metric>:<threshold>` (`over=latency_ms:5000`): the share of cases whose values are above the threshold, in the metric's own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 `invalid_threshold`), and no colon or an empty metric 400. Repeatable; with `under`, at most 8 distinct shares (else 422 `too_many_shares`); a share asked twice (`5000`, `5e3`) is answered once. 400 with `metrics=none`. Each candidate then has `shares`.
        List<String> under = Arrays.asList(); // List<String> | 1.63.0. As `over`, for the share of cases whose values are below the threshold (a throughput, where lower values are bad).
        try {
            Comparison result = formyl.getComparison(baseline, candidate, scorer, metrics, groupBy, groupEdges, level, over, under);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getComparisonRequest | [**APIgetComparisonRequest**](DefaultApi.md#APIgetComparisonRequest)|-|-|

### Return type

[**Comparison**](Comparison.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The comparison, a candidate at a time, in the order asked. |  * Formyl-Signature - 1.64.0. Present when the api signs its comparisons: formyl&#39;s signature over the body exactly as sent, the runs, the request and when it was served. A client recording a decision keeps it with the body&#39;s text (createDecision&#39;s &#x60;comparison.signature&#x60;), and createDecision checks it. Absent otherwise. <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;, with the candidates that differ); a &#x60;scorer&#x60; is none of the runs&#39; (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60;); or the comparison is over a limit (&#x60;too_many_candidates&#x60;, &#x60;comparison_too_large&#x60;, &#x60;too_many_metrics&#x60;), named in &#x60;limit&#x60;, with &#x60;narrowWith&#x60;; or (1.56.0) &#x60;groupBy&#x60; names no key any case sets (&#x60;unknown_group_key&#x60;, with &#x60;groupBy&#x60;) or makes over 8 groups (&#x60;too_many_groups&#x60;, with &#x60;limit&#x60;), a &#x60;GroupRefusal&#x60;; or (1.63.0) an &#x60;over&#x60; or &#x60;under&#x60; threshold isn&#39;t a finite number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;) or over 8 shares are asked (&#x60;too_many_shares&#x60;, with &#x60;limit&#x60;), a &#x60;ShareRefusal&#x60;. |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |

## getComparisonWithHttpInfo

> ApiResponse<Comparison> getComparisonWithHttpInfo(getComparisonRequest)

Whether each candidate run is better, worse or within noise of the baseline, per scorer and metric

Needs the &#x60;read&#x60; scope. Compares a baseline run with 1 to 5 candidate runs of the same dataset version (else 422 &#x60;dataset_versions_differ&#x60;), matched by case key, and computes every verdict when read: nothing is stored, and the same request answers the same body, byte for byte, while the runs don&#39;t change (each bootstrap is seeded &#x60;&lt;baseline run ID&gt;:&lt;candidate run ID&gt;:&lt;scorer ID or metric name&gt;&#x60;, and each limit bound, 1.61.0, that seed followed by &#x60;:limit&#x60;).  **Cases.** A case is in a run when the run has a completed output of it. Cases in both runs are matched; the others are counted (&#x60;onlyBaseline&#x60;, &#x60;onlyCandidate&#x60;) and never compared. A run that is not &#x60;finished&#x60;, or lacks a completed output of some case and trial of its version, is &#x60;unfinished&#x60;: it is compared over the cases it has, and flagged.  **Per scorer** (each of either run&#39;s scorers, by name; with &#x60;scorer&#x3D;&#x60;, those only): a number or yes/no scorer (yes as 1, no as 0) both runs are scored by gets a &#x60;verdict&#x60; over its matched cases, each case&#39;s score the mean of its usable trials, the differences candidate minus baseline; a label scorer gets &#x60;labels&#x60;, each label&#39;s count in each run, and no verdict; a scorer of one run only is listed with &#x60;presentIn&#x60; naming that run and &#x60;verdict&#x60; null (not compared, never a difference). Every verdict is judged on its own: &#x60;better&#x60; or &#x60;worse&#x60; when the 95% paired-bootstrap interval of the mean difference (10,000 resamples) excludes zero and the sign test over the cases that changed agrees at 5%; &#x60;within_noise&#x60; otherwise (1.54.0: &#x60;noiseBecause&#x60; says whether the interval or the sign test held it back, or both); &#x60;too_few&#x60; below 10 matched cases. The interval and the counts always come with it.  **Counted, never silent:** &#x60;missing&#x60; and &#x60;errored&#x60; count trials of the matched cases, both runs together: a trial completed &#x60;ok&#x60; with no score from the scorer is missing; one whose scores are errors (a check that could not run) is errored; a trial whose agent failed (output &#x60;error&#x60;) is neither, and is counted in the candidate&#39;s &#x60;agentErrors&#x60;. A case with no usable trial in one run or the other is left out of that scorer&#39;s verdict (its &#x60;n&#x60; counts the cases compared).  **Metrics:** first the built-in &#x60;agent_error_rate&#x60; (&#x60;builtIn&#x60; true): per matched case, the share of its trials whose agent failed, lower is better, so a candidate that crashes more is &#x60;worse&#x60; even where its scorers leave the failed outputs out; the name is reserved, and an output metric called &#x60;agent_error_rate&#x60; is ignored. Then each numeric metric of the runs&#39; outputs completed &#x60;ok&#x60; (none with &#x60;metrics&#x3D;none&#x60;), judged the same way. A metric&#39;s direction (1.51.0) is decided in this order, and &#x60;directionSource&#x60; says which: &#x60;agent_error_rate&#x60; is fixed at lower (&#x60;fixed&#x60;); else the project&#39;s declaration (&#x60;declared&#x60;, &#x60;setMetric&#x60;); else a guess from the whole words of its name, made only when the name is clear (&#x60;name&#x60;); else none (&#x60;unset&#x60;). The words are split at anything not a letter or digit and at camelCase (&#x60;TTFTms&#x60; as ttft, ms), with &#x60;/&#x60; read as &#x60;per&#x60;. A word &#x60;error&#x60;, &#x60;errors&#x60;, &#x60;fail&#x60;, &#x60;fails&#x60;, &#x60;failed&#x60;, &#x60;failure&#x60;, &#x60;failures&#x60;, &#x60;wasted&#x60;, &#x60;miss&#x60;, &#x60;missed&#x60;, &#x60;misses&#x60;, &#x60;drop&#x60;, &#x60;dropped&#x60;, &#x60;drops&#x60;, &#x60;loss&#x60;, &#x60;reject&#x60;, &#x60;rejected&#x60;, &#x60;rejects&#x60;, &#x60;timeout&#x60;, &#x60;timeouts&#x60;, &#x60;retry&#x60; or &#x60;retries&#x60; is unclear and blocks a guess (&#x60;error_rate&#x60;, &#x60;timeout_ms&#x60;, &#x60;prefetch_wasted&#x60;). Otherwise, with &#x60;per&#x60;, the name is a rate, higher-is-better (&#x60;tokens_per_second&#x60;, &#x60;tokens/s&#x60;), unless &#x60;cost&#x60;, &#x60;duration&#x60;, &#x60;latency&#x60;, &#x60;ms&#x60; or &#x60;ttft&#x60; comes before &#x60;per&#x60; (&#x60;cost_per_token&#x60;: lower-is-better). Otherwise a word &#x60;accuracy&#x60;, &#x60;score&#x60;, &#x60;pass&#x60;, &#x60;success&#x60;, &#x60;throughput&#x60;, &#x60;rate&#x60;, &#x60;rps&#x60; or &#x60;qps&#x60; makes it higher-is-better, and a word &#x60;cost&#x60;, &#x60;duration&#x60;, &#x60;latency&#x60;, &#x60;ms&#x60;, &#x60;ttft&#x60;, &#x60;tokens&#x60; or &#x60;token&#x60; lower-is-better (&#x60;p95_latency_ms&#x60;); a name with both, or with neither (&#x60;items&#x60;), has no guess. A declared &#x60;informational&#x60; metric, or an &#x60;unset&#x60; one, gets no verdict (&#x60;verdict&#x60; null) and its numbers in &#x60;difference&#x60;, from the same seeded computation; its &#x60;direction&#x60; is the name&#39;s guess, else &#x60;higher_is_better&#x60;. A direction changes a verdict&#39;s label only, never its numbers. A number scorer is always higher-is-better.  **Pairwise** (1.18.0): each candidate&#39;s &#x60;pairwise&#x60; lists every pairwise scorer of the project (value type &#x60;preference&#x60;; an archived one only when it has a pairing of these runs), by name then ID. A pairing is of exactly this baseline and this candidate (one of the runs the other way round is another comparison&#39;s). Its pairs are trial t of the baseline with trial t of the candidate where both outputs are &#x60;ok&#x60;; a judge judges each pair in both orders (once with the baseline&#39;s output first, once with the candidate&#39;s), once per judge trial, and a person once. A pair&#39;s outcome for the candidate is a win or a loss when both orders agree, else a tie (win 1, tie 0, loss -1; the mean over its judge trials); a case&#39;s is the mean of its pairs&#39;, so each case counts once whatever its trials. &#x60;verdict&#x60; is over those per-case outcomes, judged as a scorer&#39;s (seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:&lt;scorer ID&gt;&#x60;), and &#x60;winRate&#x60; is its mean and interval rescaled to (x + 1) / 2: 0.5 is no preference. &#x60;counts&#x60;: the pairs (&#x60;pairs&#x60;), those with an outcome (&#x60;judged&#x60;), those whose judgements are all in with none giving one (&#x60;errored&#x60;), and the cases that give no pair (&#x60;notJudged&#x60;: in one run only, or with no trial &#x60;ok&#x60; in both). &#x60;state&#x60; is &#x60;not_judged&#x60; while there is no pairing (&#x60;pairingId&#x60;, &#x60;verdict&#x60; and &#x60;winRate&#x60; null; &#x60;counts&#x60; the pairs a pairing would judge), &#x60;judging&#x60; while a pair waits for a judgement or either run is still running, and &#x60;judged&#x60; after. Each preference read counts as a trial value.  **Breakdown** (1.9.0): cost and time from the traces linked to the runs&#39; outputs completed &#x60;ok&#x60;, over the matched cases both runs traced (&#x60;cases&#x60;), with the same paired treatment as a metric, every one lower-is-better: &#x60;costPerCase&#x60; (a case&#39;s traced trials&#39; mean cost, in millionths of a dollar; a trace with an unpriced call is left out of cost, counted in &#x60;unpriced&#x60;), &#x60;durationPerCase&#x60; (their mean duration, first start to last end, in µs), and per model both runs called its calls&#39; &#x60;cost&#x60; and &#x60;duration&#x60; per traced trial, per tool both called its &#x60;duration&#x60; per traced trial, with each run&#39;s totals; the 20 models and 20 tools with the most calls, the rest counted in &#x60;omitted&#x60;. Each verdict is seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:trace:costPerCase&#x60;, &#x60;…:model:[\&quot;&lt;provider&gt;\&quot;,\&quot;&lt;model&gt;\&quot;]:cost&#x60;, &#x60;…:tool:\&quot;&lt;tool&gt;\&quot;:duration&#x60; and the like (the names as JSON, so no two share a seed). &#x60;breakdown&#x60; is null, and &#x60;breakdownReason&#x60; says why, when no matched case is traced in both runs (&#x60;no_traces&#x60;: links are resolved when a run finishes and 5 minutes and an hour after), when query did not answer, or not within 20 seconds (&#x60;unavailable&#x60;), when it was still reading more than 5 seconds after the runs&#39; own reads were done (&#x60;slow&#x60;), when it would take the comparison past its limits (&#x60;too_large&#x60;), or while the pool is full (&#x60;busy&#x60;). A comparison is never refused or failed for its breakdown, nor held up more than 5 seconds by it.  **Order** (1.55.0): a run pair is two runs made together, the baseline&#39;s version of the agent and the candidate&#39;s run case by case on one dataset version, the case&#39;s order alternating under the rule &#x60;alternate-v1&#x60; (the dataset version&#39;s case keys sorted by &#x60;sha256(seed + \&quot;\\n\&quot; + key)&#x60;, the even places baseline first, the odd candidate first). Each run records &#x60;formyl.pairing&#x60; in its metadata (&#x60;id&#x60;, &#x60;role&#x60;, &#x60;rule&#x60;, &#x60;seed&#x60;). When the baseline and a candidate are the two roles of one pair, &#x60;orderControlled&#x60; is true, and each scorer and metric with per-case differences gets &#x60;orderEffect&#x60;: the mean difference over the cases where the candidate ran second, minus the same where it ran first, with a 95% bootstrap interval resampling cases within each order (10,000 resamples, seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:&lt;scorer ID or metric name&gt;:order&#x60;), and the usable cases of each order. It is null when the runs aren&#39;t a pair, when either order has fewer than 5 usable cases, or when it would take the comparison past its case verdicts (left out then, never the comparison refused for it). A run pair&#39;s order effects count toward the case verdicts before the breakdown, so a pair loses its breakdown sooner. The verdict is over both orders, and never reads it.  **Totals** (1.56.0): a metric declared a ratio (&#x60;setMetric&#x60;&#39;s &#x60;ratio&#x60;) is a rate of two output metrics, and a rate is not the mean of each case&#39;s rate: the verdict above is that mean, which weighs a case with one request as much as one with a thousand. &#x60;pooled&#x60; is the other reading, each run&#39;s total, the sum of the numerator over the sum of the denominator (so a big case weighs more), with the candidate&#39;s &#x60;change&#x60; (its total over the baseline&#39;s, less 1) and &#x60;difference&#x60; (its total less the baseline&#39;s), each with a 95% interval from a paired bootstrap over the cases (10,000 resamples, each drawing cases with replacement and the same case for both runs, seeded &#x60;&lt;baseline&gt;:&lt;candidate&gt;:pooled:&lt;metric name&gt;&#x60;). A case&#39;s parts are the means over its usable trials: those completed &#x60;ok&#x60; that carry both parts, with a denominator that isn&#39;t negative. A case is used when both runs have a usable trial of it (&#x60;cases&#x60;); the trials of the matched cases that aren&#39;t usable are counted in &#x60;leftOut&#x60;, both runs together. A total never gets a verdict: &#x60;pooled&#x60; has numbers, never a &#x60;kind&#x60;, and nothing reads it to decide one. A run&#39;s total is null when its denominators sum to 0. &#x60;effectiveCases&#x60; is the number of equal-denominator cases that would give the same spread, the smaller of the two runs&#39;. A total, an interval or &#x60;effectiveCases&#x60; that is missing is null, and &#x60;reason&#x60; says why: &#x60;no_cases&#x60; (no case used), &#x60;no_denominator&#x60; (a run&#39;s denominators sum to 0), &#x60;too_few&#x60; (under 10 cases), &#x60;few_denominators&#x60; (a resample left a quantity with a value undefined: a run&#39;s Σd of 0, or for &#x60;change&#x60; a baseline total of 0, as with a rare numerator), or &#x60;too_large&#x60; (past the comparison&#39;s case-verdict limit, or values too large to total; the counts stay, the totals are null): the totals themselves never refuse a comparison. Where neither run&#39;s outputs carry the ratio&#39;s own name but each carries at least one of its parts, the metric still has its row and verdict, from each trial&#39;s own rate (a trial with a denominator of 0 or less has none); that row counts toward the 50 metrics and its verdict toward the case verdicts limit, and a declared ratio whose row isn&#39;t derived counts for nothing. Every other metric has &#x60;pooled&#x60; null. Each ratio row&#39;s totals count toward the case verdicts limit as they are made, its matched cases before they are read, and again, twice their cases, after the verdicts and the order effects and before the breakdown: past it every total is &#x60;too_large&#x60;, with its &#x60;cases&#x60; and &#x60;leftOut&#x60;.  **Groups** (1.56.0): &#x60;groupBy&#x3D;&lt;key&gt;&#x60; splits each candidate&#39;s matched cases by the value each holds of that key in the dataset version&#39;s case metadata (&#x60;groupEdges&#x3D;a,b,…&#x60; bins a numeric key: a bin holds [low, high), and a bin no case falls in is not shown). &#x60;groups&#x60; lists them, each with its &#x60;cases&#x60; and, per metric both runs carry and per declared ratio (never &#x60;agent_error_rate&#x60;), a &#x60;GroupMetric&#x60;: a plain metric is each run&#39;s mean of its case means and the mean paired change (candidate less baseline), with &#x60;difference&#x60; null; a ratio is the totals as &#x60;pooled&#x60; has them, with each part&#39;s &#x60;share&#x60; of the whole comparison&#39;s sum (null when the whole&#39;s sum is 0 or not finite). A group never gets a verdict: a group is too small, and there are too many of them, for a verdict to mean what it does for the whole. Its interval is widened: the level is 1 − 0.05 / k, with k every group shown, &#x60;(not set)&#x60; and the small ones too, so the groups together hold about the 95% of one interval (&#x60;level&#x60; says it); a group&#39;s metric under 10 cases has its values and no interval (&#x60;reason&#x60; &#x60;too_few&#x60;, &#x60;level&#x60; null), and values too large to total are &#x60;too_large&#x60;. A value that is a string, a finite number or a boolean is set; anything else, and no key, is &#x60;(not set)&#x60;, the last group. Groups are in value order (booleans, then numbers ascending, then strings by code units). A numeric key without &#x60;groupEdges&#x60; groups by value with 8 or fewer distinct values, else in thirds. Empty groups aren&#39;t shown. The groups are decided once over the version&#39;s values, so every candidate shares labels and bins; a candidate whose matched cases never set the key has one &#x60;(not set)&#x60; group. At most 8 groups of values: more is 422 &#x60;too_many_groups&#x60;; a key no case of the version sets is 422 &#x60;unknown_group_key&#x60; (&#x60;groupBy&#x60; works on any key, listed in &#x60;groupable&#x60; or not); &#x60;groupEdges&#x60; that aren&#39;t numbers in increasing order (an edge over 32 characters isn&#39;t, 1.63.1), or on a key that isn&#39;t numeric, 400. Without &#x60;groupBy&#x60;, &#x60;groups&#x60; and &#x60;groupsReason&#x60; are null. The groups count toward the case verdicts limit as each metric is added (twice the matched cases for a ratio, a plain metric&#39;s cases), and their intervals again last, after the breakdown: past it every candidate answers &#x60;groups&#x60; null and &#x60;groupsReason&#x60; &#x60;too_large&#x60;, never a refused comparison. Their count starts from the verdicts&#39; and the totals&#39; so far, so when the totals go &#x60;too_large&#x60; early, the groups go &#x60;too_large&#x60; too.  **Flags** (1.57.0): each run, the baseline and every candidate, answers &#x60;flags&#x60;, what its completed outputs&#39; own times (&#x60;startedAt&#x60;, &#x60;finishedAt&#x60;, the client&#39;s clock) say about how it ran; see &#x60;RunFlag&#x60;. Computed with one aggregate a run when the comparison is read; they never change a verdict, and no trial is dropped for them. &#x60;flags&#x60; is absent when they couldn&#39;t be computed in time (the runs of a comparison share 4 seconds for them), or when the run has more than 150,000 completed outputs; the comparison itself never fails or waits longer for them.  **Speed,** measured on api&#39;s half a CPU and 1 GiB: each run is read with one query, and the verdicts run on a pool of threads (one on half a CPU), off the request path, the comparison with the least work left first (but one waiting over 10 s before all; one with verdicts still waiting for a thread 50 s after it began is 503 &#x60;busy&#x60;). Two runs of 1,000 cases × 3 trials with 5 scorers and a metric answer in about 0.5 s, also while a large one runs; two runs of 50,000 cases, likewise, take about 30 s (a verdict is about 2.4 s at that size). A verdict&#39;s time grows with its matched cases, one per scorer and metric per candidate. Each run&#39;s flags are one more query beside the reads, made once for the same outputs: a repeat read answers them from memory. It was measured only on a development machine (under a second at 150,000 outputs); what is bound is its 4 second budget and the 150,000 outputs past which it isn&#39;t run, and a run whose read timed out isn&#39;t tried again for a minute.  **Limits,** each 422 naming it in &#x60;limit&#x60; (with &#x60;size&#x60;, what was asked, and &#x60;narrowWith&#x60;, the ways to ask for less): 5 candidates (&#x60;too_many_candidates&#x60;); 2,200,000 trial values read (each run&#39;s completed outputs, its scores, a judge&#39;s every one, and its metric values; &#x60;comparison_too_large&#x60;, &#x60;unit&#x60; &#x60;trial_values&#x60;); 400,000 case verdicts (matched cases summed over every verdict; &#x60;comparison_too_large&#x60;, &#x60;unit&#x60; &#x60;case_verdicts&#x60;, whose &#x60;size&#x60; is the count when the limit was passed, so at least that many); 50 metrics, &#x60;agent_error_rate&#x60; and derived ratio rows included, a declared ratio whose row isn&#39;t derived not counted (&#x60;too_many_metrics&#x60;). To get under a limit, compare fewer candidates at a time, name only the scorers wanted (&#x60;scorer&#x3D;&#x60;), or leave out the outputs&#39; metrics (&#x60;metrics&#x3D;none&#x60;); each shrinks what is read. While other comparisons fill the pool the answer is 503 &#x60;busy&#x60; with Retry-After.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | The baseline run.
        List<UUID> candidate = Arrays.asList(); // List<UUID> | The candidate runs, each compared with the baseline (`candidate=<id>&candidate=<id>`).
        List<String> scorer = Arrays.asList(); // List<String> | Only these scorers (each an ID or a name of one of the runs' scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 `unknown_scorer`), and only their scores (and pairings) are read. All of them when left out.
        String metrics = "all"; // String | `none` leaves out the outputs' metrics, and doesn't read them; the built-in `agent_error_rate` stays.
        String groupBy = "groupBy_example"; // String | A key of the cases' metadata to split each candidate's matched cases by (`groups`, 1.56.0). Any key works, listed in `groupable` or not; 422 `unknown_group_key` when no case of the version sets it, and `too_many_groups` over 8 groups of values.
        String groupEdges = "groupEdges_example"; // String | With `groupBy` on a numeric key, comma-separated edges in increasing order (`11,21`), at most 7, to bin it (1.56.0): the bins are `< 11`, `11 to < 21` and `≥ 21`. Edges asked for win over the key's own values. 400 on any other key or on edges that aren't numbers of at most 32 characters (1.63.1) in increasing order, and 400 `bad_request` without `groupBy`; 422 `too_many_groups` over 7 edges.
        String level = "level_example"; // String | 1.62.0. The confidence every scorer's and metric's verdict and limit bound is computed at, written `0.` and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 `bad_request`. A sequential run's looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict's interval is at `level` and its sign test at 1 − `level`. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (`too_many_values`). The breakdown, order effects, totals and groups keep their own levels.
        List<String> over = Arrays.asList(); // List<String> | 1.63.0. A share past a threshold to compare, `<metric>:<threshold>` (`over=latency_ms:5000`): the share of cases whose values are above the threshold, in the metric's own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 `invalid_threshold`), and no colon or an empty metric 400. Repeatable; with `under`, at most 8 distinct shares (else 422 `too_many_shares`); a share asked twice (`5000`, `5e3`) is answered once. 400 with `metrics=none`. Each candidate then has `shares`.
        List<String> under = Arrays.asList(); // List<String> | 1.63.0. As `over`, for the share of cases whose values are below the threshold (a throughput, where lower values are bad).
        try {
            ApiResponse<Comparison> response = formyl.getComparisonWithHttpInfo(baseline, candidate, scorer, metrics, groupBy, groupEdges, level, over, under);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getComparisonRequest | [**APIgetComparisonRequest**](DefaultApi.md#APIgetComparisonRequest)|-|-|

### Return type

ApiResponse<[**Comparison**](Comparison.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The comparison, a candidate at a time, in the order asked. |  * Formyl-Signature - 1.64.0. Present when the api signs its comparisons: formyl&#39;s signature over the body exactly as sent, the runs, the request and when it was served. A client recording a decision keeps it with the body&#39;s text (createDecision&#39;s &#x60;comparison.signature&#x60;), and createDecision checks it. Absent otherwise. <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;, with the candidates that differ); a &#x60;scorer&#x60; is none of the runs&#39; (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60;); or the comparison is over a limit (&#x60;too_many_candidates&#x60;, &#x60;comparison_too_large&#x60;, &#x60;too_many_metrics&#x60;), named in &#x60;limit&#x60;, with &#x60;narrowWith&#x60;; or (1.56.0) &#x60;groupBy&#x60; names no key any case sets (&#x60;unknown_group_key&#x60;, with &#x60;groupBy&#x60;) or makes over 8 groups (&#x60;too_many_groups&#x60;, with &#x60;limit&#x60;), a &#x60;GroupRefusal&#x60;; or (1.63.0) an &#x60;over&#x60; or &#x60;under&#x60; threshold isn&#39;t a finite number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;) or over 8 shares are asked (&#x60;too_many_shares&#x60;, with &#x60;limit&#x60;), a &#x60;ShareRefusal&#x60;. |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |


<a id="APIgetComparisonRequest"></a>
## APIgetComparisonRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **baseline** | **UUID** | The baseline run. | |
| **candidate** | [**List&lt;UUID&gt;**](UUID.md) | The candidate runs, each compared with the baseline (&#x60;candidate&#x3D;&lt;id&gt;&amp;candidate&#x3D;&lt;id&gt;&#x60;). | |
| **scorer** | [**List&lt;String&gt;**](String.md) | Only these scorers (each an ID or a name of one of the runs&#39; scorers, or, 1.18.0, of a pairwise scorer of the project; else 422 &#x60;unknown_scorer&#x60;), and only their scores (and pairings) are read. All of them when left out. | [optional] |
| **metrics** | **String** | &#x60;none&#x60; leaves out the outputs&#39; metrics, and doesn&#39;t read them; the built-in &#x60;agent_error_rate&#x60; stays. | [optional] [default to all] [enum: all, none] |
| **groupBy** | **String** | A key of the cases&#39; metadata to split each candidate&#39;s matched cases by (&#x60;groups&#x60;, 1.56.0). Any key works, listed in &#x60;groupable&#x60; or not; 422 &#x60;unknown_group_key&#x60; when no case of the version sets it, and &#x60;too_many_groups&#x60; over 8 groups of values. | [optional] |
| **groupEdges** | **String** | With &#x60;groupBy&#x60; on a numeric key, comma-separated edges in increasing order (&#x60;11,21&#x60;), at most 7, to bin it (1.56.0): the bins are &#x60;&lt; 11&#x60;, &#x60;11 to &lt; 21&#x60; and &#x60;≥ 21&#x60;. Edges asked for win over the key&#39;s own values. 400 on any other key or on edges that aren&#39;t numbers of at most 32 characters (1.63.1) in increasing order, and 400 &#x60;bad_request&#x60; without &#x60;groupBy&#x60;; 422 &#x60;too_many_groups&#x60; over 7 edges. | [optional] |
| **level** | **String** | 1.62.0. The confidence every scorer&#39;s and metric&#39;s verdict and limit bound is computed at, written &#x60;0.&#x60; and 1 to 4 digits, from 0.95 (the default) to 0.999; anything else is 400 &#x60;bad_request&#x60;. A sequential run&#39;s looks ask 0.9973 at its early looks and 0.9524 at its last (Haybittle–Peto, #341). The verdict&#39;s interval is at &#x60;level&#x60; and its sign test at 1 − &#x60;level&#x60;. At 0.99 or more a limit bound is answered only at its full 10,000 draws, else none (&#x60;too_many_values&#x60;). The breakdown, order effects, totals and groups keep their own levels. | [optional] |
| **over** | [**List&lt;String&gt;**](String.md) | 1.63.0. A share past a threshold to compare, &#x60;&lt;metric&gt;:&lt;threshold&gt;&#x60; (&#x60;over&#x3D;latency_ms:5000&#x60;): the share of cases whose values are above the threshold, in the metric&#39;s own units. Split at the last colon, so a metric name may hold colons; the threshold a finite decimal number of at most 32 characters (else 422 &#x60;invalid_threshold&#x60;), and no colon or an empty metric 400. Repeatable; with &#x60;under&#x60;, at most 8 distinct shares (else 422 &#x60;too_many_shares&#x60;); a share asked twice (&#x60;5000&#x60;, &#x60;5e3&#x60;) is answered once. 400 with &#x60;metrics&#x3D;none&#x60;. Each candidate then has &#x60;shares&#x60;. | [optional] |
| **under** | [**List&lt;String&gt;**](String.md) | 1.63.0. As &#x60;over&#x60;, for the share of cases whose values are below the threshold (a throughput, where lower values are bad). | [optional] |



## getComputeUsage

> ComputeUsage getComputeUsage(getComputeUsageRequest)

The workspace&#39;s machines&#39; settled cost by day, idle time apart

Needs the &#x60;read&#x60; scope (1.48.0). From the hours settled (each machine&#39;s hour is settled once the hour after it has closed), per machine per day (UTC): its running cost, and how it went (shared into calls, reported by calls that sent their own cost, of calls longer than an hour that stay unpriced, and idle: running is their sum exactly), and the calls settled, too long, and of its models outside every period. Each machine&#39;s totals, and each pool&#39;s: machines whose models can claim one call by the prices rule (the exact model, an alias, or the name without its date suffix, as listPrices matches, so &#x60;qwen&#x60; and &#x60;qwen-2026-01-01&#x60; are one pool), directly or through another, share their cost over the calls of every model they serve. &#x60;settledThrough&#x60; is the end of the workspace&#39;s latest settled hour, or null: how far settling has reached, not that every hour before it is settled as things now stand, since hours a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. The workspace&#39;s live machines are listed, and a deleted one with hours in the days; &#x60;days&#x60; holds the days with settled hours. &#x60;from&#x60; and &#x60;to&#x60; are days, both included, at most 90 (400 &#x60;range_too_long&#x60;); by default the 7 days to today. A key limited to a project may read it, as listPrices, and gets the workspace&#39;s figures.  &#x60;callsPending&#x60; (1.52.0) counts the model calls that a live machine will price once their hour is settled (about 2 to 3½ hours after the hour starts), read from the traces rather than the settled hours. Each call is counted on one machine: of its pool&#39;s machines, the one with the highest rate when the call starts (the first made, on a tie), as the settlement counts it, provided a machine serving its model has a period holding its start; so a pool&#39;s count is its machines&#39; sum, each call once. A day is the UTC day of the call&#39;s start. A machine&#39;s totals count every pending call in the days, but a day with pending calls and no settled hour is not added to &#x60;days&#x60;, so totals can be more than the sum of the days&#39;. A deleted machine has 0. The count can be low, never double: a request traced twice (a framework&#39;s model span around the client&#39;s) counts twice until it settles, as one call and one wrapper counted nowhere; a span written after its hour was settled counts in neither pending nor settled until the next run settles that hour again; and calls reach the count about a minute after they are sent. When an hour settles, its calls leave the pending count for &#x60;callsSettled&#x60;, for &#x60;callsTooLong&#x60; (over an hour) or for no count (a wrapper), so pending can fall by more than settled rises. &#x60;callsPending&#x60; is null in every place, never 0, when it isn&#39;t counted: days that end more than about a day ago, settlement more than a day behind, or a count that failed, took over 3 seconds, or was too large (more projects or period changes than one count reads). Counting adds up to 3 seconds to a read whose days hold today; its answer, or its failure, is kept about 30 seconds.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        LocalDate from = LocalDate.now(); // LocalDate | 
        LocalDate to = LocalDate.now(); // LocalDate | 
        try {
            ComputeUsage result = formyl.getComputeUsage(from, to);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getComputeUsage");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getComputeUsageRequest | [**APIgetComputeUsageRequest**](DefaultApi.md#APIgetComputeUsageRequest)|-|-|

### Return type

[**ComputeUsage**](ComputeUsage.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The settled hours, by machine and day. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## getComputeUsageWithHttpInfo

> ApiResponse<ComputeUsage> getComputeUsageWithHttpInfo(getComputeUsageRequest)

The workspace&#39;s machines&#39; settled cost by day, idle time apart

Needs the &#x60;read&#x60; scope (1.48.0). From the hours settled (each machine&#39;s hour is settled once the hour after it has closed), per machine per day (UTC): its running cost, and how it went (shared into calls, reported by calls that sent their own cost, of calls longer than an hour that stay unpriced, and idle: running is their sum exactly), and the calls settled, too long, and of its models outside every period. Each machine&#39;s totals, and each pool&#39;s: machines whose models can claim one call by the prices rule (the exact model, an alias, or the name without its date suffix, as listPrices matches, so &#x60;qwen&#x60; and &#x60;qwen-2026-01-01&#x60; are one pool), directly or through another, share their cost over the calls of every model they serve. &#x60;settledThrough&#x60; is the end of the workspace&#39;s latest settled hour, or null: how far settling has reached, not that every hour before it is settled as things now stand, since hours a change queued to settle again (&#x60;resettles&#x60;) keep their earlier figures until they are. The workspace&#39;s live machines are listed, and a deleted one with hours in the days; &#x60;days&#x60; holds the days with settled hours. &#x60;from&#x60; and &#x60;to&#x60; are days, both included, at most 90 (400 &#x60;range_too_long&#x60;); by default the 7 days to today. A key limited to a project may read it, as listPrices, and gets the workspace&#39;s figures.  &#x60;callsPending&#x60; (1.52.0) counts the model calls that a live machine will price once their hour is settled (about 2 to 3½ hours after the hour starts), read from the traces rather than the settled hours. Each call is counted on one machine: of its pool&#39;s machines, the one with the highest rate when the call starts (the first made, on a tie), as the settlement counts it, provided a machine serving its model has a period holding its start; so a pool&#39;s count is its machines&#39; sum, each call once. A day is the UTC day of the call&#39;s start. A machine&#39;s totals count every pending call in the days, but a day with pending calls and no settled hour is not added to &#x60;days&#x60;, so totals can be more than the sum of the days&#39;. A deleted machine has 0. The count can be low, never double: a request traced twice (a framework&#39;s model span around the client&#39;s) counts twice until it settles, as one call and one wrapper counted nowhere; a span written after its hour was settled counts in neither pending nor settled until the next run settles that hour again; and calls reach the count about a minute after they are sent. When an hour settles, its calls leave the pending count for &#x60;callsSettled&#x60;, for &#x60;callsTooLong&#x60; (over an hour) or for no count (a wrapper), so pending can fall by more than settled rises. &#x60;callsPending&#x60; is null in every place, never 0, when it isn&#39;t counted: days that end more than about a day ago, settlement more than a day behind, or a count that failed, took over 3 seconds, or was too large (more projects or period changes than one count reads). Counting adds up to 3 seconds to a read whose days hold today; its answer, or its failure, is kept about 30 seconds.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        LocalDate from = LocalDate.now(); // LocalDate | 
        LocalDate to = LocalDate.now(); // LocalDate | 
        try {
            ApiResponse<ComputeUsage> response = formyl.getComputeUsageWithHttpInfo(from, to);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getComputeUsage");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getComputeUsageRequest | [**APIgetComputeUsageRequest**](DefaultApi.md#APIgetComputeUsageRequest)|-|-|

### Return type

ApiResponse<[**ComputeUsage**](ComputeUsage.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The settled hours, by machine and day. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


<a id="APIgetComputeUsageRequest"></a>
## APIgetComputeUsageRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **from** | **LocalDate** |  | [optional] |
| **to** | **LocalDate** |  | [optional] |



## getConversation

> GetConversation200Response getConversation(getConversationRequest)

One conversation and its traces, oldest first

Needs the &#x60;read&#x60; scope. Looked for as far back as the workspace keeps traces (at least the last 30 days; 1.41.0) unless a window is given; at most 1,000 traces are listed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String conversationId = "conversationId_example"; // String | 
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        try {
            GetConversation200Response result = formyl.getConversation(conversationId, project, from, to);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getConversation");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getConversationRequest | [**APIgetConversationRequest**](DefaultApi.md#APIgetConversationRequest)|-|-|

### Return type

[**GetConversation200Response**](GetConversation200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The conversation. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## getConversationWithHttpInfo

> ApiResponse<GetConversation200Response> getConversationWithHttpInfo(getConversationRequest)

One conversation and its traces, oldest first

Needs the &#x60;read&#x60; scope. Looked for as far back as the workspace keeps traces (at least the last 30 days; 1.41.0) unless a window is given; at most 1,000 traces are listed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String conversationId = "conversationId_example"; // String | 
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        try {
            ApiResponse<GetConversation200Response> response = formyl.getConversationWithHttpInfo(conversationId, project, from, to);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getConversation");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getConversationRequest | [**APIgetConversationRequest**](DefaultApi.md#APIgetConversationRequest)|-|-|

### Return type

ApiResponse<[**GetConversation200Response**](GetConversation200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The conversation. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIgetConversationRequest"></a>
## APIgetConversationRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **conversationId** | **String** |  | |
| **project** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **OffsetDateTime** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **OffsetDateTime** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |



## getDailyTotals

> DailyTotals getDailyTotals(getDailyTotalsRequest)

A project&#39;s daily totals, summed by day or by model

Needs the &#x60;read&#x60; scope. 1.40.0. The project&#39;s totals for each UTC day, per model, which formyl computes once a day after the day ends (so today has none yet) and keeps 13 months, after the traces they came from are gone. &#x60;groupBy&#x3D;day&#x60; (the default) sums each day&#39;s models, and &#x60;groupBy&#x3D;model&#x60; each model&#39;s days. The range is &#x60;from&#x60; to &#x60;to&#x60;, whole UTC days: at most 13 months (else 400 &#x60;range_too_long&#x60;), by default the last 30 days. A summed row&#39;s latency percentiles are its rows&#39; percentiles averaged, weighted by spans: an estimate, exact only for a row that is one model on one day. A project of another workspace, or one being deleted, is 404 &#x60;unknown_project&#x60;; a key limited to another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        LocalDate from = LocalDate.now(); // LocalDate | The first day, yyyy-mm-dd (UTC). Defaults to 29 days before `to`.
        LocalDate to = LocalDate.now(); // LocalDate | The last day, yyyy-mm-dd (UTC). Defaults to today.
        String groupBy = "day"; // String | 
        try {
            DailyTotals result = formyl.getDailyTotals(project, from, to, groupBy);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getDailyTotals");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDailyTotalsRequest | [**APIgetDailyTotalsRequest**](DefaultApi.md#APIgetDailyTotalsRequest)|-|-|

### Return type

[**DailyTotals**](DailyTotals.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The totals, by day (oldest first) or by model (most spans first). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## getDailyTotalsWithHttpInfo

> ApiResponse<DailyTotals> getDailyTotalsWithHttpInfo(getDailyTotalsRequest)

A project&#39;s daily totals, summed by day or by model

Needs the &#x60;read&#x60; scope. 1.40.0. The project&#39;s totals for each UTC day, per model, which formyl computes once a day after the day ends (so today has none yet) and keeps 13 months, after the traces they came from are gone. &#x60;groupBy&#x3D;day&#x60; (the default) sums each day&#39;s models, and &#x60;groupBy&#x3D;model&#x60; each model&#39;s days. The range is &#x60;from&#x60; to &#x60;to&#x60;, whole UTC days: at most 13 months (else 400 &#x60;range_too_long&#x60;), by default the last 30 days. A summed row&#39;s latency percentiles are its rows&#39; percentiles averaged, weighted by spans: an estimate, exact only for a row that is one model on one day. A project of another workspace, or one being deleted, is 404 &#x60;unknown_project&#x60;; a key limited to another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        LocalDate from = LocalDate.now(); // LocalDate | The first day, yyyy-mm-dd (UTC). Defaults to 29 days before `to`.
        LocalDate to = LocalDate.now(); // LocalDate | The last day, yyyy-mm-dd (UTC). Defaults to today.
        String groupBy = "day"; // String | 
        try {
            ApiResponse<DailyTotals> response = formyl.getDailyTotalsWithHttpInfo(project, from, to, groupBy);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getDailyTotals");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDailyTotalsRequest | [**APIgetDailyTotalsRequest**](DefaultApi.md#APIgetDailyTotalsRequest)|-|-|

### Return type

ApiResponse<[**DailyTotals**](DailyTotals.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The totals, by day (oldest first) or by model (most spans first). |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIgetDailyTotalsRequest"></a>
## APIgetDailyTotalsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or ID. | |
| **from** | **LocalDate** | The first day, yyyy-mm-dd (UTC). Defaults to 29 days before &#x60;to&#x60;. | [optional] |
| **to** | **LocalDate** | The last day, yyyy-mm-dd (UTC). Defaults to today. | [optional] |
| **groupBy** | **String** |  | [optional] [default to day] [enum: day, model] |



## getDataset

> Dataset getDataset(getDatasetRequest)

One dataset and its versions

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        try {
            Dataset result = formyl.getDataset(datasetId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDatasetRequest | [**APIgetDatasetRequest**](DefaultApi.md#APIgetDatasetRequest)|-|-|

### Return type

[**Dataset**](Dataset.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The dataset. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getDatasetWithHttpInfo

> ApiResponse<Dataset> getDatasetWithHttpInfo(getDatasetRequest)

One dataset and its versions

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Dataset> response = formyl.getDatasetWithHttpInfo(datasetId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getDataset");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDatasetRequest | [**APIgetDatasetRequest**](DefaultApi.md#APIgetDatasetRequest)|-|-|

### Return type

ApiResponse<[**Dataset**](Dataset.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The dataset. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetDatasetRequest"></a>
## APIgetDatasetRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |



## getDecision

> DecisionRecord getDecision(getDecisionRequest)

One decision record, whole

Needs the &#x60;read&#x60; scope. 1.64.0. The record as createDecision stored it: the comparison&#39;s body as it was read (without each candidate&#39;s &#x60;breakdown&#x60;), each policy file&#39;s text, whether the comparison&#39;s signature checked out (&#x60;verification&#x60;), the runs as they were when it was recorded, and the api that stored it. It answers whether recording is on or off. A key limited to a project doesn&#39;t see records whose baseline run is in another project: such a record is 404 &#x60;not_found&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID decisionId = UUID.randomUUID(); // UUID | 
        try {
            DecisionRecord result = formyl.getDecision(decisionId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getDecision");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDecisionRequest | [**APIgetDecisionRequest**](DefaultApi.md#APIgetDecisionRequest)|-|-|

### Return type

[**DecisionRecord**](DecisionRecord.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The decision record. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getDecisionWithHttpInfo

> ApiResponse<DecisionRecord> getDecisionWithHttpInfo(getDecisionRequest)

One decision record, whole

Needs the &#x60;read&#x60; scope. 1.64.0. The record as createDecision stored it: the comparison&#39;s body as it was read (without each candidate&#39;s &#x60;breakdown&#x60;), each policy file&#39;s text, whether the comparison&#39;s signature checked out (&#x60;verification&#x60;), the runs as they were when it was recorded, and the api that stored it. It answers whether recording is on or off. A key limited to a project doesn&#39;t see records whose baseline run is in another project: such a record is 404 &#x60;not_found&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID decisionId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<DecisionRecord> response = formyl.getDecisionWithHttpInfo(decisionId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getDecision");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDecisionRequest | [**APIgetDecisionRequest**](DefaultApi.md#APIgetDecisionRequest)|-|-|

### Return type

ApiResponse<[**DecisionRecord**](DecisionRecord.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The decision record. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetDecisionRequest"></a>
## APIgetDecisionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **decisionId** | **UUID** |  | |



## getDeletion

> Deletion getDeletion(getDeletionRequest)

The status of a deletion

Needs no particular scope: any key or session of the workspace. It answers while the workspace is being deleted, too.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID deletionId = UUID.randomUUID(); // UUID | 
        try {
            Deletion result = formyl.getDeletion(deletionId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getDeletion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDeletionRequest | [**APIgetDeletionRequest**](DefaultApi.md#APIgetDeletionRequest)|-|-|

### Return type

[**Deletion**](Deletion.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The deletion. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization. |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |

## getDeletionWithHttpInfo

> ApiResponse<Deletion> getDeletionWithHttpInfo(getDeletionRequest)

The status of a deletion

Needs no particular scope: any key or session of the workspace. It answers while the workspace is being deleted, too.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID deletionId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Deletion> response = formyl.getDeletionWithHttpInfo(deletionId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getDeletion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getDeletionRequest | [**APIgetDeletionRequest**](DefaultApi.md#APIgetDeletionRequest)|-|-|

### Return type

ApiResponse<[**Deletion**](Deletion.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The deletion. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization. |  -  |
| **404** | No such thing in this workspace. |  -  |
| **501** | Not built yet. |  -  |


<a id="APIgetDeletionRequest"></a>
## APIgetDeletionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **deletionId** | **UUID** |  | |



## getEmailChoices

> EmailChoices getEmailChoices()

The caller&#39;s email choices in the workspace

Needs the &#x60;read&#x60; scope and a person: the member signed in (403 &#x60;person_required&#x60; for a key; a key has no choices). Each kind of email formyl sends (1.21.0: &#x60;review&#x60;, review items waiting for the member) and whether it is on: on until the member turns it off here or with an email&#39;s unsubscribe link. &#x60;suppressed&#x60; says whether the member&#39;s address (their primary one in Clerk, read now) can&#39;t be reached: it bounced, was complained of, or Resend refuses it; then no email goes to it, whatever the choices. It is null when formyl can&#39;t tell now.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            EmailChoices result = formyl.getEmailChoices();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getEmailChoices");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**EmailChoices**](EmailChoices.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The choices. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## getEmailChoicesWithHttpInfo

> ApiResponse<EmailChoices> getEmailChoicesWithHttpInfo()

The caller&#39;s email choices in the workspace

Needs the &#x60;read&#x60; scope and a person: the member signed in (403 &#x60;person_required&#x60; for a key; a key has no choices). Each kind of email formyl sends (1.21.0: &#x60;review&#x60;, review items waiting for the member) and whether it is on: on until the member turns it off here or with an email&#39;s unsubscribe link. &#x60;suppressed&#x60; says whether the member&#39;s address (their primary one in Clerk, read now) can&#39;t be reached: it bounced, was complained of, or Resend refuses it; then no email goes to it, whatever the choices. It is null when formyl can&#39;t tell now.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<EmailChoices> response = formyl.getEmailChoicesWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getEmailChoices");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**EmailChoices**](EmailChoices.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The choices. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## getMe

> Me getMe()

The caller&#39;s workspace and role

Needs no particular scope: any key or session of the workspace, or a CLI sign-in with the workspace&#39;s header (1.34.0: it answers the sign-in in &#x60;signIn&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            Me result = formyl.getMe();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getMe");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**Me**](Me.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The workspace and the caller&#39;s role in it. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization (&#x60;no_workspace&#x60;); or (1.34.0) a CLI sign-in&#39;s person isn&#39;t a member of the workspace its header names, or it doesn&#39;t exist (&#x60;not_member&#x60;, one body for both). |  -  |

## getMeWithHttpInfo

> ApiResponse<Me> getMeWithHttpInfo()

The caller&#39;s workspace and role

Needs no particular scope: any key or session of the workspace, or a CLI sign-in with the workspace&#39;s header (1.34.0: it answers the sign-in in &#x60;signIn&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<Me> response = formyl.getMeWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getMe");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**Me**](Me.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The workspace and the caller&#39;s role in it. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | The session has no active organization (&#x60;no_workspace&#x60;); or (1.34.0) a CLI sign-in&#39;s person isn&#39;t a member of the workspace its header names, or it doesn&#39;t exist (&#x60;not_member&#x60;, one body for both). |  -  |


## getMetricCaseComparison

> MetricCaseComparisonPage getMetricCaseComparison(getMetricCaseComparisonRequest)

The cases behind a metric or a share in a baseline and a candidate run, by how much they changed

Needs the &#x60;read&#x60; scope. 1.65.0. For &#x60;metric&#x60; (&#x60;agent_error_rate&#x60;, a metric both runs&#39; outputs carry, or a declared ratio&#39;s derived row, as &#x60;getComparison&#x60; lists them), each case of either run: its value in each run as the metric&#39;s verdict computes it (&#x60;agent_error_rate&#x60;: the share of its completed trials whose agent failed; a metric: the mean of its &#x60;ok&#x60; trials that carry it; null with none), each completed trial&#39;s status, outcome, error, trace and value, and &#x60;change&#x60;, candidate minus baseline (null unless both runs have a value), the differences the verdict is computed from. With &#x60;over&#x60; or &#x60;under&#x60; (at most one), the share of each case&#39;s &#x60;ok&#x60; trials with the metric whose values are past the threshold (strictly), each trial marked &#x60;past&#x60;, and &#x60;crossed&#x60; when none was past it in one run and some is in the other; a share needs a metric of both runs&#39; outputs. &#x60;order&#x3D;change&#x60; (the default) lists the cases that changed most first (by size, then worse before better: a rise first for a lower-is-better metric and any share, a drop first otherwise, then case key), and those without a change after, by key; &#x60;order&#x3D;key&#x60; by case key. A page holds at most &#x60;limit&#x60; cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. Nothing is stored.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | 
        UUID candidate = UUID.randomUUID(); // UUID | 
        String metric = "metric_example"; // String | `agent_error_rate`, or a metric both runs' outputs carry, by name.
        String over = "over_example"; // String | A share of the trials whose values are above this threshold, a decimal number; not with `under`.
        String under = "under_example"; // String | A share of the trials whose values are below this threshold, a decimal number; not with `over`.
        String order = "change"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            MetricCaseComparisonPage result = formyl.getMetricCaseComparison(baseline, candidate, metric, over, under, order, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getMetricCaseComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getMetricCaseComparisonRequest | [**APIgetMetricCaseComparisonRequest**](DefaultApi.md#APIgetMetricCaseComparisonRequest)|-|-|

### Return type

[**MetricCaseComparisonPage**](MetricCaseComparisonPage.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;, as for &#x60;getComparison&#x60;); neither run&#39;s outputs carry the metric, or a share was asked of one that isn&#39;t an output&#39;s (&#x60;unknown_metric&#x60;); only one run&#39;s outputs carry it (&#x60;metric_not_compared&#x60;); a threshold isn&#39;t a decimal number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;); or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values. |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |

## getMetricCaseComparisonWithHttpInfo

> ApiResponse<MetricCaseComparisonPage> getMetricCaseComparisonWithHttpInfo(getMetricCaseComparisonRequest)

The cases behind a metric or a share in a baseline and a candidate run, by how much they changed

Needs the &#x60;read&#x60; scope. 1.65.0. For &#x60;metric&#x60; (&#x60;agent_error_rate&#x60;, a metric both runs&#39; outputs carry, or a declared ratio&#39;s derived row, as &#x60;getComparison&#x60; lists them), each case of either run: its value in each run as the metric&#39;s verdict computes it (&#x60;agent_error_rate&#x60;: the share of its completed trials whose agent failed; a metric: the mean of its &#x60;ok&#x60; trials that carry it; null with none), each completed trial&#39;s status, outcome, error, trace and value, and &#x60;change&#x60;, candidate minus baseline (null unless both runs have a value), the differences the verdict is computed from. With &#x60;over&#x60; or &#x60;under&#x60; (at most one), the share of each case&#39;s &#x60;ok&#x60; trials with the metric whose values are past the threshold (strictly), each trial marked &#x60;past&#x60;, and &#x60;crossed&#x60; when none was past it in one run and some is in the other; a share needs a metric of both runs&#39; outputs. &#x60;order&#x3D;change&#x60; (the default) lists the cases that changed most first (by size, then worse before better: a rise first for a lower-is-better metric and any share, a drop first otherwise, then case key), and those without a change after, by key; &#x60;order&#x3D;key&#x60; by case key. A page holds at most &#x60;limit&#x60; cases, and fewer when their outcomes are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. Nothing is stored.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID baseline = UUID.randomUUID(); // UUID | 
        UUID candidate = UUID.randomUUID(); // UUID | 
        String metric = "metric_example"; // String | `agent_error_rate`, or a metric both runs' outputs carry, by name.
        String over = "over_example"; // String | A share of the trials whose values are above this threshold, a decimal number; not with `under`.
        String under = "under_example"; // String | A share of the trials whose values are below this threshold, a decimal number; not with `over`.
        String order = "change"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<MetricCaseComparisonPage> response = formyl.getMetricCaseComparisonWithHttpInfo(baseline, candidate, metric, over, under, order, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getMetricCaseComparison");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getMetricCaseComparisonRequest | [**APIgetMetricCaseComparisonRequest**](DefaultApi.md#APIgetMetricCaseComparisonRequest)|-|-|

### Return type

ApiResponse<[**MetricCaseComparisonPage**](MetricCaseComparisonPage.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | A run named is none of the workspace&#39;s (or was deleted). |  -  |
| **422** | The runs don&#39;t share a dataset version (&#x60;dataset_versions_differ&#x60;, as for &#x60;getComparison&#x60;); neither run&#39;s outputs carry the metric, or a share was asked of one that isn&#39;t an output&#39;s (&#x60;unknown_metric&#x60;); only one run&#39;s outputs carry it (&#x60;metric_not_compared&#x60;); a threshold isn&#39;t a decimal number (&#x60;invalid_threshold&#x60;, with &#x60;parameter&#x60;); or the runs are over &#x60;comparison_too_large&#x60;&#39;s trial values. |  -  |
| **503** | Other comparisons fill the pool that computes verdicts; try again after Retry-After seconds (&#x60;busy&#x60;). |  * Retry-After -  <br>  |


<a id="APIgetMetricCaseComparisonRequest"></a>
## APIgetMetricCaseComparisonRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **baseline** | **UUID** |  | |
| **candidate** | **UUID** |  | |
| **metric** | **String** | &#x60;agent_error_rate&#x60;, or a metric both runs&#39; outputs carry, by name. | |
| **over** | **String** | A share of the trials whose values are above this threshold, a decimal number; not with &#x60;under&#x60;. | [optional] |
| **under** | **String** | A share of the trials whose values are below this threshold, a decimal number; not with &#x60;over&#x60;. | [optional] |
| **order** | **String** |  | [optional] [default to change] [enum: change, key] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## getOverview

> Overview getOverview(getOverviewRequest)

Cost and latency over the window

Needs the &#x60;read&#x60; scope. A trace counts in the bucket of its start (UTC). A model call with no known price is unpriced: spend and cost sum the priced calls only, and are null where every call they cover is unpriced, never 0. Ingest&#39;s refusals and cuts are counted over the whole UTC days the window touches.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        String bucket = "hour"; // String | 
        try {
            Overview result = formyl.getOverview(project, from, to, bucket);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getOverview");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getOverviewRequest | [**APIgetOverviewRequest**](DefaultApi.md#APIgetOverviewRequest)|-|-|

### Return type

[**Overview**](Overview.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The overview. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## getOverviewWithHttpInfo

> ApiResponse<Overview> getOverviewWithHttpInfo(getOverviewRequest)

Cost and latency over the window

Needs the &#x60;read&#x60; scope. A trace counts in the bucket of its start (UTC). A model call with no known price is unpriced: spend and cost sum the priced calls only, and are null where every call they cover is unpriced, never 0. Ingest&#39;s refusals and cuts are counted over the whole UTC days the window touches.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        String bucket = "hour"; // String | 
        try {
            ApiResponse<Overview> response = formyl.getOverviewWithHttpInfo(project, from, to, bucket);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getOverview");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getOverviewRequest | [**APIgetOverviewRequest**](DefaultApi.md#APIgetOverviewRequest)|-|-|

### Return type

ApiResponse<[**Overview**](Overview.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The overview. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIgetOverviewRequest"></a>
## APIgetOverviewRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **OffsetDateTime** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **OffsetDateTime** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **bucket** | **String** |  | [optional] [default to hour] [enum: hour, day] |



## getPairing

> Pairing getPairing(getPairingRequest)

One pairing, with its counts, status and judge cost

Needs the &#x60;read&#x60; scope (1.19.0). Its counts and status are derived now (&#x60;Pairing&#x60;): &#x60;done&#x60; once every pair has all its judgements and neither run is running. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID pairingId = UUID.randomUUID(); // UUID | 
        try {
            Pairing result = formyl.getPairing(pairingId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getPairing");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPairingRequest | [**APIgetPairingRequest**](DefaultApi.md#APIgetPairingRequest)|-|-|

### Return type

[**Pairing**](Pairing.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The pairing. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getPairingWithHttpInfo

> ApiResponse<Pairing> getPairingWithHttpInfo(getPairingRequest)

One pairing, with its counts, status and judge cost

Needs the &#x60;read&#x60; scope (1.19.0). Its counts and status are derived now (&#x60;Pairing&#x60;): &#x60;done&#x60; once every pair has all its judgements and neither run is running. A pair whose jobs formyl gave up sending keeps it &#x60;judging&#x60; until they are sent again.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID pairingId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Pairing> response = formyl.getPairingWithHttpInfo(pairingId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getPairing");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPairingRequest | [**APIgetPairingRequest**](DefaultApi.md#APIgetPairingRequest)|-|-|

### Return type

ApiResponse<[**Pairing**](Pairing.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The pairing. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetPairingRequest"></a>
## APIgetPairingRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **pairingId** | **UUID** |  | |



## getProject

> Project getProject(getProjectRequest)

One project

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID projectId = UUID.randomUUID(); // UUID | 
        try {
            Project result = formyl.getProject(projectId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getProjectRequest | [**APIgetProjectRequest**](DefaultApi.md#APIgetProjectRequest)|-|-|

### Return type

[**Project**](Project.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getProjectWithHttpInfo

> ApiResponse<Project> getProjectWithHttpInfo(getProjectRequest)

One project

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID projectId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Project> response = formyl.getProjectWithHttpInfo(projectId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getProject");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getProjectRequest | [**APIgetProjectRequest**](DefaultApi.md#APIgetProjectRequest)|-|-|

### Return type

ApiResponse<[**Project**](Project.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetProjectRequest"></a>
## APIgetProjectRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **projectId** | **UUID** |  | |



## getPrompt

> PromptFetched getPrompt(getPromptRequest)

Fetch a prompt&#39;s version by label or number, as an agent does

1.23.0. Needs the &#x60;read&#x60; scope, and an API key or (1.34.0) a CLI sign-in with its &#x60;x-formyl-workspace&#x60;: a session is 401 &#x60;api_key_required&#x60; (a person reads a prompt&#39;s record with getPromptRecord). The project is &#x60;x-formyl-project&#x60; (its slug), or the key&#39;s own project (400 &#x60;project_required&#x60; for a workspace key without it); a &#x60;project&#x60; query parameter is not read. By &#x60;label&#x60; (default &#x60;production&#x60;; &#x60;latest&#x60; is always the newest version) or by &#x60;version&#x60;, never both (400 &#x60;bad_request&#x60;); any other query parameter (a cache-buster) is ignored. The answer&#39;s strong &#x60;ETag&#x60; is the version&#39;s ID, quoted, so a label&#39;s ETag changes exactly when the label moves; &#x60;If-None-Match&#x60; with it answers 304 with no body. &#x60;Cache-Control: no-cache&#x60;, so no shared cache serves a label after it moves. A prompt deleted, or a workspace being deleted, is 404 &#x60;unknown_prompt&#x60;. 503 when the prompts service could read neither its cache nor S3 (&#x60;store_unavailable&#x60;) or could not verify the key (&#x60;unavailable&#x60;): ask again after &#x60;Retry-After&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label to fetch (default `production`), or `latest`, the newest version.
        Long version = 56L; // Long | The version to fetch, by its number, in place of a label.
        String xFormylProject = "xFormylProject_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        String ifNoneMatch = "ifNoneMatch_example"; // String | An ETag this fetch answered before; 304 when it is still the current one.
        try {
            PromptFetched result = formyl.getPrompt(name, label, version, xFormylProject, ifNoneMatch);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getPrompt");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptRequest | [**APIgetPromptRequest**](DefaultApi.md#APIgetPromptRequest)|-|-|

### Return type

[**PromptFetched**](PromptFetched.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The version. |  * ETag - The version&#39;s ID, quoted (a strong ETag). <br>  * Cache-Control - &#x60;no-cache&#x60;. <br>  |
| **304** | The ETag in &#x60;If-None-Match&#x60; is still the current one; no body. |  * ETag - The version&#39;s ID, quoted (a strong ETag). <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No key, or a bad or revoked one (&#x60;unauthorized&#x60;), or a Clerk session (&#x60;api_key_required&#x60;). |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **503** | The prompts service could read neither its cache nor S3 (&#x60;store_unavailable&#x60;), or could not verify the key (&#x60;unavailable&#x60;). |  * Retry-After -  <br>  |

## getPromptWithHttpInfo

> ApiResponse<PromptFetched> getPromptWithHttpInfo(getPromptRequest)

Fetch a prompt&#39;s version by label or number, as an agent does

1.23.0. Needs the &#x60;read&#x60; scope, and an API key or (1.34.0) a CLI sign-in with its &#x60;x-formyl-workspace&#x60;: a session is 401 &#x60;api_key_required&#x60; (a person reads a prompt&#39;s record with getPromptRecord). The project is &#x60;x-formyl-project&#x60; (its slug), or the key&#39;s own project (400 &#x60;project_required&#x60; for a workspace key without it); a &#x60;project&#x60; query parameter is not read. By &#x60;label&#x60; (default &#x60;production&#x60;; &#x60;latest&#x60; is always the newest version) or by &#x60;version&#x60;, never both (400 &#x60;bad_request&#x60;); any other query parameter (a cache-buster) is ignored. The answer&#39;s strong &#x60;ETag&#x60; is the version&#39;s ID, quoted, so a label&#39;s ETag changes exactly when the label moves; &#x60;If-None-Match&#x60; with it answers 304 with no body. &#x60;Cache-Control: no-cache&#x60;, so no shared cache serves a label after it moves. A prompt deleted, or a workspace being deleted, is 404 &#x60;unknown_prompt&#x60;. 503 when the prompts service could read neither its cache nor S3 (&#x60;store_unavailable&#x60;) or could not verify the key (&#x60;unavailable&#x60;): ask again after &#x60;Retry-After&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label to fetch (default `production`), or `latest`, the newest version.
        Long version = 56L; // Long | The version to fetch, by its number, in place of a label.
        String xFormylProject = "xFormylProject_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        String ifNoneMatch = "ifNoneMatch_example"; // String | An ETag this fetch answered before; 304 when it is still the current one.
        try {
            ApiResponse<PromptFetched> response = formyl.getPromptWithHttpInfo(name, label, version, xFormylProject, ifNoneMatch);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getPrompt");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptRequest | [**APIgetPromptRequest**](DefaultApi.md#APIgetPromptRequest)|-|-|

### Return type

ApiResponse<[**PromptFetched**](PromptFetched.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The version. |  * ETag - The version&#39;s ID, quoted (a strong ETag). <br>  * Cache-Control - &#x60;no-cache&#x60;. <br>  |
| **304** | The ETag in &#x60;If-None-Match&#x60; is still the current one; no body. |  * ETag - The version&#39;s ID, quoted (a strong ETag). <br>  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No key, or a bad or revoked one (&#x60;unauthorized&#x60;), or a Clerk session (&#x60;api_key_required&#x60;). |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **503** | The prompts service could read neither its cache nor S3 (&#x60;store_unavailable&#x60;), or could not verify the key (&#x60;unavailable&#x60;). |  * Retry-After -  <br>  |


<a id="APIgetPromptRequest"></a>
## APIgetPromptRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **label** | **String** | The label to fetch (default &#x60;production&#x60;), or &#x60;latest&#x60;, the newest version. | [optional] |
| **version** | **Long** | The version to fetch, by its number, in place of a label. | [optional] |
| **xFormylProject** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **ifNoneMatch** | **String** | An ETag this fetch answered before; 304 when it is still the current one. | [optional] |



## getPromptRecord

> PromptRecord getPromptRecord(getPromptRecordRequest)

A prompt&#39;s record, its labels and their last 50 moves

Needs the &#x60;read&#x60; scope. The prompt&#39;s summary (its newest version and its labels, each with when the prompts service took its current pointer, &#x60;publishedAt&#x60;, null until then) and its last 50 label moves, newest first: who moved which label from which version to which (&#x60;fromVersion&#x60; null when the label was set, &#x60;toVersion&#x60; null when it was removed). This is the console&#39;s view of a prompt; agents fetch a prompt&#39;s content from the prompts service.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            PromptRecord result = formyl.getPromptRecord(name, project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getPromptRecord");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptRecordRequest | [**APIgetPromptRecordRequest**](DefaultApi.md#APIgetPromptRecordRequest)|-|-|

### Return type

[**PromptRecord**](PromptRecord.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The record. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |

## getPromptRecordWithHttpInfo

> ApiResponse<PromptRecord> getPromptRecordWithHttpInfo(getPromptRecordRequest)

A prompt&#39;s record, its labels and their last 50 moves

Needs the &#x60;read&#x60; scope. The prompt&#39;s summary (its newest version and its labels, each with when the prompts service took its current pointer, &#x60;publishedAt&#x60;, null until then) and its last 50 label moves, newest first: who moved which label from which version to which (&#x60;fromVersion&#x60; null when the label was set, &#x60;toVersion&#x60; null when it was removed). This is the console&#39;s view of a prompt; agents fetch a prompt&#39;s content from the prompts service.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<PromptRecord> response = formyl.getPromptRecordWithHttpInfo(name, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getPromptRecord");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptRecordRequest | [**APIgetPromptRecordRequest**](DefaultApi.md#APIgetPromptRecordRequest)|-|-|

### Return type

ApiResponse<[**PromptRecord**](PromptRecord.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The record. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |


<a id="APIgetPromptRecordRequest"></a>
## APIgetPromptRecordRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## getPromptVersion

> PromptVersion getPromptVersion(getPromptVersionRequest)

One version of a prompt

Needs the &#x60;read&#x60; scope. 404 &#x60;unknown_version&#x60; for a number the prompt hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        Long version = 56L; // Long | The version's number; anything but an integer of at least 1 is 400 `bad_request`.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            PromptVersion result = formyl.getPromptVersion(name, version, project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getPromptVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptVersionRequest | [**APIgetPromptVersionRequest**](DefaultApi.md#APIgetPromptVersionRequest)|-|-|

### Return type

[**PromptVersion**](PromptVersion.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The version. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |

## getPromptVersionWithHttpInfo

> ApiResponse<PromptVersion> getPromptVersionWithHttpInfo(getPromptVersionRequest)

One version of a prompt

Needs the &#x60;read&#x60; scope. 404 &#x60;unknown_version&#x60; for a number the prompt hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        Long version = 56L; // Long | The version's number; anything but an integer of at least 1 is 400 `bad_request`.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<PromptVersion> response = formyl.getPromptVersionWithHttpInfo(name, version, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getPromptVersion");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getPromptVersionRequest | [**APIgetPromptVersionRequest**](DefaultApi.md#APIgetPromptVersionRequest)|-|-|

### Return type

ApiResponse<[**PromptVersion**](PromptVersion.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The version. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |


<a id="APIgetPromptVersionRequest"></a>
## APIgetPromptVersionRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **version** | **Long** | The version&#39;s number; anything but an integer of at least 1 is 400 &#x60;bad_request&#x60;. | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## getReviewQueue

> ReviewQueue getReviewQueue(getReviewQueueRequest)

One review queue, with its counts

Needs the &#x60;read&#x60; scope (1.20.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ReviewQueue result = formyl.getReviewQueue(queueId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getReviewQueueRequest | [**APIgetReviewQueueRequest**](DefaultApi.md#APIgetReviewQueueRequest)|-|-|

### Return type

[**ReviewQueue**](ReviewQueue.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The queue. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getReviewQueueWithHttpInfo

> ApiResponse<ReviewQueue> getReviewQueueWithHttpInfo(getReviewQueueRequest)

One review queue, with its counts

Needs the &#x60;read&#x60; scope (1.20.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ReviewQueue> response = formyl.getReviewQueueWithHttpInfo(queueId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getReviewQueue");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getReviewQueueRequest | [**APIgetReviewQueueRequest**](DefaultApi.md#APIgetReviewQueueRequest)|-|-|

### Return type

ApiResponse<[**ReviewQueue**](ReviewQueue.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The queue. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetReviewQueueRequest"></a>
## APIgetReviewQueueRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **queueId** | **UUID** |  | |



## getRun

> RunDetail getRun(getRunRequest)

One run, with how many outputs it has

Needs the &#x60;read&#x60; scope. Since 1.17.0 it also answers the run&#39;s &#x60;judgeCost&#x60;, and since 1.66.0 its &#x60;traceLinks&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        try {
            RunDetail result = formyl.getRun(runId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getRunRequest | [**APIgetRunRequest**](DefaultApi.md#APIgetRunRequest)|-|-|

### Return type

[**RunDetail**](RunDetail.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The run. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## getRunWithHttpInfo

> ApiResponse<RunDetail> getRunWithHttpInfo(getRunRequest)

One run, with how many outputs it has

Needs the &#x60;read&#x60; scope. Since 1.17.0 it also answers the run&#39;s &#x60;judgeCost&#x60;, and since 1.66.0 its &#x60;traceLinks&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<RunDetail> response = formyl.getRunWithHttpInfo(runId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getRun");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getRunRequest | [**APIgetRunRequest**](DefaultApi.md#APIgetRunRequest)|-|-|

### Return type

ApiResponse<[**RunDetail**](RunDetail.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The run. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIgetRunRequest"></a>
## APIgetRunRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |



## getSetup

> GetSetup200Response getSetup()

How far the workspace&#39;s setup has got

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            GetSetup200Response result = formyl.getSetup();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getSetup");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**GetSetup200Response**](GetSetup200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each setup step, with when it happened or null. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## getSetupWithHttpInfo

> ApiResponse<GetSetup200Response> getSetupWithHttpInfo()

How far the workspace&#39;s setup has got

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<GetSetup200Response> response = formyl.getSetupWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getSetup");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**GetSetup200Response**](GetSetup200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each setup step, with when it happened or null. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## getTrace

> GetTrace200Response getTrace(getTraceRequest)

One trace, its summary and its spans as a tree

Needs the &#x60;read&#x60; scope. A trace another workspace or project holds answers exactly as one nobody holds: 404 not_found.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String traceId = "traceId_example"; // String | 
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        Long startUs = 56L; // Long | The trace's start (its TraceSummary's startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace's retention (at least 30 days; 1.41.0).
        try {
            GetTrace200Response result = formyl.getTrace(traceId, project, startUs);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getTrace");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getTraceRequest | [**APIgetTraceRequest**](DefaultApi.md#APIgetTraceRequest)|-|-|

### Return type

[**GetTrace200Response**](GetTrace200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The trace. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## getTraceWithHttpInfo

> ApiResponse<GetTrace200Response> getTraceWithHttpInfo(getTraceRequest)

One trace, its summary and its spans as a tree

Needs the &#x60;read&#x60; scope. A trace another workspace or project holds answers exactly as one nobody holds: 404 not_found.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String traceId = "traceId_example"; // String | 
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        Long startUs = 56L; // Long | The trace's start (its TraceSummary's startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace's retention (at least 30 days; 1.41.0).
        try {
            ApiResponse<GetTrace200Response> response = formyl.getTraceWithHttpInfo(traceId, project, startUs);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getTrace");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getTraceRequest | [**APIgetTraceRequest**](DefaultApi.md#APIgetTraceRequest)|-|-|

### Return type

ApiResponse<[**GetTrace200Response**](GetTrace200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The trace. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIgetTraceRequest"></a>
## APIgetTraceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **traceId** | **String** |  | |
| **project** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **startUs** | **Long** | The trace&#39;s start (its TraceSummary&#39;s startUs), when known: the trace is then looked for in the hour around it first, rather than back from now through the workspace&#39;s retention (at least 30 days; 1.41.0). | [optional] |



## getWorkspaceUsage

> WorkspaceUsage getWorkspaceUsage(getWorkspaceUsageRequest)

The workspace&#39;s plan, its limits and its usage

Needs the &#x60;read&#x60; scope. 1.40.0. Any member&#39;s session or a key, a key limited to a project included; the workspace is the caller&#39;s own, never one the request names. It answers the plan and how the workspace stands, the limits a person reads, and the period: Team&#39;s billing period, or the calendar month (UTC) for Free, a Team at no charge, a lapsed Team and a workspace in early access, whose caps and ceilings are counted by it. &#x60;periodSpans&#x60; and &#x60;refusedSpans&#x60; are the period&#39;s, and &#x60;monthSpans&#x60; the calendar month&#39;s (Team&#39;s ceiling is the month&#39;s). They are counted from the hourly usage, so they are up to an hour behind ingest, whose own count is the one a cap is held to. &#x60;days&#x60; are the days of usage recorded in &#x60;from&#x60; to &#x60;to&#x60;: at most 90 days (else 400 &#x60;range_too_long&#x60;), by default the period&#39;s first day (at most 90 days back) to today.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        LocalDate from = LocalDate.now(); // LocalDate | The first day of `days`, yyyy-mm-dd (UTC). Defaults to the period's first day.
        LocalDate to = LocalDate.now(); // LocalDate | The last day of `days`, yyyy-mm-dd (UTC). Defaults to today.
        try {
            WorkspaceUsage result = formyl.getWorkspaceUsage(from, to);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling getWorkspaceUsage");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getWorkspaceUsageRequest | [**APIgetWorkspaceUsageRequest**](DefaultApi.md#APIgetWorkspaceUsageRequest)|-|-|

### Return type

[**WorkspaceUsage**](WorkspaceUsage.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The workspace&#39;s plan and usage. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## getWorkspaceUsageWithHttpInfo

> ApiResponse<WorkspaceUsage> getWorkspaceUsageWithHttpInfo(getWorkspaceUsageRequest)

The workspace&#39;s plan, its limits and its usage

Needs the &#x60;read&#x60; scope. 1.40.0. Any member&#39;s session or a key, a key limited to a project included; the workspace is the caller&#39;s own, never one the request names. It answers the plan and how the workspace stands, the limits a person reads, and the period: Team&#39;s billing period, or the calendar month (UTC) for Free, a Team at no charge, a lapsed Team and a workspace in early access, whose caps and ceilings are counted by it. &#x60;periodSpans&#x60; and &#x60;refusedSpans&#x60; are the period&#39;s, and &#x60;monthSpans&#x60; the calendar month&#39;s (Team&#39;s ceiling is the month&#39;s). They are counted from the hourly usage, so they are up to an hour behind ingest, whose own count is the one a cap is held to. &#x60;days&#x60; are the days of usage recorded in &#x60;from&#x60; to &#x60;to&#x60;: at most 90 days (else 400 &#x60;range_too_long&#x60;), by default the period&#39;s first day (at most 90 days back) to today.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        LocalDate from = LocalDate.now(); // LocalDate | The first day of `days`, yyyy-mm-dd (UTC). Defaults to the period's first day.
        LocalDate to = LocalDate.now(); // LocalDate | The last day of `days`, yyyy-mm-dd (UTC). Defaults to today.
        try {
            ApiResponse<WorkspaceUsage> response = formyl.getWorkspaceUsageWithHttpInfo(from, to);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling getWorkspaceUsage");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| getWorkspaceUsageRequest | [**APIgetWorkspaceUsageRequest**](DefaultApi.md#APIgetWorkspaceUsageRequest)|-|-|

### Return type

ApiResponse<[**WorkspaceUsage**](WorkspaceUsage.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The workspace&#39;s plan and usage. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


<a id="APIgetWorkspaceUsageRequest"></a>
## APIgetWorkspaceUsageRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **from** | **LocalDate** | The first day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to the period&#39;s first day. | [optional] |
| **to** | **LocalDate** | The last day of &#x60;days&#x60;, yyyy-mm-dd (UTC). Defaults to today. | [optional] |



## listAcceptances

> ListAcceptances200Response listAcceptances(listAcceptancesRequest)

The run&#39;s acceptances, newest first

Needs the &#x60;read&#x60; scope. 1.38.0. Each result of the run that passed without being proven, and why, newest first. A page holds at most &#x60;limit&#x60; acceptances (default 50, at most 100), and fewer when their failures are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. A run holds at most 100. It also answers (1.64.0) the run&#39;s decision records that let something pass (createDecision&#39;s gray &#x60;accepted&#x60;, &#x60;exception&#x60;, &#x60;no_baseline&#x60; and &#x60;warn_mode&#x60;), in this shape and merged newest first, the decision&#39;s ID as &#x60;id&#x60;; one that repeats an acceptance (the same baseline, &#x60;why&#x60;, &#x60;by&#x60; and head commit) is answered once, as the acceptance. A key limited to a project doesn&#39;t see decision records whose baseline run is in another project.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListAcceptances200Response result = formyl.listAcceptances(runId, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listAcceptances");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listAcceptancesRequest | [**APIlistAcceptancesRequest**](DefaultApi.md#APIlistAcceptancesRequest)|-|-|

### Return type

[**ListAcceptances200Response**](ListAcceptances200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s acceptances. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listAcceptancesWithHttpInfo

> ApiResponse<ListAcceptances200Response> listAcceptancesWithHttpInfo(listAcceptancesRequest)

The run&#39;s acceptances, newest first

Needs the &#x60;read&#x60; scope. 1.38.0. Each result of the run that passed without being proven, and why, newest first. A page holds at most &#x60;limit&#x60; acceptances (default 50, at most 100), and fewer when their failures are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null. A run holds at most 100. It also answers (1.64.0) the run&#39;s decision records that let something pass (createDecision&#39;s gray &#x60;accepted&#x60;, &#x60;exception&#x60;, &#x60;no_baseline&#x60; and &#x60;warn_mode&#x60;), in this shape and merged newest first, the decision&#39;s ID as &#x60;id&#x60;; one that repeats an acceptance (the same baseline, &#x60;why&#x60;, &#x60;by&#x60; and head commit) is answered once, as the acceptance. A key limited to a project doesn&#39;t see decision records whose baseline run is in another project.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListAcceptances200Response> response = formyl.listAcceptancesWithHttpInfo(runId, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listAcceptances");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listAcceptancesRequest | [**APIlistAcceptancesRequest**](DefaultApi.md#APIlistAcceptancesRequest)|-|-|

### Return type

ApiResponse<[**ListAcceptances200Response**](ListAcceptances200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s acceptances. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistAcceptancesRequest"></a>
## APIlistAcceptancesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listApiKeys

> ListApiKeys200Response listApiKeys()

The workspace&#39;s API keys, never their secrets

Needs the &#x60;admin&#x60; scope (a session has it).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ListApiKeys200Response result = formyl.listApiKeys();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listApiKeys");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**ListApiKeys200Response**](ListApiKeys200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The keys, newest first. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listApiKeysWithHttpInfo

> ApiResponse<ListApiKeys200Response> listApiKeysWithHttpInfo()

The workspace&#39;s API keys, never their secrets

Needs the &#x60;admin&#x60; scope (a session has it).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<ListApiKeys200Response> response = formyl.listApiKeysWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listApiKeys");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**ListApiKeys200Response**](ListApiKeys200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The keys, newest first. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## listCases

> ListCases200Response listCases(listCasesRequest)

The version&#39;s cases, by key

Needs the &#x60;read&#x60; scope. A page holds at most &#x60;limit&#x60; cases, and fewer when they are large (a page stops at about 8 MiB of cases, and always holds at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListCases200Response result = formyl.listCases(datasetId, version, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listCases");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listCasesRequest | [**APIlistCasesRequest**](DefaultApi.md#APIlistCasesRequest)|-|-|

### Return type

[**ListCases200Response**](ListCases200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listCasesWithHttpInfo

> ApiResponse<ListCases200Response> listCasesWithHttpInfo(listCasesRequest)

The version&#39;s cases, by key

Needs the &#x60;read&#x60; scope. A page holds at most &#x60;limit&#x60; cases, and fewer when they are large (a page stops at about 8 MiB of cases, and always holds at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID datasetId = UUID.randomUUID(); // UUID | 
        Long version = 56L; // Long | The version's number.
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListCases200Response> response = formyl.listCasesWithHttpInfo(datasetId, version, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listCases");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listCasesRequest | [**APIlistCasesRequest**](DefaultApi.md#APIlistCasesRequest)|-|-|

### Return type

ApiResponse<[**ListCases200Response**](ListCases200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of cases. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistCasesRequest"></a>
## APIlistCasesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **datasetId** | **UUID** |  | |
| **version** | **Long** | The version&#39;s number. | |
| **limit** | **Long** |  | [optional] [default to 100] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listComparableRuns

> ComparableRuns listComparableRuns(listComparableRunsRequest)

The runs of the run&#39;s dataset, and whether each can be compared with it

1.58.0. Needs the &#x60;read&#x60; scope. The runs of the run&#39;s dataset, every version, newest first, not the run itself and not a deleted one. Each answers its &#x60;caseCount&#x60;, whether it is &#x60;comparable&#x60; with this run (the same dataset version, and not failed) and &#x60;reasons&#x60; when it isn&#39;t, one of &#x60;other_version&#x60;, &#x60;other_dataset&#x60;, &#x60;other_project&#x60; or &#x60;failed&#x60;. A run that is still running or has no completed output is listed as comparable. A reason is a plain string, not an enum: show one you don&#39;t know as it is. &#x60;comparable&#x3D;true&#x60; or &#x60;false&#x60; lists only those that are or aren&#39;t.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Boolean comparable = true; // Boolean | `true` for the runs that can be compared, `false` for those that can't. Both when left out.
        String branch = "branch_example"; // String | Only the runs of this git branch.
        RunStatus status = RunStatus.fromValue("running"); // RunStatus | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ComparableRuns result = formyl.listComparableRuns(runId, comparable, branch, status, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listComparableRuns");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listComparableRunsRequest | [**APIlistComparableRunsRequest**](DefaultApi.md#APIlistComparableRunsRequest)|-|-|

### Return type

[**ComparableRuns**](ComparableRuns.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s dataset&#39;s runs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listComparableRunsWithHttpInfo

> ApiResponse<ComparableRuns> listComparableRunsWithHttpInfo(listComparableRunsRequest)

The runs of the run&#39;s dataset, and whether each can be compared with it

1.58.0. Needs the &#x60;read&#x60; scope. The runs of the run&#39;s dataset, every version, newest first, not the run itself and not a deleted one. Each answers its &#x60;caseCount&#x60;, whether it is &#x60;comparable&#x60; with this run (the same dataset version, and not failed) and &#x60;reasons&#x60; when it isn&#39;t, one of &#x60;other_version&#x60;, &#x60;other_dataset&#x60;, &#x60;other_project&#x60; or &#x60;failed&#x60;. A run that is still running or has no completed output is listed as comparable. A reason is a plain string, not an enum: show one you don&#39;t know as it is. &#x60;comparable&#x3D;true&#x60; or &#x60;false&#x60; lists only those that are or aren&#39;t.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Boolean comparable = true; // Boolean | `true` for the runs that can be compared, `false` for those that can't. Both when left out.
        String branch = "branch_example"; // String | Only the runs of this git branch.
        RunStatus status = RunStatus.fromValue("running"); // RunStatus | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ComparableRuns> response = formyl.listComparableRunsWithHttpInfo(runId, comparable, branch, status, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listComparableRuns");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listComparableRunsRequest | [**APIlistComparableRunsRequest**](DefaultApi.md#APIlistComparableRunsRequest)|-|-|

### Return type

ApiResponse<[**ComparableRuns**](ComparableRuns.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s dataset&#39;s runs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistComparableRunsRequest"></a>
## APIlistComparableRunsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **comparable** | **Boolean** | &#x60;true&#x60; for the runs that can be compared, &#x60;false&#x60; for those that can&#39;t. Both when left out. | [optional] |
| **branch** | **String** | Only the runs of this git branch. | [optional] |
| **status** | [**RunStatus**](.md) |  | [optional] [enum: running, finished, failed] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listComputeMachines

> ListComputeMachines200Response listComputeMachines()

The workspace&#39;s machines rented by the hour, each with its models and latest periods

Needs the &#x60;read&#x60; scope (1.48.0). The workspace&#39;s live machines, by name: a machine a team rents by the hour to serve its own models, the models it serves (&#x60;{provider, model}&#x60;, matched to calls as a workspace price is: the model as sent, an alias, or the model without a trailing date suffix) and when it ran, each running period with its hourly rate. Each carries its last 100 periods, newest first (&#x60;morePeriods&#x60; when it has more: listComputePeriods pages them). A key limited to a project may read it, as listPrices (machines are the workspace&#39;s). A machine&#39;s calls are not priced by it yet: a later version shares its hourly cost among the calls in flight on it, once each hour has closed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ListComputeMachines200Response result = formyl.listComputeMachines();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listComputeMachines");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**ListComputeMachines200Response**](ListComputeMachines200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The machines. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listComputeMachinesWithHttpInfo

> ApiResponse<ListComputeMachines200Response> listComputeMachinesWithHttpInfo()

The workspace&#39;s machines rented by the hour, each with its models and latest periods

Needs the &#x60;read&#x60; scope (1.48.0). The workspace&#39;s live machines, by name: a machine a team rents by the hour to serve its own models, the models it serves (&#x60;{provider, model}&#x60;, matched to calls as a workspace price is: the model as sent, an alias, or the model without a trailing date suffix) and when it ran, each running period with its hourly rate. Each carries its last 100 periods, newest first (&#x60;morePeriods&#x60; when it has more: listComputePeriods pages them). A key limited to a project may read it, as listPrices (machines are the workspace&#39;s). A machine&#39;s calls are not priced by it yet: a later version shares its hourly cost among the calls in flight on it, once each hour has closed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<ListComputeMachines200Response> response = formyl.listComputeMachinesWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listComputeMachines");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**ListComputeMachines200Response**](ListComputeMachines200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The machines. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## listComputePeriods

> ListComputePeriods200Response listComputePeriods(listComputePeriodsRequest)

A machine&#39;s running periods, newest first

Needs the &#x60;read&#x60; scope (1.48.0). Every period of one of the workspace&#39;s live machines, newest first (by &#x60;from&#x60;), &#x60;limit&#x60; a page; follow &#x60;nextCursor&#x60; until it is null. 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListComputePeriods200Response result = formyl.listComputePeriods(machineId, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listComputePeriods");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listComputePeriodsRequest | [**APIlistComputePeriodsRequest**](DefaultApi.md#APIlistComputePeriodsRequest)|-|-|

### Return type

[**ListComputePeriods200Response**](ListComputePeriods200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the periods. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listComputePeriodsWithHttpInfo

> ApiResponse<ListComputePeriods200Response> listComputePeriodsWithHttpInfo(listComputePeriodsRequest)

A machine&#39;s running periods, newest first

Needs the &#x60;read&#x60; scope (1.48.0). Every period of one of the workspace&#39;s live machines, newest first (by &#x60;from&#x60;), &#x60;limit&#x60; a page; follow &#x60;nextCursor&#x60; until it is null. 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListComputePeriods200Response> response = formyl.listComputePeriodsWithHttpInfo(machineId, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listComputePeriods");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listComputePeriodsRequest | [**APIlistComputePeriodsRequest**](DefaultApi.md#APIlistComputePeriodsRequest)|-|-|

### Return type

ApiResponse<[**ListComputePeriods200Response**](ListComputePeriods200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the periods. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistComputePeriodsRequest"></a>
## APIlistComputePeriodsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listConversations

> ListConversations200Response listConversations(listConversationsRequest)

The project&#39;s conversations in the window, latest activity first

Needs the &#x60;read&#x60; scope. The window&#39;s traces grouped by their conversation ID; traces with none are left out.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListConversations200Response result = formyl.listConversations(project, from, to, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listConversations");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listConversationsRequest | [**APIlistConversationsRequest**](DefaultApi.md#APIlistConversationsRequest)|-|-|

### Return type

[**ListConversations200Response**](ListConversations200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of conversations. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## listConversationsWithHttpInfo

> ApiResponse<ListConversations200Response> listConversationsWithHttpInfo(listConversationsRequest)

The project&#39;s conversations in the window, latest activity first

Needs the &#x60;read&#x60; scope. The window&#39;s traces grouped by their conversation ID; traces with none are left out.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListConversations200Response> response = formyl.listConversationsWithHttpInfo(project, from, to, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listConversations");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listConversationsRequest | [**APIlistConversationsRequest**](DefaultApi.md#APIlistConversationsRequest)|-|-|

### Return type

ApiResponse<[**ListConversations200Response**](ListConversations200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of conversations. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIlistConversationsRequest"></a>
## APIlistConversationsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **OffsetDateTime** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **OffsetDateTime** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listDatasets

> ListDatasets200Response listDatasets(listDatasetsRequest)

The project&#39;s datasets, oldest first, each with its versions

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ListDatasets200Response result = formyl.listDatasets(project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listDatasets");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listDatasetsRequest | [**APIlistDatasetsRequest**](DefaultApi.md#APIlistDatasetsRequest)|-|-|

### Return type

[**ListDatasets200Response**](ListDatasets200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The datasets. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listDatasetsWithHttpInfo

> ApiResponse<ListDatasets200Response> listDatasetsWithHttpInfo(listDatasetsRequest)

The project&#39;s datasets, oldest first, each with its versions

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<ListDatasets200Response> response = formyl.listDatasetsWithHttpInfo(project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listDatasets");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listDatasetsRequest | [**APIlistDatasetsRequest**](DefaultApi.md#APIlistDatasetsRequest)|-|-|

### Return type

ApiResponse<[**ListDatasets200Response**](ListDatasets200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The datasets. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistDatasetsRequest"></a>
## APIlistDatasetsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## listDecisions

> DecisionsPage listDecisions(listDecisionsRequest)

The run&#39;s decision records, newest first

Needs the &#x60;read&#x60; scope. 1.64.0. The decisions formyl&#39;s checks recorded on the run (the candidate each was made for), newest first, each as a summary: without its comparison&#39;s body or its policy files&#39; text, which getDecision answers. A page holds at most &#x60;limit&#x60; records (default 20, at most 100), and fewer when they are large (always at least one); follow &#x60;nextCursor&#x60; until it is null. A run holds at most 100. It answers whether recording is on or off. A key limited to a project doesn&#39;t see records whose baseline run is in another project.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            DecisionsPage result = formyl.listDecisions(runId, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listDecisions");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listDecisionsRequest | [**APIlistDecisionsRequest**](DefaultApi.md#APIlistDecisionsRequest)|-|-|

### Return type

[**DecisionsPage**](DecisionsPage.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s decision records. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listDecisionsWithHttpInfo

> ApiResponse<DecisionsPage> listDecisionsWithHttpInfo(listDecisionsRequest)

The run&#39;s decision records, newest first

Needs the &#x60;read&#x60; scope. 1.64.0. The decisions formyl&#39;s checks recorded on the run (the candidate each was made for), newest first, each as a summary: without its comparison&#39;s body or its policy files&#39; text, which getDecision answers. A page holds at most &#x60;limit&#x60; records (default 20, at most 100), and fewer when they are large (always at least one); follow &#x60;nextCursor&#x60; until it is null. A run holds at most 100. It answers whether recording is on or off. A key limited to a project doesn&#39;t see records whose baseline run is in another project.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<DecisionsPage> response = formyl.listDecisionsWithHttpInfo(runId, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listDecisions");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listDecisionsRequest | [**APIlistDecisionsRequest**](DefaultApi.md#APIlistDecisionsRequest)|-|-|

### Return type

ApiResponse<[**DecisionsPage**](DecisionsPage.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of the run&#39;s decision records. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistDecisionsRequest"></a>
## APIlistDecisionsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **limit** | **Long** |  | [optional] [default to 20] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listMetrics

> ProjectMetrics listMetrics(listMetricsRequest)

A project&#39;s metrics and their directions

Needs the &#x60;read&#x60; scope (1.51.0). Each metric name on the outputs sampled from the project&#39;s 100 latest runs that are not deleted (the first 200 outputs of each, by case key and trial, those completed &#x60;ok&#x60;), and every name the project has declared, by name in code-unit order: its declaration (&#x60;direction&#x60;, &#x60;unit&#x60;, &#x60;setBy&#x60;, &#x60;setAt&#x60;; null when there is none), where a comparison takes its direction from (&#x60;source&#x60;: &#x60;declared&#x60;, &#x60;name&#x60; or &#x60;unset&#x60;), and the direction its name alone gives (&#x60;guessed&#x60;, null when the name isn&#39;t clear; getComparison&#39;s description has the rule). &#x60;agent_error_rate&#x60;, built in and fixed at lower, isn&#39;t listed. A metric only on outputs outside the sample isn&#39;t listed, and can still be declared by name (&#x60;setMetric&#x60;). A project of another workspace, or one being deleted, is 404 &#x60;unknown_project&#x60;; a key limited to another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        try {
            ProjectMetrics result = formyl.listMetrics(project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listMetrics");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listMetricsRequest | [**APIlistMetricsRequest**](DefaultApi.md#APIlistMetricsRequest)|-|-|

### Return type

[**ProjectMetrics**](ProjectMetrics.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project&#39;s metrics. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listMetricsWithHttpInfo

> ApiResponse<ProjectMetrics> listMetricsWithHttpInfo(listMetricsRequest)

A project&#39;s metrics and their directions

Needs the &#x60;read&#x60; scope (1.51.0). Each metric name on the outputs sampled from the project&#39;s 100 latest runs that are not deleted (the first 200 outputs of each, by case key and trial, those completed &#x60;ok&#x60;), and every name the project has declared, by name in code-unit order: its declaration (&#x60;direction&#x60;, &#x60;unit&#x60;, &#x60;setBy&#x60;, &#x60;setAt&#x60;; null when there is none), where a comparison takes its direction from (&#x60;source&#x60;: &#x60;declared&#x60;, &#x60;name&#x60; or &#x60;unset&#x60;), and the direction its name alone gives (&#x60;guessed&#x60;, null when the name isn&#39;t clear; getComparison&#39;s description has the rule). &#x60;agent_error_rate&#x60;, built in and fixed at lower, isn&#39;t listed. A metric only on outputs outside the sample isn&#39;t listed, and can still be declared by name (&#x60;setMetric&#x60;). A project of another workspace, or one being deleted, is 404 &#x60;unknown_project&#x60;; a key limited to another project is 403 &#x60;forbidden_project&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        try {
            ApiResponse<ProjectMetrics> response = formyl.listMetricsWithHttpInfo(project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listMetrics");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listMetricsRequest | [**APIlistMetricsRequest**](DefaultApi.md#APIlistMetricsRequest)|-|-|

### Return type

ApiResponse<[**ProjectMetrics**](ProjectMetrics.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The project&#39;s metrics. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistMetricsRequest"></a>
## APIlistMetricsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or ID. | |



## listOutputs

> ListOutputs200Response listOutputs(listOutputsRequest)

The run&#39;s outputs, by case key and trial

Needs the &#x60;read&#x60; scope. Reserved outputs not yet completed are listed with &#x60;status&#x60; null: with the version&#39;s cases and the run&#39;s trials, they tell a resumed run which (case, trial) pairs are left. A page holds at most &#x60;limit&#x60; outputs, and fewer when they are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListOutputs200Response result = formyl.listOutputs(runId, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listOutputsRequest | [**APIlistOutputsRequest**](DefaultApi.md#APIlistOutputsRequest)|-|-|

### Return type

[**ListOutputs200Response**](ListOutputs200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of outputs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## listOutputsWithHttpInfo

> ApiResponse<ListOutputs200Response> listOutputsWithHttpInfo(listOutputsRequest)

The run&#39;s outputs, by case key and trial

Needs the &#x60;read&#x60; scope. Reserved outputs not yet completed are listed with &#x60;status&#x60; null: with the version&#39;s cases and the run&#39;s trials, they tell a resumed run which (case, trial) pairs are left. A page holds at most &#x60;limit&#x60; outputs, and fewer when they are large (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListOutputs200Response> response = formyl.listOutputsWithHttpInfo(runId, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listOutputs");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listOutputsRequest | [**APIlistOutputsRequest**](DefaultApi.md#APIlistOutputsRequest)|-|-|

### Return type

ApiResponse<[**ListOutputs200Response**](ListOutputs200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of outputs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIlistOutputsRequest"></a>
## APIlistOutputsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **limit** | **Long** |  | [optional] [default to 100] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listPairings

> ListPairings200Response listPairings(listPairingsRequest)

The project&#39;s pairings, newest first

Needs the &#x60;read&#x60; scope (1.19.0). Each with its counts, status and judge cost, derived now, as &#x60;getPairing&#x60; answers it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        UUID baseline = UUID.randomUUID(); // UUID | Only the pairings of this baseline run.
        UUID candidate = UUID.randomUUID(); // UUID | Only the pairings of this candidate run.
        UUID scorer = UUID.randomUUID(); // UUID | Only the pairings of this pairwise scorer.
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListPairings200Response result = formyl.listPairings(project, baseline, candidate, scorer, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listPairings");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPairingsRequest | [**APIlistPairingsRequest**](DefaultApi.md#APIlistPairingsRequest)|-|-|

### Return type

[**ListPairings200Response**](ListPairings200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of pairings. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listPairingsWithHttpInfo

> ApiResponse<ListPairings200Response> listPairingsWithHttpInfo(listPairingsRequest)

The project&#39;s pairings, newest first

Needs the &#x60;read&#x60; scope (1.19.0). Each with its counts, status and judge cost, derived now, as &#x60;getPairing&#x60; answers it.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        UUID baseline = UUID.randomUUID(); // UUID | Only the pairings of this baseline run.
        UUID candidate = UUID.randomUUID(); // UUID | Only the pairings of this candidate run.
        UUID scorer = UUID.randomUUID(); // UUID | Only the pairings of this pairwise scorer.
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListPairings200Response> response = formyl.listPairingsWithHttpInfo(project, baseline, candidate, scorer, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listPairings");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPairingsRequest | [**APIlistPairingsRequest**](DefaultApi.md#APIlistPairingsRequest)|-|-|

### Return type

ApiResponse<[**ListPairings200Response**](ListPairings200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of pairings. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistPairingsRequest"></a>
## APIlistPairingsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **baseline** | **UUID** | Only the pairings of this baseline run. | [optional] |
| **candidate** | **UUID** | Only the pairings of this candidate run. | [optional] |
| **scorer** | **UUID** | Only the pairings of this pairwise scorer. | [optional] |
| **limit** | **Long** |  | [optional] [default to 20] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listPricedModels

> PricedModelListing listPricedModels(listPricedModelsRequest)

The models a call to a provider can be priced by now, built-in and the workspace&#39;s own

Needs the &#x60;read&#x60; scope (1.31.0). The models of &#x60;provider&#x60; with a price that applies to a call starting now: formyl&#39;s built-in table&#39;s and the workspace&#39;s own (setPrice), by the provider names the prices rule matches a call&#39;s provider by (its name lowercased, then the table&#39;s vendor name for it, such as &#x60;google&#x60; for &#x60;gcp.gemini&#x60;). Each model once, &#x60;source&#x60; &#x60;workspace&#x60; where a call of it is priced by one of the workspace&#39;s own prices (it wins over the built-in one; an own price of another model naming it as an alias counts), else &#x60;builtin&#x60;, with the aliases of the version in force (at most 20); a price set only for a later date is listed once it applies. By model name, at most 1,200. The console&#39;s Playground lists them as its Model field&#39;s choices, so a model picked has a known price; a model not listed can still be called. A key limited to a project may read it, as listPrices (prices are the workspace&#39;s).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String provider = "provider_example"; // String | As a model key names it (`openai`, `anthropic`, `google`, `openai_compatible`), or as a trace does (`vllm`).
        try {
            PricedModelListing result = formyl.listPricedModels(provider);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listPricedModels");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPricedModelsRequest | [**APIlistPricedModelsRequest**](DefaultApi.md#APIlistPricedModelsRequest)|-|-|

### Return type

[**PricedModelListing**](PricedModelListing.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The models, by name. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listPricedModelsWithHttpInfo

> ApiResponse<PricedModelListing> listPricedModelsWithHttpInfo(listPricedModelsRequest)

The models a call to a provider can be priced by now, built-in and the workspace&#39;s own

Needs the &#x60;read&#x60; scope (1.31.0). The models of &#x60;provider&#x60; with a price that applies to a call starting now: formyl&#39;s built-in table&#39;s and the workspace&#39;s own (setPrice), by the provider names the prices rule matches a call&#39;s provider by (its name lowercased, then the table&#39;s vendor name for it, such as &#x60;google&#x60; for &#x60;gcp.gemini&#x60;). Each model once, &#x60;source&#x60; &#x60;workspace&#x60; where a call of it is priced by one of the workspace&#39;s own prices (it wins over the built-in one; an own price of another model naming it as an alias counts), else &#x60;builtin&#x60;, with the aliases of the version in force (at most 20); a price set only for a later date is listed once it applies. By model name, at most 1,200. The console&#39;s Playground lists them as its Model field&#39;s choices, so a model picked has a known price; a model not listed can still be called. A key limited to a project may read it, as listPrices (prices are the workspace&#39;s).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String provider = "provider_example"; // String | As a model key names it (`openai`, `anthropic`, `google`, `openai_compatible`), or as a trace does (`vllm`).
        try {
            ApiResponse<PricedModelListing> response = formyl.listPricedModelsWithHttpInfo(provider);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listPricedModels");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPricedModelsRequest | [**APIlistPricedModelsRequest**](DefaultApi.md#APIlistPricedModelsRequest)|-|-|

### Return type

ApiResponse<[**PricedModelListing**](PricedModelListing.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The models, by name. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


<a id="APIlistPricedModelsRequest"></a>
## APIlistPricedModelsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **provider** | **String** | As a model key names it (&#x60;openai&#x60;, &#x60;anthropic&#x60;, &#x60;google&#x60;, &#x60;openai_compatible&#x60;), or as a trace does (&#x60;vllm&#x60;). | |



## listPrices

> PriceListing listPrices(listPricesRequest)

The models a project used lately, each with the price that applies and its source

Needs the &#x60;read&#x60; scope. Every model the project&#39;s calls used in the last 30 days (from its traces&#39; summaries), with its calls and unpriced calls, the price a call of it would be priced by now and that price&#39;s source: &#x60;workspace&#x60; (the workspace&#39;s own, setPrice), &#x60;builtin&#x60; (formyl&#39;s table) or &#x60;none&#x60;. Also the workspace&#39;s own prices of models no call used (with &#x60;calls&#x60; 0), and for each the workspace&#39;s versions set for a later date (&#x60;upcoming&#x60;). Unpriced models first (&#x60;source&#x60; none), then by unpriced calls, by calls, then by provider and model; at most 1,000 (&#x60;truncated&#x60; past that). A price applies by the prices rule: the workspace&#39;s own before the built-in table, by the model as sent, an alias or the model without a trailing date suffix; with tiers, by the call&#39;s input tokens. While the trace reads can&#39;t be answered (during a deploy, say) the answer is 503 &#x60;unavailable&#x60;, never a list without the models used.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            PriceListing result = formyl.listPrices(project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listPrices");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPricesRequest | [**APIlistPricesRequest**](DefaultApi.md#APIlistPricesRequest)|-|-|

### Return type

[**PriceListing**](PriceListing.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The models and their prices. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## listPricesWithHttpInfo

> ApiResponse<PriceListing> listPricesWithHttpInfo(listPricesRequest)

The models a project used lately, each with the price that applies and its source

Needs the &#x60;read&#x60; scope. Every model the project&#39;s calls used in the last 30 days (from its traces&#39; summaries), with its calls and unpriced calls, the price a call of it would be priced by now and that price&#39;s source: &#x60;workspace&#x60; (the workspace&#39;s own, setPrice), &#x60;builtin&#x60; (formyl&#39;s table) or &#x60;none&#x60;. Also the workspace&#39;s own prices of models no call used (with &#x60;calls&#x60; 0), and for each the workspace&#39;s versions set for a later date (&#x60;upcoming&#x60;). Unpriced models first (&#x60;source&#x60; none), then by unpriced calls, by calls, then by provider and model; at most 1,000 (&#x60;truncated&#x60; past that). A price applies by the prices rule: the workspace&#39;s own before the built-in table, by the model as sent, an alias or the model without a trailing date suffix; with tiers, by the call&#39;s input tokens. While the trace reads can&#39;t be answered (during a deploy, say) the answer is 503 &#x60;unavailable&#x60;, never a list without the models used.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<PriceListing> response = formyl.listPricesWithHttpInfo(project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listPrices");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPricesRequest | [**APIlistPricesRequest**](DefaultApi.md#APIlistPricesRequest)|-|-|

### Return type

ApiResponse<[**PriceListing**](PriceListing.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The models and their prices. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIlistPricesRequest"></a>
## APIlistPricesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## listProjects

> ListProjects200Response listProjects()

The workspace&#39;s projects

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ListProjects200Response result = formyl.listProjects();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listProjects");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**ListProjects200Response**](ListProjects200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The projects, oldest first. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listProjectsWithHttpInfo

> ApiResponse<ListProjects200Response> listProjectsWithHttpInfo()

The workspace&#39;s projects

Needs the &#x60;read&#x60; scope.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<ListProjects200Response> response = formyl.listProjectsWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listProjects");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**ListProjects200Response**](ListProjects200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The projects, oldest first. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## listPromptVersions

> ListPromptVersions200Response listPromptVersions(listPromptVersionsRequest)

A prompt&#39;s versions, newest first

Needs the &#x60;read&#x60; scope. A page at a time: at most &#x60;limit&#x60; (1 to 50, default 20); &#x60;nextCursor&#x60; is null on the last page.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListPromptVersions200Response result = formyl.listPromptVersions(name, project, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listPromptVersions");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPromptVersionsRequest | [**APIlistPromptVersionsRequest**](DefaultApi.md#APIlistPromptVersionsRequest)|-|-|

### Return type

[**ListPromptVersions200Response**](ListPromptVersions200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The versions. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |

## listPromptVersionsWithHttpInfo

> ApiResponse<ListPromptVersions200Response> listPromptVersionsWithHttpInfo(listPromptVersionsRequest)

A prompt&#39;s versions, newest first

Needs the &#x60;read&#x60; scope. A page at a time: at most &#x60;limit&#x60; (1 to 50, default 20); &#x60;nextCursor&#x60; is null on the last page.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListPromptVersions200Response> response = formyl.listPromptVersionsWithHttpInfo(name, project, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listPromptVersions");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPromptVersionsRequest | [**APIlistPromptVersionsRequest**](DefaultApi.md#APIlistPromptVersionsRequest)|-|-|

### Return type

ApiResponse<[**ListPromptVersions200Response**](ListPromptVersions200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The versions. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |


<a id="APIlistPromptVersionsRequest"></a>
## APIlistPromptVersionsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **limit** | **Long** |  | [optional] [default to 20] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listPrompts

> ListPrompts200Response listPrompts(listPromptsRequest)

The project&#39;s prompts by name, each with its newest version and its labels

Needs the &#x60;read&#x60; scope. The project&#39;s prompts (not those deleted), by name, a page at a time: at most &#x60;limit&#x60; (1 to 200, default 50); &#x60;nextCursor&#x60; is null on the last page.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListPrompts200Response result = formyl.listPrompts(project, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listPrompts");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPromptsRequest | [**APIlistPromptsRequest**](DefaultApi.md#APIlistPromptsRequest)|-|-|

### Return type

[**ListPrompts200Response**](ListPrompts200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The prompts. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listPromptsWithHttpInfo

> ApiResponse<ListPrompts200Response> listPromptsWithHttpInfo(listPromptsRequest)

The project&#39;s prompts by name, each with its newest version and its labels

Needs the &#x60;read&#x60; scope. The project&#39;s prompts (not those deleted), by name, a page at a time: at most &#x60;limit&#x60; (1 to 200, default 50); &#x60;nextCursor&#x60; is null on the last page.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListPrompts200Response> response = formyl.listPromptsWithHttpInfo(project, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listPrompts");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listPromptsRequest | [**APIlistPromptsRequest**](DefaultApi.md#APIlistPromptsRequest)|-|-|

### Return type

ApiResponse<[**ListPrompts200Response**](ListPrompts200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The prompts. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistPromptsRequest"></a>
## APIlistPromptsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listProviderKeys

> ListProviderKeys200Response listProviderKeys()

The workspace&#39;s provider keys, never the keys themselves

Needs the &#x60;read&#x60; scope; any member, and any key, a key limited to a project included (a project&#39;s judges pick a key of the workspace). The workspace&#39;s keys, oldest first, each with its name, provider, base URL, last four characters and when it was made and last used (by a judge, or from 1.25.0 the playground). A key itself is never answered after it is saved.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ListProviderKeys200Response result = formyl.listProviderKeys();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listProviderKeys");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**ListProviderKeys200Response**](ListProviderKeys200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The keys. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listProviderKeysWithHttpInfo

> ApiResponse<ListProviderKeys200Response> listProviderKeysWithHttpInfo()

The workspace&#39;s provider keys, never the keys themselves

Needs the &#x60;read&#x60; scope; any member, and any key, a key limited to a project included (a project&#39;s judges pick a key of the workspace). The workspace&#39;s keys, oldest first, each with its name, provider, base URL, last four characters and when it was made and last used (by a judge, or from 1.25.0 the playground). A key itself is never answered after it is saved.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<ListProviderKeys200Response> response = formyl.listProviderKeysWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listProviderKeys");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**ListProviderKeys200Response**](ListProviderKeys200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The keys. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## listRepricings

> RepricingListing listRepricings()

The workspace&#39;s repricings of its stored spans, pending ones first

Needs the &#x60;read&#x60; scope. A price change (setPrice, deletePrice) or a change to formyl&#39;s built-in table reprices the workspace&#39;s stored spans of the model from &#x60;appliesFrom&#x60; on, within the retention, in the background: a compactor run every 15 minutes rewrites their cost and their traces&#39; totals. Spans whose sender reported a cost are never repriced. Until a repricing is &#x60;complete&#x60; a trace may still show its old cost; it completes no sooner than about 40 minutes after it was made (spans priced by ingest&#39;s earlier price list are covered too). Pending repricings come first, oldest first, then those completed in the last 7 days, latest first; at most 200 (&#x60;truncated&#x60; past that). The workspace&#39;s own changes (&#x60;set_price&#x60;, &#x60;delete_price&#x60;, &#x60;seed&#x60;) are always listed; a &#x60;builtin&#x60; one (1.30.0) only once it is complete and changed some of its spans (&#x60;spansRepriced&#x60; over 0), since formyl writes one for every workspace that may have called the model and most change nothing. Each carries its price change (&#x60;change&#x60;, 1.30.0). A key limited to a project gets the repricings of the workspace&#39;s own prices (which are the workspace&#39;s, not a project&#39;s) but no &#x60;builtin&#x60; ones, which go only to workspaces that used the model, and &#x60;spansRepriced&#x60; null, a count over every project: either would tell it about other projects&#39; calls.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            RepricingListing result = formyl.listRepricings();
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listRepricings");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**RepricingListing**](RepricingListing.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The repricings. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |

## listRepricingsWithHttpInfo

> ApiResponse<RepricingListing> listRepricingsWithHttpInfo()

The workspace&#39;s repricings of its stored spans, pending ones first

Needs the &#x60;read&#x60; scope. A price change (setPrice, deletePrice) or a change to formyl&#39;s built-in table reprices the workspace&#39;s stored spans of the model from &#x60;appliesFrom&#x60; on, within the retention, in the background: a compactor run every 15 minutes rewrites their cost and their traces&#39; totals. Spans whose sender reported a cost are never repriced. Until a repricing is &#x60;complete&#x60; a trace may still show its old cost; it completes no sooner than about 40 minutes after it was made (spans priced by ingest&#39;s earlier price list are covered too). Pending repricings come first, oldest first, then those completed in the last 7 days, latest first; at most 200 (&#x60;truncated&#x60; past that). The workspace&#39;s own changes (&#x60;set_price&#x60;, &#x60;delete_price&#x60;, &#x60;seed&#x60;) are always listed; a &#x60;builtin&#x60; one (1.30.0) only once it is complete and changed some of its spans (&#x60;spansRepriced&#x60; over 0), since formyl writes one for every workspace that may have called the model and most change nothing. Each carries its price change (&#x60;change&#x60;, 1.30.0). A key limited to a project gets the repricings of the workspace&#39;s own prices (which are the workspace&#39;s, not a project&#39;s) but no &#x60;builtin&#x60; ones, which go only to workspaces that used the model, and &#x60;spansRepriced&#x60; null, a count over every project: either would tell it about other projects&#39; calls.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        try {
            ApiResponse<RepricingListing> response = formyl.listRepricingsWithHttpInfo();
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listRepricings");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

ApiResponse<[**RepricingListing**](RepricingListing.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The repricings. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |


## listReviewQueues

> ListReviewQueues200Response listReviewQueues(listReviewQueuesRequest)

The project&#39;s review queues, newest first

Needs the &#x60;read&#x60; scope (1.20.0). Each with its counts now: items &#x60;pending&#x60; and &#x60;done&#x60;, and &#x60;mine&#x60;, those the caller gave the verdict of. Archived queues only with &#x60;archived&#x3D;true&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Boolean archived = false; // Boolean | Include archived queues.
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListReviewQueues200Response result = formyl.listReviewQueues(project, archived, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listReviewQueues");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listReviewQueuesRequest | [**APIlistReviewQueuesRequest**](DefaultApi.md#APIlistReviewQueuesRequest)|-|-|

### Return type

[**ListReviewQueues200Response**](ListReviewQueues200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of queues. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listReviewQueuesWithHttpInfo

> ApiResponse<ListReviewQueues200Response> listReviewQueuesWithHttpInfo(listReviewQueuesRequest)

The project&#39;s review queues, newest first

Needs the &#x60;read&#x60; scope (1.20.0). Each with its counts now: items &#x60;pending&#x60; and &#x60;done&#x60;, and &#x60;mine&#x60;, those the caller gave the verdict of. Archived queues only with &#x60;archived&#x3D;true&#x60;.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        Boolean archived = false; // Boolean | Include archived queues.
        Long limit = 20L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListReviewQueues200Response> response = formyl.listReviewQueuesWithHttpInfo(project, archived, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listReviewQueues");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listReviewQueuesRequest | [**APIlistReviewQueuesRequest**](DefaultApi.md#APIlistReviewQueuesRequest)|-|-|

### Return type

ApiResponse<[**ListReviewQueues200Response**](ListReviewQueues200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of queues. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistReviewQueuesRequest"></a>
## APIlistReviewQueuesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **archived** | **Boolean** | Include archived queues. | [optional] [default to false] |
| **limit** | **Long** |  | [optional] [default to 20] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listRuns

> ListRuns200Response listRuns(listRunsRequest)

The project&#39;s runs, newest first

Needs the &#x60;read&#x60; scope. Deleted runs are not listed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        String dataset = "dataset_example"; // String | Only the runs of this dataset, by name or id (404 `unknown_dataset` when the project has none).
        Long version = 56L; // Long | With `dataset`, only the runs of this version.
        String branch = "branch_example"; // String | Only the runs of this git branch.
        RunStatus status = RunStatus.fromValue("running"); // RunStatus | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListRuns200Response result = formyl.listRuns(project, dataset, version, branch, status, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listRuns");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listRunsRequest | [**APIlistRunsRequest**](DefaultApi.md#APIlistRunsRequest)|-|-|

### Return type

[**ListRuns200Response**](ListRuns200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of runs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no such project (&#x60;unknown_project&#x60;), or the project no such dataset (&#x60;unknown_dataset&#x60;). |  -  |

## listRunsWithHttpInfo

> ApiResponse<ListRuns200Response> listRunsWithHttpInfo(listRunsRequest)

The project&#39;s runs, newest first

Needs the &#x60;read&#x60; scope. Deleted runs are not listed.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        String dataset = "dataset_example"; // String | Only the runs of this dataset, by name or id (404 `unknown_dataset` when the project has none).
        Long version = 56L; // Long | With `dataset`, only the runs of this version.
        String branch = "branch_example"; // String | Only the runs of this git branch.
        RunStatus status = RunStatus.fromValue("running"); // RunStatus | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListRuns200Response> response = formyl.listRunsWithHttpInfo(project, dataset, version, branch, status, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listRuns");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listRunsRequest | [**APIlistRunsRequest**](DefaultApi.md#APIlistRunsRequest)|-|-|

### Return type

ApiResponse<[**ListRuns200Response**](ListRuns200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of runs. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no such project (&#x60;unknown_project&#x60;), or the project no such dataset (&#x60;unknown_dataset&#x60;). |  -  |


<a id="APIlistRunsRequest"></a>
## APIlistRunsRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **dataset** | **String** | Only the runs of this dataset, by name or id (404 &#x60;unknown_dataset&#x60; when the project has none). | [optional] |
| **version** | **Long** | With &#x60;dataset&#x60;, only the runs of this version. | [optional] |
| **branch** | **String** | Only the runs of this git branch. | [optional] |
| **status** | [**RunStatus**](.md) |  | [optional] [enum: running, finished, failed] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listScorers

> ListScorers200Response listScorers(listScorersRequest)

The project&#39;s scorers, oldest first

Needs the &#x60;read&#x60; scope. Archived scorers are left out unless &#x60;archived&#x3D;true&#x60; (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        String name = "name_example"; // String | Only the scorers of this name (one name can have several definitions).
        Boolean archived = false; // Boolean | With `true`, archived scorers are listed too (1.14.0).
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListScorers200Response result = formyl.listScorers(project, name, archived, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listScorers");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listScorersRequest | [**APIlistScorersRequest**](DefaultApi.md#APIlistScorersRequest)|-|-|

### Return type

[**ListScorers200Response**](ListScorers200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of scorers. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |

## listScorersWithHttpInfo

> ApiResponse<ListScorers200Response> listScorersWithHttpInfo(listScorersRequest)

The project&#39;s scorers, oldest first

Needs the &#x60;read&#x60; scope. Archived scorers are left out unless &#x60;archived&#x3D;true&#x60; (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        String name = "name_example"; // String | Only the scorers of this name (one name can have several definitions).
        Boolean archived = false; // Boolean | With `true`, archived scorers are listed too (1.14.0).
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListScorers200Response> response = formyl.listScorersWithHttpInfo(project, name, archived, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listScorers");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listScorersRequest | [**APIlistScorersRequest**](DefaultApi.md#APIlistScorersRequest)|-|-|

### Return type

ApiResponse<[**ListScorers200Response**](ListScorers200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of scorers. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |


<a id="APIlistScorersRequest"></a>
## APIlistScorersRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |
| **name** | **String** | Only the scorers of this name (one name can have several definitions). | [optional] |
| **archived** | **Boolean** | With &#x60;true&#x60;, archived scorers are listed too (1.14.0). | [optional] [default to false] |
| **limit** | **Long** |  | [optional] [default to 100] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## listScores

> ListScores200Response listScores(listScoresRequest)

The run&#39;s scores, by case key, trial, scorer and judge trial

Needs the &#x60;read&#x60; scope. Every score of the run&#39;s outputs, whatever its source; with &#x60;scorer&#x60; (an ID or a name of one of the run&#39;s scorers, else 422 &#x60;unknown_scorer&#x60;), that scorer&#39;s only. Ordered by case key, trial, scorer ID and judge trial. A page holds at most &#x60;limit&#x60; scores, and fewer when their reasons are long (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String scorer = "scorer_example"; // String | One of the run's scorers, by ID or name.
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ListScores200Response result = formyl.listScores(runId, scorer, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling listScores");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listScoresRequest | [**APIlistScoresRequest**](DefaultApi.md#APIlistScoresRequest)|-|-|

### Return type

[**ListScores200Response**](ListScores200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of scores. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **422** | &#x60;scorer&#x60; names none of the run&#39;s scorers (&#x60;unknown_scorer&#x60;). |  -  |

## listScoresWithHttpInfo

> ApiResponse<ListScores200Response> listScoresWithHttpInfo(listScoresRequest)

The run&#39;s scores, by case key, trial, scorer and judge trial

Needs the &#x60;read&#x60; scope. Every score of the run&#39;s outputs, whatever its source; with &#x60;scorer&#x60; (an ID or a name of one of the run&#39;s scorers, else 422 &#x60;unknown_scorer&#x60;), that scorer&#39;s only. Ordered by case key, trial, scorer ID and judge trial. A page holds at most &#x60;limit&#x60; scores, and fewer when their reasons are long (about 8 MiB; always at least one); follow &#x60;nextCursor&#x60; until it is null.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String scorer = "scorer_example"; // String | One of the run's scorers, by ID or name.
        Long limit = 100L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<ListScores200Response> response = formyl.listScoresWithHttpInfo(runId, scorer, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling listScores");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| listScoresRequest | [**APIlistScoresRequest**](DefaultApi.md#APIlistScoresRequest)|-|-|

### Return type

ApiResponse<[**ListScores200Response**](ListScores200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of scores. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **422** | &#x60;scorer&#x60; names none of the run&#39;s scorers (&#x60;unknown_scorer&#x60;). |  -  |


<a id="APIlistScoresRequest"></a>
## APIlistScoresRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **scorer** | **String** | One of the run&#39;s scorers, by ID or name. | [optional] |
| **limit** | **Long** |  | [optional] [default to 100] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## nextReviewItem

> ReviewNext nextReviewItem(nextReviewItemRequest)

The next item to review, claimed for 15 minutes

Needs the &#x60;write&#x60; scope and a person (1.20.0): any member signed in, on the queue&#39;s &#x60;reviewers&#x60; or not; an API key is no person (403 &#x60;person_required&#x60;). Claims the next item for the caller for 15 minutes: the one they hold already, else the first nobody holds, in the queue&#39;s random order. Two reviewers asking at once get different items; a claim not answered in 15 minutes is given out again. The item is blind: the case&#39;s input and expected value, and the output (a run&#39;s queue) or the two outputs as &#x60;a&#x60; and &#x60;b&#x60; (a pairwise queue: which is the baseline is fixed per item, and never said). &#x60;item&#x60; is null once every item is done or held by another reviewer.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ReviewNext result = formyl.nextReviewItem(queueId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling nextReviewItem");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| nextReviewItemRequest | [**APInextReviewItemRequest**](DefaultApi.md#APInextReviewItemRequest)|-|-|

### Return type

[**ReviewNext**](ReviewNext.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The item, and the queue&#39;s progress. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The queue is archived (&#x60;queue_archived&#x60;). |  -  |

## nextReviewItemWithHttpInfo

> ApiResponse<ReviewNext> nextReviewItemWithHttpInfo(nextReviewItemRequest)

The next item to review, claimed for 15 minutes

Needs the &#x60;write&#x60; scope and a person (1.20.0): any member signed in, on the queue&#39;s &#x60;reviewers&#x60; or not; an API key is no person (403 &#x60;person_required&#x60;). Claims the next item for the caller for 15 minutes: the one they hold already, else the first nobody holds, in the queue&#39;s random order. Two reviewers asking at once get different items; a claim not answered in 15 minutes is given out again. The item is blind: the case&#39;s input and expected value, and the output (a run&#39;s queue) or the two outputs as &#x60;a&#x60; and &#x60;b&#x60; (a pairwise queue: which is the baseline is fixed per item, and never said). &#x60;item&#x60; is null once every item is done or held by another reviewer.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID queueId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ReviewNext> response = formyl.nextReviewItemWithHttpInfo(queueId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling nextReviewItem");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| nextReviewItemRequest | [**APInextReviewItemRequest**](DefaultApi.md#APInextReviewItemRequest)|-|-|

### Return type

ApiResponse<[**ReviewNext**](ReviewNext.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The item, and the queue&#39;s progress. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | The queue is archived (&#x60;queue_archived&#x60;). |  -  |


<a id="APInextReviewItemRequest"></a>
## APInextReviewItemRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **queueId** | **UUID** |  | |



## removePromptLabel

> void removePromptLabel(removePromptLabelRequest)

Remove a label

Needs the &#x60;write&#x60; scope; any member or key. The removal is recorded as a move to no version. 404 &#x60;unknown_label&#x60; for a label the prompt hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label (`production`, `staging`, …); never `latest`.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            formyl.removePromptLabel(name, label, project);
        } catch (ApiException e) {
            System.err.println("Exception when calling removePromptLabel");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| removePromptLabelRequest | [**APIremovePromptLabelRequest**](DefaultApi.md#APIremovePromptLabelRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Removed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |

## removePromptLabelWithHttpInfo

> ApiResponse<Void> removePromptLabelWithHttpInfo(removePromptLabelRequest)

Remove a label

Needs the &#x60;write&#x60; scope; any member or key. The removal is recorded as a move to no version. 404 &#x60;unknown_label&#x60; for a label the prompt hasn&#39;t got.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label (`production`, `staging`, …); never `latest`.
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<Void> response = formyl.removePromptLabelWithHttpInfo(name, label, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling removePromptLabel");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| removePromptLabelRequest | [**APIremovePromptLabelRequest**](DefaultApi.md#APIremovePromptLabelRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Removed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |


<a id="APIremovePromptLabelRequest"></a>
## APIremovePromptLabelRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **label** | **String** | The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## reportBuiltinPrice

> ReportBuiltinPrice201Response reportBuiltinPrice(reportBuiltinPriceRequest)

Tell formyl a built-in price is wrong, or missing

Needs the &#x60;write&#x60; scope. The report reaches formyl, which corrects the table; a corrected built-in price is used from its correction. Up to 100 reports a workspace a day (422 &#x60;too_many_reports&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        ReportBuiltinPriceRequest reportBuiltinPriceRequest = new ReportBuiltinPriceRequest(); // ReportBuiltinPriceRequest | 
        try {
            ReportBuiltinPrice201Response result = formyl.reportBuiltinPrice(reportBuiltinPriceRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling reportBuiltinPrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| reportBuiltinPriceRequest | [**APIreportBuiltinPriceRequest**](DefaultApi.md#APIreportBuiltinPriceRequest)|-|-|

### Return type

[**ReportBuiltinPrice201Response**](ReportBuiltinPrice201Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The report, as kept. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **422** | The workspace sent 100 reports in the last day (&#x60;too_many_reports&#x60;, with &#x60;limit&#x60;). |  -  |

## reportBuiltinPriceWithHttpInfo

> ApiResponse<ReportBuiltinPrice201Response> reportBuiltinPriceWithHttpInfo(reportBuiltinPriceRequest)

Tell formyl a built-in price is wrong, or missing

Needs the &#x60;write&#x60; scope. The report reaches formyl, which corrects the table; a corrected built-in price is used from its correction. Up to 100 reports a workspace a day (422 &#x60;too_many_reports&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        ReportBuiltinPriceRequest reportBuiltinPriceRequest = new ReportBuiltinPriceRequest(); // ReportBuiltinPriceRequest | 
        try {
            ApiResponse<ReportBuiltinPrice201Response> response = formyl.reportBuiltinPriceWithHttpInfo(reportBuiltinPriceRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling reportBuiltinPrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| reportBuiltinPriceRequest | [**APIreportBuiltinPriceRequest**](DefaultApi.md#APIreportBuiltinPriceRequest)|-|-|

### Return type

ApiResponse<[**ReportBuiltinPrice201Response**](ReportBuiltinPrice201Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | The report, as kept. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **422** | The workspace sent 100 reports in the last day (&#x60;too_many_reports&#x60;, with &#x60;limit&#x60;). |  -  |


<a id="APIreportBuiltinPriceRequest"></a>
## APIreportBuiltinPriceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **reportBuiltinPriceRequest** | [**ReportBuiltinPriceRequest**](ReportBuiltinPriceRequest.md) |  | |



## revokeApiKey

> ApiKey revokeApiKey(revokeApiKeyRequest)

Revoke a key

A member may revoke keys they made; an owner may revoke any; both need the &#x60;admin&#x60; scope (a session has it). A key may revoke itself without &#x60;admin&#x60; (1.33.0: &#x60;formyl logout&#x60;). A CLI sign-in revokes only keys its person made, whatever their role (403 &#x60;forbidden&#x60;; 1.34.0). Revoking a key that is already revoked answers 200 with the key as it is (its &#x60;revokedAt&#x60; is the first revocation).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID keyId = UUID.randomUUID(); // UUID | 
        try {
            ApiKey result = formyl.revokeApiKey(keyId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling revokeApiKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| revokeApiKeyRequest | [**APIrevokeApiKeyRequest**](DefaultApi.md#APIrevokeApiKeyRequest)|-|-|

### Return type

[**ApiKey**](ApiKey.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The revoked key. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## revokeApiKeyWithHttpInfo

> ApiResponse<ApiKey> revokeApiKeyWithHttpInfo(revokeApiKeyRequest)

Revoke a key

A member may revoke keys they made; an owner may revoke any; both need the &#x60;admin&#x60; scope (a session has it). A key may revoke itself without &#x60;admin&#x60; (1.33.0: &#x60;formyl logout&#x60;). A CLI sign-in revokes only keys its person made, whatever their role (403 &#x60;forbidden&#x60;; 1.34.0). Revoking a key that is already revoked answers 200 with the key as it is (its &#x60;revokedAt&#x60; is the first revocation).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID keyId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<ApiKey> response = formyl.revokeApiKeyWithHttpInfo(keyId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling revokeApiKey");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| revokeApiKeyRequest | [**APIrevokeApiKeyRequest**](DefaultApi.md#APIrevokeApiKeyRequest)|-|-|

### Return type

ApiResponse<[**ApiKey**](ApiKey.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The revoked key. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIrevokeApiKeyRequest"></a>
## APIrevokeApiKeyRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **keyId** | **UUID** |  | |



## searchTraces

> SearchTraces200Response searchTraces(searchTracesRequest)

Search the project&#39;s traces, newest first

Needs the &#x60;read&#x60; scope. A trace&#39;s time is its first span&#39;s start; a trace is in the window when that is. The filters apply to the trace&#39;s whole summary. Metadata filters are sent as &#x60;meta.&lt;key&gt;&#x3D;&lt;value&gt;&#x60; (repeatable; every one must match the trace&#39;s metadata value for that key), which OpenAPI cannot list as a parameter. A page may hold fewer than &#x60;limit&#x60; traces; follow &#x60;nextCursor&#x60; until it is null. 

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        String status = "ok"; // String | error is a trace with at least one span in error; ok one with none.
        String model = "model_example"; // String | A model the trace called.
        String tool = "tool_example"; // String | A tool the trace called.
        Long minCostMicros = 56L; // Long | 
        Long maxCostMicros = 56L; // Long | 
        BigDecimal minDurationMs = new BigDecimal(78); // BigDecimal | 
        BigDecimal maxDurationMs = new BigDecimal(78); // BigDecimal | 
        String conversation = "conversation_example"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            SearchTraces200Response result = formyl.searchTraces(project, from, to, status, model, tool, minCostMicros, maxCostMicros, minDurationMs, maxDurationMs, conversation, limit, cursor);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling searchTraces");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| searchTracesRequest | [**APIsearchTracesRequest**](DefaultApi.md#APIsearchTracesRequest)|-|-|

### Return type

[**SearchTraces200Response**](SearchTraces200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of traces. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |

## searchTracesWithHttpInfo

> ApiResponse<SearchTraces200Response> searchTracesWithHttpInfo(searchTracesRequest)

Search the project&#39;s traces, newest first

Needs the &#x60;read&#x60; scope. A trace&#39;s time is its first span&#39;s start; a trace is in the window when that is. The filters apply to the trace&#39;s whole summary. Metadata filters are sent as &#x60;meta.&lt;key&gt;&#x3D;&lt;value&gt;&#x60; (repeatable; every one must match the trace&#39;s metadata value for that key), which OpenAPI cannot list as a parameter. A page may hold fewer than &#x60;limit&#x60; traces; follow &#x60;nextCursor&#x60; until it is null. 

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug. Required, except for a key limited to one project (then that one).
        OffsetDateTime from = OffsetDateTime.now(); // OffsetDateTime | The window's start, ISO 8601 with a zone. Defaults to `to` minus 24 hours.
        OffsetDateTime to = OffsetDateTime.now(); // OffsetDateTime | The window's end. Defaults to now. A window is at most 30 days, or the workspace's retention when longer (the floor's days while one is in force; 1.41.0); else 400 range_too_long.
        String status = "ok"; // String | error is a trace with at least one span in error; ok one with none.
        String model = "model_example"; // String | A model the trace called.
        String tool = "tool_example"; // String | A tool the trace called.
        Long minCostMicros = 56L; // Long | 
        Long maxCostMicros = 56L; // Long | 
        BigDecimal minDurationMs = new BigDecimal(78); // BigDecimal | 
        BigDecimal maxDurationMs = new BigDecimal(78); // BigDecimal | 
        String conversation = "conversation_example"; // String | 
        Long limit = 50L; // Long | 
        String cursor = "cursor_example"; // String | The previous page's nextCursor.
        try {
            ApiResponse<SearchTraces200Response> response = formyl.searchTracesWithHttpInfo(project, from, to, status, model, tool, minCostMicros, maxCostMicros, minDurationMs, maxDurationMs, conversation, limit, cursor);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling searchTraces");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| searchTracesRequest | [**APIsearchTracesRequest**](DefaultApi.md#APIsearchTracesRequest)|-|-|

### Return type

ApiResponse<[**SearchTraces200Response**](SearchTraces200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | A page of traces. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **503** | A service the read needs did not answer; try again after Retry-After seconds. |  * Retry-After -  <br>  |


<a id="APIsearchTracesRequest"></a>
## APIsearchTracesRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug. Required, except for a key limited to one project (then that one). | [optional] |
| **from** | **OffsetDateTime** | The window&#39;s start, ISO 8601 with a zone. Defaults to &#x60;to&#x60; minus 24 hours. | [optional] |
| **to** | **OffsetDateTime** | The window&#39;s end. Defaults to now. A window is at most 30 days, or the workspace&#39;s retention when longer (the floor&#39;s days while one is in force; 1.41.0); else 400 range_too_long. | [optional] |
| **status** | **String** | error is a trace with at least one span in error; ok one with none. | [optional] [enum: ok, error] |
| **model** | **String** | A model the trace called. | [optional] |
| **tool** | **String** | A tool the trace called. | [optional] |
| **minCostMicros** | **Long** |  | [optional] |
| **maxCostMicros** | **Long** |  | [optional] |
| **minDurationMs** | **BigDecimal** |  | [optional] |
| **maxDurationMs** | **BigDecimal** |  | [optional] |
| **conversation** | **String** |  | [optional] |
| **limit** | **Long** |  | [optional] [default to 50] |
| **cursor** | **String** | The previous page&#39;s nextCursor. | [optional] |



## setEmailChoice

> EmailChoice setEmailChoice(setEmailChoiceRequest)

Turn a kind of email on or off for the caller

Needs the &#x60;write&#x60; scope and a person, as &#x60;getEmailChoices&#x60;. For the caller in this workspace only: another workspace&#39;s choices, and other members&#39;, are their own. 404 for a kind formyl doesn&#39;t send.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        EmailKind kind = EmailKind.fromValue("review"); // EmailKind | 
        SetEmailChoiceRequest setEmailChoiceRequest = new SetEmailChoiceRequest(); // SetEmailChoiceRequest | 
        try {
            EmailChoice result = formyl.setEmailChoice(kind, setEmailChoiceRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling setEmailChoice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setEmailChoiceRequest | [**APIsetEmailChoiceRequest**](DefaultApi.md#APIsetEmailChoiceRequest)|-|-|

### Return type

[**EmailChoice**](EmailChoice.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The choice, as it is now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## setEmailChoiceWithHttpInfo

> ApiResponse<EmailChoice> setEmailChoiceWithHttpInfo(setEmailChoiceRequest)

Turn a kind of email on or off for the caller

Needs the &#x60;write&#x60; scope and a person, as &#x60;getEmailChoices&#x60;. For the caller in this workspace only: another workspace&#39;s choices, and other members&#39;, are their own. 404 for a kind formyl doesn&#39;t send.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        EmailKind kind = EmailKind.fromValue("review"); // EmailKind | 
        SetEmailChoiceRequest setEmailChoiceRequest = new SetEmailChoiceRequest(); // SetEmailChoiceRequest | 
        try {
            ApiResponse<EmailChoice> response = formyl.setEmailChoiceWithHttpInfo(kind, setEmailChoiceRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling setEmailChoice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setEmailChoiceRequest | [**APIsetEmailChoiceRequest**](DefaultApi.md#APIsetEmailChoiceRequest)|-|-|

### Return type

ApiResponse<[**EmailChoice**](EmailChoice.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The choice, as it is now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIsetEmailChoiceRequest"></a>
## APIsetEmailChoiceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **kind** | [**EmailKind**](.md) |  | [enum: review] |
| **setEmailChoiceRequest** | [**SetEmailChoiceRequest**](SetEmailChoiceRequest.md) |  | |



## setMetric

> ProjectMetric setMetric(setMetricRequest)

Declare a metric&#39;s direction in a project

Needs the &#x60;write&#x60; scope; any member or key (1.51.0). Declares the metric&#39;s direction in the project, replacing any declaration of the name: &#x60;higher&#x60; or &#x60;lower&#x60;, or &#x60;informational&#x60; (shown in comparisons with its numbers, never given a verdict, never a limit). It applies to every comparison read after, the runs already made included: the label changes, never the numbers. The name need not be on any output yet. A metric named &#x60;.&#x60; or &#x60;..&#x60; can&#39;t be declared (no URL path can carry it; 400 &#x60;bad_request&#x60;): rename it. &#x60;direction&#x60; anything else is 400 &#x60;invalid_direction&#x60;; a &#x60;unit&#x60; that isn&#39;t 1 to 24 characters, or holds a control character, 400 &#x60;invalid_unit&#x60;; &#x60;agent_error_rate&#x60;, fixed at lower, 422 &#x60;reserved_metric&#x60;; a project&#39;s 1,001st declaration 422 &#x60;limit_metric_definitions&#x60;, with &#x60;limit&#x60;.  **Ratio** (1.56.0): &#x60;ratio&#x60; declares the metric a rate, &#x60;numerator&#x60; over &#x60;denominator&#x60;, each the name of an output metric, so comparisons also answer its totals (&#x60;MetricComparison.pooled&#x60;). Absent keeps the stored ratio, null removes it, an object sets it. Every ratio failure is 400 &#x60;invalid_ratio&#x60;: a ratio with other keys than the two, a part that isn&#39;t a name an output could carry, the two parts the same, a part that is this metric or &#x60;agent_error_rate&#x60;, a part that has a ratio of its own, or this metric being a part of another metric&#39;s ratio (no chains).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        String name = "name_example"; // String | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
        MetricDeclaration metricDeclaration = new MetricDeclaration(); // MetricDeclaration | 
        try {
            ProjectMetric result = formyl.setMetric(project, name, metricDeclaration);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling setMetric");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setMetricRequest | [**APIsetMetricRequest**](DefaultApi.md#APIsetMetricRequest)|-|-|

### Return type

[**ProjectMetric**](ProjectMetric.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The metric, as listMetrics answers it. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: a name no output could carry, or a field not listed), or its &#x60;direction&#x60; (&#x60;invalid_direction&#x60;), &#x60;unit&#x60; (&#x60;invalid_unit&#x60;) or, 1.56.0, &#x60;ratio&#x60; (&#x60;invalid_ratio&#x60;) is. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **422** | The name is &#x60;agent_error_rate&#x60; (&#x60;reserved_metric&#x60;), or the project holds 1,000 declarations (&#x60;limit_metric_definitions&#x60;, with &#x60;limit&#x60;). |  -  |

## setMetricWithHttpInfo

> ApiResponse<ProjectMetric> setMetricWithHttpInfo(setMetricRequest)

Declare a metric&#39;s direction in a project

Needs the &#x60;write&#x60; scope; any member or key (1.51.0). Declares the metric&#39;s direction in the project, replacing any declaration of the name: &#x60;higher&#x60; or &#x60;lower&#x60;, or &#x60;informational&#x60; (shown in comparisons with its numbers, never given a verdict, never a limit). It applies to every comparison read after, the runs already made included: the label changes, never the numbers. The name need not be on any output yet. A metric named &#x60;.&#x60; or &#x60;..&#x60; can&#39;t be declared (no URL path can carry it; 400 &#x60;bad_request&#x60;): rename it. &#x60;direction&#x60; anything else is 400 &#x60;invalid_direction&#x60;; a &#x60;unit&#x60; that isn&#39;t 1 to 24 characters, or holds a control character, 400 &#x60;invalid_unit&#x60;; &#x60;agent_error_rate&#x60;, fixed at lower, 422 &#x60;reserved_metric&#x60;; a project&#39;s 1,001st declaration 422 &#x60;limit_metric_definitions&#x60;, with &#x60;limit&#x60;.  **Ratio** (1.56.0): &#x60;ratio&#x60; declares the metric a rate, &#x60;numerator&#x60; over &#x60;denominator&#x60;, each the name of an output metric, so comparisons also answer its totals (&#x60;MetricComparison.pooled&#x60;). Absent keeps the stored ratio, null removes it, an object sets it. Every ratio failure is 400 &#x60;invalid_ratio&#x60;: a ratio with other keys than the two, a part that isn&#39;t a name an output could carry, the two parts the same, a part that is this metric or &#x60;agent_error_rate&#x60;, a part that has a ratio of its own, or this metric being a part of another metric&#39;s ratio (no chains).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String project = "project_example"; // String | The project's slug or ID.
        String name = "name_example"; // String | The metric's name as outputs carry it (`tokens/s`, not `tokens%2Fs`): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output's `metrics` may carry, 1 to 200 UTF-16 code units, never `__proto__`; anything else is 400 `bad_request`. `.` and `..` can't be declared (URLs resolve them as dot segments, and they are refused 400 `bad_request`): rename such a metric to declare it.
        MetricDeclaration metricDeclaration = new MetricDeclaration(); // MetricDeclaration | 
        try {
            ApiResponse<ProjectMetric> response = formyl.setMetricWithHttpInfo(project, name, metricDeclaration);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling setMetric");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setMetricRequest | [**APIsetMetricRequest**](DefaultApi.md#APIsetMetricRequest)|-|-|

### Return type

ApiResponse<[**ProjectMetric**](ProjectMetric.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The metric, as listMetrics answers it. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;: a name no output could carry, or a field not listed), or its &#x60;direction&#x60; (&#x60;invalid_direction&#x60;), &#x60;unit&#x60; (&#x60;invalid_unit&#x60;) or, 1.56.0, &#x60;ratio&#x60; (&#x60;invalid_ratio&#x60;) is. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The workspace has no project of that slug. |  -  |
| **422** | The name is &#x60;agent_error_rate&#x60; (&#x60;reserved_metric&#x60;), or the project holds 1,000 declarations (&#x60;limit_metric_definitions&#x60;, with &#x60;limit&#x60;). |  -  |


<a id="APIsetMetricRequest"></a>
## APIsetMetricRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **project** | **String** | The project&#39;s slug or ID. | |
| **name** | **String** | The metric&#39;s name as outputs carry it (&#x60;tokens/s&#x60;, not &#x60;tokens%2Fs&#x60;): the CLI, the SDKs and MCP encode it for you; only a raw HTTP request percent-encodes it in the path itself. Any name an output&#39;s &#x60;metrics&#x60; may carry, 1 to 200 UTF-16 code units, never &#x60;__proto__&#x60;; anything else is 400 &#x60;bad_request&#x60;. &#x60;.&#x60; and &#x60;..&#x60; can&#39;t be declared (URLs resolve them as dot segments, and they are refused 400 &#x60;bad_request&#x60;): rename such a metric to declare it. | |
| **metricDeclaration** | [**MetricDeclaration**](MetricDeclaration.md) |  | |



## setPrice

> Price setPrice(setPriceRequest)

Set the workspace&#39;s own price for a model, from a date

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to a project 403 &#x60;forbidden_project&#x60;, as prices are the workspace&#39;s), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). The price is the (provider, model)&#39;s next version. It applies to the workspace&#39;s calls of the model (its exact name, an alias, or the name with a trailing date suffix removed; &#x60;provider&#x60; as the trace shows it, such as &#x60;openai&#x60; or &#x60;vllm&#x60;, or the vendor&#39;s name, such as &#x60;google&#x60; for any of Google&#39;s) that start at or after &#x60;effectiveFrom&#x60;, in place of the built-in table, until a version from a later date starts. Of the versions whose &#x60;effectiveFrom&#x60; a call&#39;s start has reached, the latest date applies, so a correction back-dated to an earlier date does not replace a version already set from a later one; to replace a version, a scheduled one included, set one with the same &#x60;effectiveFrom&#x60; (the highest version of a date applies). An alias applies through the version in force: an alias a later version leaves out stops applying from that version&#39;s date. Without &#x60;effectiveFrom&#x60;, it is now when a price applies to the model now (the workspace&#39;s own or a built-in one; a price set only for a later date does not), and the start of the workspace&#39;s retained data when none does. Ingest uses it for the spans it receives from about 5 minutes on, and (1.13.0) the spans already stored from &#x60;effectiveFrom&#x60; on, within the retention, are repriced in the background (listRepricings); reported costs never are. A workspace has prices for at most 1,000 models (422 &#x60;too_many_prices&#x60;) and keeps at most 5,000 versions that can still apply to a span it keeps (422 &#x60;too_many_price_versions&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        PriceChange priceChange = new PriceChange(); // PriceChange | 
        try {
            Price result = formyl.setPrice(priceChange);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling setPrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setPriceRequest | [**APIsetPriceRequest**](DefaultApi.md#APIsetPriceRequest)|-|-|

### Return type

[**Price**](Price.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The price, as set. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **422** | The workspace has prices for as many models as it may (&#x60;too_many_prices&#x60;), or as many versions that can still apply (&#x60;too_many_price_versions&#x60;), with &#x60;limit&#x60;. |  -  |

## setPriceWithHttpInfo

> ApiResponse<Price> setPriceWithHttpInfo(setPriceRequest)

Set the workspace&#39;s own price for a model, from a date

Owners only: a signed-in owner, or an &#x60;admin&#x60; key of the whole workspace that an owner made (403 &#x60;owner_required&#x60;; a key without &#x60;admin&#x60; is 403 &#x60;forbidden_scope&#x60;, a key limited to a project 403 &#x60;forbidden_project&#x60;, as prices are the workspace&#39;s), while its maker is still an owner (403 &#x60;key_creator_not_owner&#x60; once they are a member or have left, 1.45.0). The price is the (provider, model)&#39;s next version. It applies to the workspace&#39;s calls of the model (its exact name, an alias, or the name with a trailing date suffix removed; &#x60;provider&#x60; as the trace shows it, such as &#x60;openai&#x60; or &#x60;vllm&#x60;, or the vendor&#39;s name, such as &#x60;google&#x60; for any of Google&#39;s) that start at or after &#x60;effectiveFrom&#x60;, in place of the built-in table, until a version from a later date starts. Of the versions whose &#x60;effectiveFrom&#x60; a call&#39;s start has reached, the latest date applies, so a correction back-dated to an earlier date does not replace a version already set from a later one; to replace a version, a scheduled one included, set one with the same &#x60;effectiveFrom&#x60; (the highest version of a date applies). An alias applies through the version in force: an alias a later version leaves out stops applying from that version&#39;s date. Without &#x60;effectiveFrom&#x60;, it is now when a price applies to the model now (the workspace&#39;s own or a built-in one; a price set only for a later date does not), and the start of the workspace&#39;s retained data when none does. Ingest uses it for the spans it receives from about 5 minutes on, and (1.13.0) the spans already stored from &#x60;effectiveFrom&#x60; on, within the retention, are repriced in the background (listRepricings); reported costs never are. A workspace has prices for at most 1,000 models (422 &#x60;too_many_prices&#x60;) and keeps at most 5,000 versions that can still apply to a span it keeps (422 &#x60;too_many_price_versions&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        PriceChange priceChange = new PriceChange(); // PriceChange | 
        try {
            ApiResponse<Price> response = formyl.setPriceWithHttpInfo(priceChange);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling setPrice");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setPriceRequest | [**APIsetPriceRequest**](DefaultApi.md#APIsetPriceRequest)|-|-|

### Return type

ApiResponse<[**Price**](Price.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The price, as set. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **422** | The workspace has prices for as many models as it may (&#x60;too_many_prices&#x60;), or as many versions that can still apply (&#x60;too_many_price_versions&#x60;), with &#x60;limit&#x60;. |  -  |


<a id="APIsetPriceRequest"></a>
## APIsetPriceRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **priceChange** | [**PriceChange**](PriceChange.md) |  | |



## setPromptLabel

> PromptLabel setPromptLabel(setPromptLabelRequest)

Point a label at a version

Needs the &#x60;write&#x60; scope; any member or key, &#x60;production&#x60; included (so CI can promote a prompt). The label is made, or moved, and the move is recorded with who made it (&#x60;getPromptRecord&#x60;); pointing it where it points already changes and records nothing. A label matches &#x60;^[a-z][a-z0-9_-]{0,31}$&#x60; (422 &#x60;invalid_label&#x60;) and is not &#x60;latest&#x60;, which is always the newest version (422 &#x60;reserved_label&#x60;). At most 20 labels a prompt (422 &#x60;limit_labels&#x60;, with &#x60;limit&#x60;). 404 &#x60;unknown_version&#x60; for a version the prompt hasn&#39;t got. The prompts service serves the move once it is published (&#x60;publishedAt&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label (`production`, `staging`, …); never `latest`.
        SetPromptLabelRequest setPromptLabelRequest = new SetPromptLabelRequest(); // SetPromptLabelRequest | 
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            PromptLabel result = formyl.setPromptLabel(name, label, setPromptLabelRequest, project);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling setPromptLabel");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setPromptLabelRequest | [**APIsetPromptLabelRequest**](DefaultApi.md#APIsetPromptLabelRequest)|-|-|

### Return type

[**PromptLabel**](PromptLabel.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The label, as it is now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **422** | The label is malformed (&#x60;invalid_label&#x60;) or &#x60;latest&#x60; (&#x60;reserved_label&#x60;), or would be a 21st (&#x60;limit_labels&#x60;). |  -  |

## setPromptLabelWithHttpInfo

> ApiResponse<PromptLabel> setPromptLabelWithHttpInfo(setPromptLabelRequest)

Point a label at a version

Needs the &#x60;write&#x60; scope; any member or key, &#x60;production&#x60; included (so CI can promote a prompt). The label is made, or moved, and the move is recorded with who made it (&#x60;getPromptRecord&#x60;); pointing it where it points already changes and records nothing. A label matches &#x60;^[a-z][a-z0-9_-]{0,31}$&#x60; (422 &#x60;invalid_label&#x60;) and is not &#x60;latest&#x60;, which is always the newest version (422 &#x60;reserved_label&#x60;). At most 20 labels a prompt (422 &#x60;limit_labels&#x60;, with &#x60;limit&#x60;). 404 &#x60;unknown_version&#x60; for a version the prompt hasn&#39;t got. The prompts service serves the move once it is published (&#x60;publishedAt&#x60;).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        String name = "name_example"; // String | The prompt's name, unique in its project.
        String label = "label_example"; // String | The label (`production`, `staging`, …); never `latest`.
        SetPromptLabelRequest setPromptLabelRequest = new SetPromptLabelRequest(); // SetPromptLabelRequest | 
        String project = "project_example"; // String | The project's slug or id. Required, except for a key limited to one project (then that one).
        try {
            ApiResponse<PromptLabel> response = formyl.setPromptLabelWithHttpInfo(name, label, setPromptLabelRequest, project);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling setPromptLabel");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| setPromptLabelRequest | [**APIsetPromptLabelRequest**](DefaultApi.md#APIsetPromptLabelRequest)|-|-|

### Return type

ApiResponse<[**PromptLabel**](PromptLabel.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The label, as it is now. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | The project has no prompt of that name (&#x60;unknown_prompt&#x60;; a prompt of another project or workspace, or deleted, alike), no such version (&#x60;unknown_version&#x60;) or no such label (&#x60;unknown_label&#x60;); or there is no such project (&#x60;unknown_project&#x60;). |  -  |
| **422** | The label is malformed (&#x60;invalid_label&#x60;) or &#x60;latest&#x60; (&#x60;reserved_label&#x60;), or would be a 21st (&#x60;limit_labels&#x60;). |  -  |


<a id="APIsetPromptLabelRequest"></a>
## APIsetPromptLabelRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **name** | **String** | The prompt&#39;s name, unique in its project. | |
| **label** | **String** | The label (&#x60;production&#x60;, &#x60;staging&#x60;, …); never &#x60;latest&#x60;. | |
| **setPromptLabelRequest** | [**SetPromptLabelRequest**](SetPromptLabelRequest.md) |  | |
| **project** | **String** | The project&#39;s slug or id. Required, except for a key limited to one project (then that one). | [optional] |



## skipReviewItem

> void skipReviewItem(skipReviewItemRequest)

Release the item and move it to the back of its queue

Needs the &#x60;write&#x60; scope and a person, as &#x60;nextReviewItem&#x60; (1.20.0). The caller&#39;s claim is released and the item given out after every other pending one. Only its holder skips it, as a verdict.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID itemId = UUID.randomUUID(); // UUID | 
        try {
            formyl.skipReviewItem(itemId);
        } catch (ApiException e) {
            System.err.println("Exception when calling skipReviewItem");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| skipReviewItemRequest | [**APIskipReviewItemRequest**](DefaultApi.md#APIskipReviewItemRequest)|-|-|

### Return type


null (empty response body)

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Skipped. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another reviewer holds the item (&#x60;item_taken&#x60;), the caller doesn&#39;t (&#x60;item_not_claimed&#x60;), it has a verdict (&#x60;verdict_exists&#x60;), or its queue is archived (&#x60;queue_archived&#x60;). |  -  |

## skipReviewItemWithHttpInfo

> ApiResponse<Void> skipReviewItemWithHttpInfo(skipReviewItemRequest)

Release the item and move it to the back of its queue

Needs the &#x60;write&#x60; scope and a person, as &#x60;nextReviewItem&#x60; (1.20.0). The caller&#39;s claim is released and the item given out after every other pending one. Only its holder skips it, as a verdict.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID itemId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Void> response = formyl.skipReviewItemWithHttpInfo(itemId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
        } catch (ApiException e) {
            System.err.println("Exception when calling skipReviewItem");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| skipReviewItemRequest | [**APIskipReviewItemRequest**](DefaultApi.md#APIskipReviewItemRequest)|-|-|

### Return type


ApiResponse<Void>

### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **204** | Skipped. |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another reviewer holds the item (&#x60;item_taken&#x60;), the caller doesn&#39;t (&#x60;item_not_claimed&#x60;), it has a verdict (&#x60;verdict_exists&#x60;), or its queue is archived (&#x60;queue_archived&#x60;). |  -  |


<a id="APIskipReviewItemRequest"></a>
## APIskipReviewItemRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **itemId** | **UUID** |  | |



## submitVerdict

> ReviewVerdict submitVerdict(submitVerdictRequest)

The item&#39;s verdict, recorded once

Needs the &#x60;write&#x60; scope and a person, as &#x60;nextReviewItem&#x60; (1.20.0). &#x60;value&#x60; is checked as an uploaded score&#39;s, by the scorer&#39;s value type (422 &#x60;value_type&#x60;; NaN and infinity 422 &#x60;value_not_finite&#x60;); a pairwise queue&#39;s is &#x60;A&#x60;, &#x60;B&#x60; or &#x60;tie&#x60;. A run&#39;s item&#39;s verdict is a score of the queue&#39;s scorer (&#x60;source&#x60; &#x60;human&#x60;), in &#x60;listScores&#x60; and the run&#39;s comparisons; a pair&#39;s is the candidate&#39;s win, loss or tie in the pairing, in the comparison&#39;s &#x60;pairwise&#x60; entry. Only the item&#39;s holder gives its verdict: the caller must have claimed it with &#x60;nextReviewItem&#x60; (409 &#x60;item_not_claimed&#x60;; a claim of theirs that lapsed with nobody taking the item since still counts), and another reviewer&#39;s live claim is 409 &#x60;item_taken&#x60;. The same verdict (value and reason) again from the same reviewer is 200 with &#x60;made: false&#x60; and changes nothing; any other on an item with a verdict is 409 &#x60;verdict_exists&#x60;: a verdict is never replaced.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID itemId = UUID.randomUUID(); // UUID | 
        SubmitVerdictRequest submitVerdictRequest = new SubmitVerdictRequest(); // SubmitVerdictRequest | 
        try {
            ReviewVerdict result = formyl.submitVerdict(itemId, submitVerdictRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling submitVerdict");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| submitVerdictRequest | [**APIsubmitVerdictRequest**](DefaultApi.md#APIsubmitVerdictRequest)|-|-|

### Return type

[**ReviewVerdict**](ReviewVerdict.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The verdict, recorded now (&#x60;made&#x60;) or before. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another reviewer holds the item (&#x60;item_taken&#x60;), the caller doesn&#39;t (&#x60;item_not_claimed&#x60;), it has another verdict (&#x60;verdict_exists&#x60;), or its queue is archived (&#x60;queue_archived&#x60;). |  -  |
| **413** | The reason is over 16 KiB (&#x60;reason_too_large&#x60;, with &#x60;limit&#x60;). |  -  |
| **422** | The value is not one of the scorer&#39;s (&#x60;value_type&#x60;), not finite (&#x60;value_not_finite&#x60;), or outside the scorer&#39;s scale (&#x60;value_out_of_scale&#x60;, with the &#x60;scale&#x60;, 1.61.0; the item stays open). |  -  |

## submitVerdictWithHttpInfo

> ApiResponse<ReviewVerdict> submitVerdictWithHttpInfo(submitVerdictRequest)

The item&#39;s verdict, recorded once

Needs the &#x60;write&#x60; scope and a person, as &#x60;nextReviewItem&#x60; (1.20.0). &#x60;value&#x60; is checked as an uploaded score&#39;s, by the scorer&#39;s value type (422 &#x60;value_type&#x60;; NaN and infinity 422 &#x60;value_not_finite&#x60;); a pairwise queue&#39;s is &#x60;A&#x60;, &#x60;B&#x60; or &#x60;tie&#x60;. A run&#39;s item&#39;s verdict is a score of the queue&#39;s scorer (&#x60;source&#x60; &#x60;human&#x60;), in &#x60;listScores&#x60; and the run&#39;s comparisons; a pair&#39;s is the candidate&#39;s win, loss or tie in the pairing, in the comparison&#39;s &#x60;pairwise&#x60; entry. Only the item&#39;s holder gives its verdict: the caller must have claimed it with &#x60;nextReviewItem&#x60; (409 &#x60;item_not_claimed&#x60;; a claim of theirs that lapsed with nobody taking the item since still counts), and another reviewer&#39;s live claim is 409 &#x60;item_taken&#x60;. The same verdict (value and reason) again from the same reviewer is 200 with &#x60;made: false&#x60; and changes nothing; any other on an item with a verdict is 409 &#x60;verdict_exists&#x60;: a verdict is never replaced.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID itemId = UUID.randomUUID(); // UUID | 
        SubmitVerdictRequest submitVerdictRequest = new SubmitVerdictRequest(); // SubmitVerdictRequest | 
        try {
            ApiResponse<ReviewVerdict> response = formyl.submitVerdictWithHttpInfo(itemId, submitVerdictRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling submitVerdict");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| submitVerdictRequest | [**APIsubmitVerdictRequest**](DefaultApi.md#APIsubmitVerdictRequest)|-|-|

### Return type

ApiResponse<[**ReviewVerdict**](ReviewVerdict.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The verdict, recorded now (&#x60;made&#x60;) or before. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another reviewer holds the item (&#x60;item_taken&#x60;), the caller doesn&#39;t (&#x60;item_not_claimed&#x60;), it has another verdict (&#x60;verdict_exists&#x60;), or its queue is archived (&#x60;queue_archived&#x60;). |  -  |
| **413** | The reason is over 16 KiB (&#x60;reason_too_large&#x60;, with &#x60;limit&#x60;). |  -  |
| **422** | The value is not one of the scorer&#39;s (&#x60;value_type&#x60;), not finite (&#x60;value_not_finite&#x60;), or outside the scorer&#39;s scale (&#x60;value_out_of_scale&#x60;, with the &#x60;scale&#x60;, 1.61.0; the item stays open). |  -  |


<a id="APIsubmitVerdictRequest"></a>
## APIsubmitVerdictRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **itemId** | **UUID** |  | |
| **submitVerdictRequest** | [**SubmitVerdictRequest**](SubmitVerdictRequest.md) |  | |



## unarchiveScorer

> Scorer unarchiveScorer(unarchiveScorerRequest)

Unarchive a scorer, so new runs can use it again

Owners only, as archiveScorer. Idempotent: unarchiving a scorer that isn&#39;t archived answers it as it is (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID scorerId = UUID.randomUUID(); // UUID | 
        try {
            Scorer result = formyl.unarchiveScorer(scorerId);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling unarchiveScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| unarchiveScorerRequest | [**APIunarchiveScorerRequest**](DefaultApi.md#APIunarchiveScorerRequest)|-|-|

### Return type

[**Scorer**](Scorer.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The scorer, not archived (&#x60;archivedAt&#x60; null). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |

## unarchiveScorerWithHttpInfo

> ApiResponse<Scorer> unarchiveScorerWithHttpInfo(unarchiveScorerRequest)

Unarchive a scorer, so new runs can use it again

Owners only, as archiveScorer. Idempotent: unarchiving a scorer that isn&#39;t archived answers it as it is (1.14.0).

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID scorerId = UUID.randomUUID(); // UUID | 
        try {
            ApiResponse<Scorer> response = formyl.unarchiveScorerWithHttpInfo(scorerId);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling unarchiveScorer");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| unarchiveScorerRequest | [**APIunarchiveScorerRequest**](DefaultApi.md#APIunarchiveScorerRequest)|-|-|

### Return type

ApiResponse<[**Scorer**](Scorer.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The scorer, not archived (&#x60;archivedAt&#x60; null). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |


<a id="APIunarchiveScorerRequest"></a>
## APIunarchiveScorerRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **scorerId** | **UUID** |  | |



## updateComputeMachine

> ComputeMachineChange updateComputeMachine(updateComputeMachineRequest)

Rename a machine, or change the models it serves

Owners only, as createComputeMachine (1.48.0). &#x60;models&#x60;, when given, replaces the list. A change of models settles again the calls of every period of every machine in its pool before the change and after it (the pools it leaves and joins split their cost anew; &#x60;resettles&#x60;); a new name alone changes no cost (&#x60;resettles&#x60; null). 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        ComputeMachineUpdate computeMachineUpdate = new ComputeMachineUpdate(); // ComputeMachineUpdate | 
        try {
            ComputeMachineChange result = formyl.updateComputeMachine(machineId, computeMachineUpdate);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling updateComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| updateComputeMachineRequest | [**APIupdateComputeMachineRequest**](DefaultApi.md#APIupdateComputeMachineRequest)|-|-|

### Return type

[**ComputeMachineChange**](ComputeMachineChange.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The machine, as changed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |

## updateComputeMachineWithHttpInfo

> ApiResponse<ComputeMachineChange> updateComputeMachineWithHttpInfo(updateComputeMachineRequest)

Rename a machine, or change the models it serves

Owners only, as createComputeMachine (1.48.0). &#x60;models&#x60;, when given, replaces the list. A change of models settles again the calls of every period of every machine in its pool before the change and after it (the pools it leaves and joins split their cost anew; &#x60;resettles&#x60;); a new name alone changes no cost (&#x60;resettles&#x60; null). 404 for a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        ComputeMachineUpdate computeMachineUpdate = new ComputeMachineUpdate(); // ComputeMachineUpdate | 
        try {
            ApiResponse<ComputeMachineChange> response = formyl.updateComputeMachineWithHttpInfo(machineId, computeMachineUpdate);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling updateComputeMachine");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| updateComputeMachineRequest | [**APIupdateComputeMachineRequest**](DefaultApi.md#APIupdateComputeMachineRequest)|-|-|

### Return type

ApiResponse<[**ComputeMachineChange**](ComputeMachineChange.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The machine, as changed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |


<a id="APIupdateComputeMachineRequest"></a>
## APIupdateComputeMachineRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |
| **computeMachineUpdate** | [**ComputeMachineUpdate**](ComputeMachineUpdate.md) |  | |



## updateComputePeriod

> ComputePeriodChange updateComputePeriod(updateComputePeriodRequest)

Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now

Owners only, as createComputeMachine (1.48.0). Each field given replaces the period&#39;s; &#x60;to&#x60; null is running now. A new &#x60;from&#x60; is held to the bounds of a new period&#39;s; the period still may not overlap another (409 &#x60;period_overlap&#x60;). The calls of the old range and the new are settled again (&#x60;resettles&#x60;; null when nothing changed). 404 for a period that isn&#39;t one of the machine&#39;s, or a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        UUID periodId = UUID.randomUUID(); // UUID | 
        ComputePeriodUpdate computePeriodUpdate = new ComputePeriodUpdate(); // ComputePeriodUpdate | 
        try {
            ComputePeriodChange result = formyl.updateComputePeriod(machineId, periodId, computePeriodUpdate);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling updateComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| updateComputePeriodRequest | [**APIupdateComputePeriodRequest**](DefaultApi.md#APIupdateComputePeriodRequest)|-|-|

### Return type

[**ComputePeriodChange**](ComputePeriodChange.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The period, as changed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |

## updateComputePeriodWithHttpInfo

> ApiResponse<ComputePeriodChange> updateComputePeriodWithHttpInfo(updateComputePeriodRequest)

Change a period&#39;s start, end or rate; a machine stopped now is its period&#39;s &#x60;to&#x60; set to now

Owners only, as createComputeMachine (1.48.0). Each field given replaces the period&#39;s; &#x60;to&#x60; null is running now. A new &#x60;from&#x60; is held to the bounds of a new period&#39;s; the period still may not overlap another (409 &#x60;period_overlap&#x60;). The calls of the old range and the new are settled again (&#x60;resettles&#x60;; null when nothing changed). 404 for a period that isn&#39;t one of the machine&#39;s, or a machine that isn&#39;t one of the workspace&#39;s live machines.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID machineId = UUID.randomUUID(); // UUID | A machine of the workspace (listComputeMachines).
        UUID periodId = UUID.randomUUID(); // UUID | 
        ComputePeriodUpdate computePeriodUpdate = new ComputePeriodUpdate(); // ComputePeriodUpdate | 
        try {
            ApiResponse<ComputePeriodChange> response = formyl.updateComputePeriodWithHttpInfo(machineId, periodId, computePeriodUpdate);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling updateComputePeriod");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| updateComputePeriodRequest | [**APIupdateComputePeriodRequest**](DefaultApi.md#APIupdateComputePeriodRequest)|-|-|

### Return type

ApiResponse<[**ComputePeriodChange**](ComputePeriodChange.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | The period, as changed. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;); the read names no project and the key is not limited to one (&#x60;project_required&#x60;); or the window is longer than 30 days and the workspace&#39;s retention (&#x60;range_too_long&#x60;). 1.34.0: a CLI sign-in&#39;s request names no workspace (&#x60;workspace_required&#x60;), or a key it makes names no project (&#x60;project_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | Another of the workspace&#39;s machines has the name (&#x60;name_taken&#x60;), or the period would overlap another of the machine&#39;s (&#x60;period_overlap&#x60;, naming it in &#x60;periodId&#x60;). |  -  |
| **422** | Over a cap, with &#x60;limit&#x60;: the workspace&#39;s machines (&#x60;too_many_machines&#x60;, 50), a machine&#39;s periods (&#x60;too_many_periods&#x60;, 2,000), or the machines serving one model (&#x60;too_many_machines_for_model&#x60;, 10, naming &#x60;provider&#x60; and &#x60;model&#x60;); a period that starts before the workspace&#39;s retained data or more than a day from now (&#x60;period_out_of_range&#x60;, with &#x60;earliest&#x60; and &#x60;latest&#x60;), or ends before it starts (&#x60;invalid_period&#x60;). |  -  |


<a id="APIupdateComputePeriodRequest"></a>
## APIupdateComputePeriodRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **machineId** | **UUID** | A machine of the workspace (listComputeMachines). | |
| **periodId** | **UUID** |  | |
| **computePeriodUpdate** | [**ComputePeriodUpdate**](ComputePeriodUpdate.md) |  | |



## uploadScores

> UploadScores200Response uploadScores(uploadScoresRequest)

Upload scores of completed outputs, all or none

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;, which is kept, for its run, on each score it records. A score is one output (&#x60;caseKey&#x60;, &#x60;trial&#x60;) scored by one of the run&#39;s scorers (&#x60;scorer&#x60;: its ID or its name; a run&#39;s scorers have one name each), of kind &#x60;upload&#x60;: &#x60;check&#x60; and &#x60;judge&#x60; scores are formyl&#39;s own, and &#x60;human&#x60; scores are people&#39;s verdicts, written by review (422 &#x60;scorer_not_uploadable&#x60;). The value is a number, a boolean or a label (a string of 1 to 200 characters), as the scorer&#39;s &#x60;valueType&#x60; says; anything else, or none, is 422 &#x60;value_type&#x60;, and NaN or infinity (as Python&#39;s json writes them, bare, or a number too big) 422 &#x60;value_not_finite&#x60;. The output must be completed (409 &#x60;output_not_complete&#x60;). A score is recorded once: one already recorded with the same value and reason is answered as if recorded now and nothing changes (a replay after a lost answer, under the same key or a new one); with another value or reason it is 409, &#x60;idempotency_key_reused&#x60; when this key recorded it and &#x60;score_exists&#x60; otherwise. A score is never replaced: to correct a run&#39;s scores, make a new run, send its outcomes again with &#x60;completeOutputs&#x60; and upload the corrected scores. Up to 10,000 scores a request, a reason at most 16 KiB, the body at most 32 MiB: over a limit, 413 naming it. Scores can be uploaded after the run is finished. Answers each score&#39;s ID, in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        UploadScoresRequest uploadScoresRequest = new UploadScoresRequest(); // UploadScoresRequest | 
        try {
            UploadScores200Response result = formyl.uploadScores(runId, idempotencyKey, uploadScoresRequest);
            System.out.println(result);
        } catch (ApiException e) {
            System.err.println("Exception when calling uploadScores");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| uploadScoresRequest | [**APIuploadScoresRequest**](DefaultApi.md#APIuploadScoresRequest)|-|-|

### Return type

[**UploadScores200Response**](UploadScores200Response.md)


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each score&#39;s ID, with its output&#39;s and scorer&#39;s. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | An output scored is not completed (&#x60;output_not_complete&#x60;, with &#x60;outputs&#x60;), or a score sent is recorded already with another value or reason: under this key (&#x60;idempotency_key_reused&#x60;) or another (&#x60;score_exists&#x60;), with &#x60;scores&#x60;. Nothing was recorded. |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;reason_too_large&#x60; (bytes a reason, with the scores over it), &#x60;too_many_scores_in_request&#x60; (10,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |
| **422** | A scorer that is not the run&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60; as sent) or takes no uploads (&#x60;scorer_not_uploadable&#x60;, with their names); a value not of its scorer&#39;s type (&#x60;value_type&#x60;, each with the &#x60;valueType&#x60;), NaN or infinite (&#x60;value_not_finite&#x60;), outside its scorer&#39;s scale (&#x60;value_out_of_scale&#x60;, each with the &#x60;scale&#x60;, 1.61.0), or a label over 200 characters (&#x60;label_too_long&#x60;); one score sent twice (&#x60;duplicate_score&#x60;); a case key the run&#39;s version doesn&#39;t hold (&#x60;unknown_case&#x60;), or a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;). |  -  |

## uploadScoresWithHttpInfo

> ApiResponse<UploadScores200Response> uploadScoresWithHttpInfo(uploadScoresRequest)

Upload scores of completed outputs, all or none

Needs the &#x60;write&#x60; scope and an &#x60;Idempotency-Key&#x60;, which is kept, for its run, on each score it records. A score is one output (&#x60;caseKey&#x60;, &#x60;trial&#x60;) scored by one of the run&#39;s scorers (&#x60;scorer&#x60;: its ID or its name; a run&#39;s scorers have one name each), of kind &#x60;upload&#x60;: &#x60;check&#x60; and &#x60;judge&#x60; scores are formyl&#39;s own, and &#x60;human&#x60; scores are people&#39;s verdicts, written by review (422 &#x60;scorer_not_uploadable&#x60;). The value is a number, a boolean or a label (a string of 1 to 200 characters), as the scorer&#39;s &#x60;valueType&#x60; says; anything else, or none, is 422 &#x60;value_type&#x60;, and NaN or infinity (as Python&#39;s json writes them, bare, or a number too big) 422 &#x60;value_not_finite&#x60;. The output must be completed (409 &#x60;output_not_complete&#x60;). A score is recorded once: one already recorded with the same value and reason is answered as if recorded now and nothing changes (a replay after a lost answer, under the same key or a new one); with another value or reason it is 409, &#x60;idempotency_key_reused&#x60; when this key recorded it and &#x60;score_exists&#x60; otherwise. A score is never replaced: to correct a run&#39;s scores, make a new run, send its outcomes again with &#x60;completeOutputs&#x60; and upload the corrected scores. Up to 10,000 scores a request, a reason at most 16 KiB, the body at most 32 MiB: over a limit, 413 naming it. Scores can be uploaded after the run is finished. Answers each score&#39;s ID, in the order sent.

### Example

```java
import ai.formyl.Formyl;
import ai.formyl.client.ApiException;
import ai.formyl.client.ApiResponse;
import ai.formyl.model.*;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.util.*;

public class Example {
    public static void main(String[] args) {
        // The key is FORMYL_API_KEY's; the API FORMYL_API_URL's, https://api.formyl.ai unless it is set.
        Formyl formyl = Formyl.fromEnv();
        UUID runId = UUID.randomUUID(); // UUID | 
        String idempotencyKey = "idempotencyKey_example"; // String | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run.
        UploadScoresRequest uploadScoresRequest = new UploadScoresRequest(); // UploadScoresRequest | 
        try {
            ApiResponse<UploadScores200Response> response = formyl.uploadScoresWithHttpInfo(runId, idempotencyKey, uploadScoresRequest);
            System.out.println("Status code: " + response.getStatusCode());
            System.out.println("Response headers: " + response.getHeaders());
            System.out.println("Response body: " + response.getData());
        } catch (ApiException e) {
            System.err.println("Exception when calling uploadScores");
            System.err.println("Status code: " + e.getCode());
            System.err.println("Reason: " + e.getResponseBody());
        }
    }
}
```

### Parameters

|    Name      |    Type       | Description   |     Notes    |
|------------- | ------------- | ------------- | -------------|
| uploadScoresRequest | [**APIuploadScoresRequest**](DefaultApi.md#APIuploadScoresRequest)|-|-|

### Return type

ApiResponse<[**UploadScores200Response**](UploadScores200Response.md)>


### Authorization

[bearer](../README.md#bearer)

### HTTP request headers

- **Content-Type**: application/json
- **Accept**: application/json

### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Each score&#39;s ID, with its output&#39;s and scorer&#39;s. |  -  |
| **400** | The request is not valid (&#x60;bad_request&#x60;), or it has no &#x60;Idempotency-Key&#x60; (&#x60;idempotency_key_required&#x60;). |  -  |
| **401** | No token, or a bad, expired or revoked one (&#x60;unauthorized&#x60;); a CLI sign-in past its time (&#x60;sign_in_expired&#x60;) or of a suspended account (&#x60;account_suspended&#x60;), 1.34.0. |  -  |
| **403** | Refused: the session has no active organization (&#x60;no_workspace&#x60;); an API key lacks the scope the operation needs (&#x60;forbidden_scope&#x60;); an API key limited to one project names another project (&#x60;forbidden_project&#x60;); the caller may not do this to someone else&#39;s key (&#x60;forbidden&#x60;, revokeApiKey); or the operation is an owner&#39;s (&#x60;owner_required&#x60;: setPrice, deletePrice, archiveScorer, unarchiveScorer, createProviderKey, deleteProviderKey and, 1.48.0, the compute machines&#39; and periods&#39; changes take a signed-in owner or an &#x60;admin&#x60; key an owner made); or the caller is an API key where the operation is a person&#39;s (&#x60;person_required&#x60;: nextReviewItem, submitVerdict, skipReviewItem, getEmailChoices and setEmailChoice). 1.34.0: a CLI sign-in is a person, but these and the operations kept to the console refuse it (&#x60;person_required&#x60;, or &#x60;session_required&#x60;: deleteProject, the device codes&#39; lookup, approval and denial, listCliSignIns, createApiKey asking for &#x60;admin&#x60;, createProviderKey and deleteProviderKey); its person isn&#39;t a member of the workspace its header names (&#x60;not_member&#x60;). |  -  |
| **404** | No such thing in this workspace. |  -  |
| **409** | An output scored is not completed (&#x60;output_not_complete&#x60;, with &#x60;outputs&#x60;), or a score sent is recorded already with another value or reason: under this key (&#x60;idempotency_key_reused&#x60;) or another (&#x60;score_exists&#x60;), with &#x60;scores&#x60;. Nothing was recorded. |  -  |
| **413** | Over a limit, named in &#x60;error&#x60; and &#x60;limit&#x60;: &#x60;reason_too_large&#x60; (bytes a reason, with the scores over it), &#x60;too_many_scores_in_request&#x60; (10,000) or &#x60;request_too_large&#x60; (bytes a request body). |  -  |
| **422** | A scorer that is not the run&#39;s (&#x60;unknown_scorer&#x60;, with &#x60;scorers&#x60; as sent) or takes no uploads (&#x60;scorer_not_uploadable&#x60;, with their names); a value not of its scorer&#39;s type (&#x60;value_type&#x60;, each with the &#x60;valueType&#x60;), NaN or infinite (&#x60;value_not_finite&#x60;), outside its scorer&#39;s scale (&#x60;value_out_of_scale&#x60;, each with the &#x60;scale&#x60;, 1.61.0), or a label over 200 characters (&#x60;label_too_long&#x60;); one score sent twice (&#x60;duplicate_score&#x60;); a case key the run&#39;s version doesn&#39;t hold (&#x60;unknown_case&#x60;), or a trial past the run&#39;s (&#x60;trial_out_of_range&#x60;). |  -  |


<a id="APIuploadScoresRequest"></a>
## APIuploadScoresRequest
### Properties

|     Name      |    Type       | Description   |     Notes    |
| ------------- | ------------- | ------------- | -------------|
| **runId** | **UUID** |  | |
| **idempotencyKey** | **String** | Chosen by the client for each request it may send again (a UUID will do), printable ASCII. Keys are kept per run. | |
| **uploadScoresRequest** | [**UploadScoresRequest**](UploadScoresRequest.md) |  | |


