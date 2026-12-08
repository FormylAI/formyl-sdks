# Formyl.Model.Thinking
1.35.0. Whether the model thinks before it answers. `off`: what the Vercel AI SDK sends for `reasoning: 'none'` (Anthropic's thinking disabled, OpenAI's and an OpenAI-compatible server's `reasoning_effort` `none`, Gemini's thinking budget 0; a model that can't turn thinking off is sent its lowest, as the SDK sends it). `on`: the provider's own way to turn it on (Anthropic's adaptive thinking, OpenAI's `medium` effort, Gemini's dynamic thinking or its `high` level), with no budget. Absent: the provider's default. Either may be refused by a model that can't take it, answered as `provider_refused`: `on` by a model that doesn't think (Claude before 4.6, a GPT-4 model, Gemini 2.0) or with `temperature` or `topP` set on Anthropic and OpenAI's reasoning models; `off` by a model that doesn't think and takes no thinking field (`gpt-4o`, Gemini 2.0, Gemma), where leaving it out works. Thinking counts against `maxTokens`.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------

[[Back to Model list]](../../README.md#documentation-for-models) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to README]](../../README.md)

