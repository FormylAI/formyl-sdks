# Formyl.Model.GetSetup200ResponseSteps

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**KeyMade** | **DateTimeOffset** |  | 
**ExporterSeen** | **DateTimeOffset** | When ingest first heard a request with a valid key of the workspace holding the &#x60;ingest&#x60; scope, accepted or refused (a missing, wrong or forbidden project header too), before any trace is searchable (1.32.0). | [optional] 
**FirstTrace** | **DateTimeOffset** |  | 
**FirstCases** | **DateTimeOffset** | When the workspace&#39;s first case was added, by any path (1.14.0). | [optional] 
**FirstScorer** | **DateTimeOffset** | When the workspace&#39;s first scorer was made, of any kind; archiving it later changes nothing (1.32.0). | [optional] 
**FirstEvaluation** | **DateTimeOffset** | When the workspace&#39;s first run finished (1.14.0). | [optional] 

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

