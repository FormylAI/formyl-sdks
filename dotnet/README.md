# formyl .NET SDK

Installed from this repository for now; it will be on NuGet as `Formyl`.

From source: clone, then `dotnet add reference formyl-sdks/dotnet/src/Formyl/Formyl.csproj`:

```sh
git clone https://github.com/FormylAI/formyl-sdks
dotnet add reference formyl-sdks/dotnet/src/Formyl/Formyl.csproj
```

It needs .NET 10 or later. The SDK is formyl's public API client: every operation of the API, called from C# (or any
.NET language). It uses .NET's own `HttpClient` and `System.Text.Json`, and depends on one package,
`Microsoft.Extensions.Logging.Abstractions`.

## The client

```csharp
using System;
using Formyl;
using Formyl.Api;
using Formyl.Model;

using FormylClient formyl = FormylClient.FromEnvironment();
IGetMeApiResponse response = await formyl.GetMeAsync();
if (response.TryOk(out Me? me))
    Console.WriteLine($"{me.Workspace.Name} {me.Role}");
else
    Console.WriteLine($"{(int)response.StatusCode}: {response.RawContent}");
```

An answer that isn't a success throws nothing: it is read by its status (below), so the `else` shows a 401 from a bad
key, say.

`FormylClient.FromEnvironment()` reads:

- `FORMYL_API_KEY`: an API key of your workspace (the console makes one on its API keys page). Without one, it throws
  an `InvalidOperationException` naming the variable. The client sends the key only as `Authorization: Bearer <key>`,
  never follows a redirect (so the key goes to the API's address only), and never shows it: `ToString()` and the
  debugger show `[redacted]`.
- `FORMYL_API_URL`: the API, `https://api.formyl.ai` unless you set it.

`FormylClient.CreateBuilder()` gives them in code instead; what it isn't given is read from the environment as above:

```csharp
using System;
using System.Net.Http;
using Formyl;

string key = args[0];
using HttpClient http = new() { Timeout = TimeSpan.FromSeconds(30) };
using FormylClient formyl = FormylClient.CreateBuilder()
    .ApiKey(key)
    .BaseUrl("https://api.formyl.ai")
    .HttpClient(http)
    .Build();
```

`HttpClient` is optional: give one (from `IHttpClientFactory`, say) and its handlers, proxy, timeout and default
headers apply. The SDK uses it as it is and never changes it; it sets the key and the user agent
(`formyl-dotnet/<version>`) on each request, and sends each to the base URL whatever the client's `BaseAddress`. Its
redirect policy is its own (.NET drops the `Authorization` header when it follows one). Disposing the `FormylClient`
disposes only the `HttpClient` it made itself. A value the builder can't use throws an `ArgumentException` naming the
method.

Every operation is a method of `FormylClient`, named as in the API with `Async` added (`GetMeAsync`,
`ListProjectsAsync`, `CreateRunAsync`, `UploadScoresAsync` and the rest), taking its required parameters in the API's
order; an optional one is given by name:

```csharp
using System;
using Formyl;
using Formyl.Api;
using Formyl.Model;

using FormylClient formyl = FormylClient.FromEnvironment();
ISearchTracesApiResponse traces = await formyl.SearchTracesAsync(project: "support", limit: 20);
if (traces.TryOk(out SearchTraces200Response? page))
    Console.WriteLine($"{page.Traces.Count} traces");
```

The request and answer types are in `Formyl.Model`. A request's required fields are its constructor's parameters
(`new CreateRunRequest(dataset, version, name, NewRunSource.Sdk)`), so none can be left out, and an optional one is
given by name; an enum left at its type's default (`0`, no value of the API's) is refused, never sent.
[`generated/README.md`](generated/README.md) lists every operation and type, each with its page in `generated/docs/`.

## Answers, by status

Each operation answers its own response type, which says which HTTP status came and reads the body as the type the API
documents for that status: `StatusCode`; `Is<Status>` (`IsOk`, `IsCreated`, `IsNotFound`, `IsContentTooLarge` …);
and `<Status>()` or `Try<Status>(out …)`, the body read as that type (`ErrorBody` for most errors, whose `Error` is the
code such as `not_found`; `RunLimit` for `CreateRunAsync`'s 413). `RawContent` is the body as sent, for any status.
An answer that isn't a success throws nothing:

```csharp
using System;
using Formyl;
using Formyl.Api;

using FormylClient formyl = FormylClient.FromEnvironment();
IGetDatasetApiResponse response = await formyl.GetDatasetAsync(Guid.Parse(args[0]));
if (response.TryOk(out var dataset))
    Console.WriteLine(dataset.Name);
else if (response.IsNotFound)
    Console.WriteLine("no such dataset: " + response.NotFound()?.Error);
else
    Console.WriteLine($"{(int)response.StatusCode}: {response.RawContent}");
```

Answers from a newer version of the API still decode: a field this SDK doesn't know is skipped, and an enum value it
doesn't list reads as that enum's `UnknownDefaultOpenApi`. A field the API may answer as `null` is nullable (`T?`);
an optional one also has an `…Option` property, whose `IsSet` tells a field answered as `null` from one left out.
Integers are `long` (times in microseconds and costs in millionths of a dollar outgrow 32 bits), other numbers
`double`, as JavaScript reads the API's JSON. A score's value (`ScoreValue`) is a number, a boolean or a label: its
`Double`, `Bool` or `String`, the other two null. Every answer is read as UTF-8. A field named `version` is `VarVersion` in C# (the generator's name for
it).

## Tracing needs no SDK

formyl reads traces as OpenTelemetry sends them. Set up OpenTelemetry .NET with the OTLP exporter over HTTP, as the
[.NET guide](https://formyl.ai/docs/opentelemetry/dotnet) shows.

## Evaluating an agent

`formyl eval`, formyl's command-line tool, evaluates an agent written in any language, .NET included: it runs your
agent over a dataset's cases, scores the outputs, and compares the run with a baseline. See
[evaluations](https://formyl.ai/docs/evaluations).

## Where this code comes from

This client is generated by [openapi-generator](https://openapi-generator.tech) from formyl's API spec, in formyl's own
repository, with a hand-written constructor (`src/Formyl/FormylClient.cs` and `FormylClientBuilder.cs`). This
repository is a copy of it, so it takes no pull requests: write to support@formyl.ai about an issue or a change you
need.

## Licence

MIT: see [LICENSE](LICENSE).
