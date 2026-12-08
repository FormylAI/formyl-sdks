# formyl Ruby SDK

Installed from this repository for now; it will be on RubyGems as `formyl`.

In the `Gemfile`:

```ruby
gem "formyl", git: "https://github.com/FormylAI/formyl-sdks", glob: "ruby/*.gemspec"
```

It needs Ruby 3.3 or later. The SDK is formyl's public API client: every operation of the API, called from Ruby. It
sends requests with [Faraday](https://lostisland.github.io/faraday/), its one dependency (with `logger`).

## The client

```ruby
require "formyl"

client = Formyl.client
begin
  me = client.get_me
  puts "#{me.workspace.name} #{me.role}"
rescue Formyl::ApiError => e
  puts "#{e.code}: #{e.response_body}"
end
```

An answer that isn't a success raises a `Formyl::ApiError`, read by its status (below), so the `rescue` shows a 401
from a bad key, say.

`Formyl.client` reads:

- `FORMYL_API_KEY`: an API key of your workspace (the console makes one on its API keys page). Without one, it raises
  an `ArgumentError` naming the variable. The client sends the key only as `Authorization: Bearer <key>`, never follows
  a redirect (so the key goes to the API's address only), and never shows it: `inspect`, `to_s` and `pp` show
  `api_key=[redacted]`.
- `FORMYL_API_URL`: the API, `https://api.formyl.ai` unless you set it.

`Formyl.client(api_key:, base_url:)` takes them in code instead; what it isn't given is read from the environment as
above:

```ruby
require "formyl"

key = ENV.fetch("MY_FORMYL_KEY", "your-api-key")
client = Formyl.client(api_key: key, base_url: "https://api.formyl.ai")
puts client.inspect # #<Formyl::Client base_url="https://api.formyl.ai" api_key=[redacted]>
```

A value it can't use raises an `ArgumentError` naming the argument or the variable it came from. The client sends
`User-Agent: formyl-ruby/<version>`. Its configuration (`client.api_client.config`, a `Formyl::Configuration`) is its
own: set its `timeout` (60 seconds unless you do), or add Faraday middleware with `configure_faraday_connection`, before
the first call.

Every operation is a method of the client, named as in the API in snake case (`get_me`, `list_projects`, `create_run`,
`upload_scores` and the rest), taking its required parameters in the API's order and its optional ones as a hash:

```ruby
require "formyl"

client = Formyl.client
begin
  page = client.search_traces(project: "support", limit: 20)
  puts "#{page.traces.size} traces"
rescue Formyl::ApiError => e
  puts "#{e.code}: #{e.response_body}"
end
```

The request and answer types are classes of `Formyl`, made from a hash of their fields in snake case
(`Formyl::CreateRunRequest.new(dataset: id, version: 2, name: "nightly", source: Formyl::NewRunSource::SDK)`). A
request's required field left out raises an `ArgumentError` when it is made, never sent as a default. Each
operation's `_with_http_info` variant (`get_me_with_http_info`) returns the answer, its status and its headers.
[`generated/README.md`](generated/README.md) lists every operation and type, each with its page in `generated/docs/`.
Each page's example runs as it is, but for two: openapi-generator makes no example of a score's or a verdict's value (a
number, boolean or label), so `submit_verdict`'s and `upload_scores`' leave it `nil`, which the request refuses; give
it one.

## Answers, by status

An answer that isn't a success raises `Formyl::ApiError`: its `code` is the HTTP status (`nil` when the API couldn't
be reached), and its `response_body` the body as sent, the JSON the API documents for that status: an `ErrorBody` for
most errors, whose `error` is the code such as `not_found`; a `RunLimit` for `create_run`'s 413. Read the body once
you have matched on the status:

```ruby
require "formyl"
require "json"

client = Formyl.client
begin
  dataset = client.get_dataset("00000000-0000-4000-8000-000000000000")
  puts dataset.name
rescue Formyl::ApiError => e
  raise unless e.code == 404

  body = Formyl::ErrorBody.build_from_hash(JSON.parse(e.response_body, symbolize_names: true))
  puts "no such dataset: #{body.error}"
end
```

Answers from a newer version of the API still read: a field this SDK doesn't know is skipped, and an enum value it
doesn't list reads as `"unknown_default_open_api"` (each enum's `UNKNOWN_DEFAULT_OPEN_API`). A bound the spec gives a
request (a length, a range) is the API's to check, never one an answer is refused for. A field the API answers as
`null` is `nil`. Integers are Ruby's `Integer` (times in microseconds and costs in millionths of a dollar outgrow 32
bits), other numbers `Float`, as JavaScript reads the API's JSON. Times are `Time`. A score's value (`ScoreValue`) is a
`Float`, `true` or `false`, or a label (`String`), or `nil`. Every answer is read as UTF-8.

## Tracing needs no SDK

formyl reads traces as OpenTelemetry sends them. Set up OpenTelemetry Ruby with the OTLP exporter over HTTP, as the
[Ruby guide](https://formyl.ai/docs/opentelemetry/ruby) shows.

## Evaluating an agent

`formyl eval`, formyl's command-line tool, evaluates an agent written in any language, Ruby included: it runs your
agent over a dataset's cases, scores the outputs, and compares the run with a baseline. See
[evaluations](https://formyl.ai/docs/evaluations).

## Where this code comes from

This client is generated by [openapi-generator](https://openapi-generator.tech) from formyl's API spec, in formyl's own
repository, with a hand-written constructor (`lib/formyl/client.rb`). This repository is a copy of it, so it takes no
pull requests: write to support@formyl.ai about an issue or a change you need.

## Licence

MIT: see [LICENSE](LICENSE).
