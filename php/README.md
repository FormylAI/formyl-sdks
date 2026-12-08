# formyl PHP SDK

Installed from this repository for now; it will be on Packagist as `formyl/formyl`.

Composer reads a repository's `composer.json` only at its root, so a `vcs` repository can't name `php/`: clone the
repository, add a `path` repository pointing at `formyl-sdks/php`, then require `formyl/formyl` at `@dev`:

```sh
git clone https://github.com/FormylAI/formyl-sdks
cd your-project
composer config repositories.formyl path ../formyl-sdks/php
composer require formyl/formyl:@dev
```

It needs PHP 8.3 or later, with the `json` and `mbstring` extensions. The SDK is formyl's public API client: every
operation of the API, called from PHP. It sends requests with [Guzzle](https://docs.guzzlephp.org/), its one library
dependency (with the PSR interfaces Guzzle implements).

## The client

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
try {
    $me = $client->getMe();
    echo $me->getWorkspace()->getName(), ' ', $me->getRole(), PHP_EOL;
} catch (Formyl\ApiException $e) {
    if ($e->getCode() !== 401) {
        throw $e;
    }
    echo 'The key was refused: ', $e->getResponseBody(), PHP_EOL;
}
```

An answer that isn't a success throws a `Formyl\ApiException`, read by its status (below), so the `catch` sees a 401
from a bad key, say.

`Formyl\Client::fromEnv()` reads:

- `FORMYL_API_KEY`: an API key of your workspace (the console makes one on its API keys page). Without one, it throws
  an `InvalidArgumentException` naming the variable. The client sends the key only as `Authorization: Bearer <key>`,
  never follows a redirect (so the key goes to the API's address only), and never shows it: `var_dump`, `print_r` and
  `var_export` of the client or its configuration show no key, and a failing constructor's trace doesn't either.
- `FORMYL_API_URL`: the API, `https://api.formyl.ai` unless you set it.

`new Formyl\Client(apiKey: $key, baseUrl: $url)` takes them in code instead, and reads neither variable (`baseUrl` is
`https://api.formyl.ai` unless given):

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$key = getenv('MY_FORMYL_KEY') ?: 'your-api-key';
$client = new Formyl\Client(apiKey: $key, baseUrl: 'https://api.formyl.ai');
print_r($client); // Formyl\Client Object ( [baseUrl] => https://api.formyl.ai [apiKey] => [redacted] [userAgent] => formyl-php/0.1.0 )
```

A value it can't use throws an `InvalidArgumentException` naming the argument or the variable it came from. The client
sends `User-Agent: formyl-php/<version>`. It is the generated `Formyl\Api\DefaultApi`, with its own configuration
(`$client->getConfig()`, a `Formyl\Configuration`), never the generator's global one. Don't turn on its `setDebug()`
where the output is kept: Guzzle's debug output shows each request's headers, the key included.

Every operation is a method of the client, named as in the API (`getMe`, `listProjects`, `createRun`, `uploadScores`
and the rest), taking its required parameters in the API's order and its optional ones after them, by name:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
try {
    $page = $client->searchTraces(project: 'support', limit: 20);
    echo count($page->getTraces()), ' traces', PHP_EOL;
} catch (Formyl\ApiException $e) {
    echo $e->getCode(), ': ', $e->getResponseBody(), PHP_EOL;
}
```

The request and answer types are classes of `Formyl\Model`, made from an array of their fields in snake case
(`new Formyl\Model\CreateRunRequest(['dataset' => $id, 'version' => 2, 'name' => 'nightly', 'source' =>
Formyl\Model\NewRunSource::SDK])`), read with getters (`$run->getPromptVersionId()`). A request's required field is
never given a default: one left out isn't sent, the API refuses the request (400, naming it), and `$request->valid()`
and `$request->listInvalidProperties()` say so before you send it. One type has the generated name of a word PHP
reserves: a dataset's case is `Formyl\Model\ModelCase`. Each operation's `WithHttpInfo` variant (`getMeWithHttpInfo`)
returns the answer, its status and its headers, and its `Async` variant a Guzzle promise.
[`generated/README.md`](generated/README.md) lists every operation and type, each with its page in `generated/docs/`,
whose examples run as they are.

## Answers, by status

An answer that isn't a success throws `Formyl\ApiException`: its `getCode()` is the HTTP status (`0` when the API
couldn't be reached), its `getResponseObject()` the body read as the type the API documents for that status (an
`ErrorBody` for most errors, whose `getError()` is the code such as `not_found`; a `RunLimit` for `createRun`'s 413), and
its `getResponseBody()` the body as sent. Match on the status, then read the body:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$client = Formyl\Client::fromEnv();
try {
    $dataset = $client->getDataset('00000000-0000-4000-8000-000000000000');
    echo $dataset->getName(), PHP_EOL;
} catch (Formyl\ApiException $e) {
    if ($e->getCode() !== 404) {
        throw $e;
    }
    $body = $e->getResponseObject();
    assert($body instanceof Formyl\Model\ErrorBody);
    echo 'no such dataset: ', $body->getError(), PHP_EOL;
}
```

The generated methods' `@return` types list the error bodies beside the answer, as openapi-generator writes them for a
Guzzle client that doesn't throw on errors; `Formyl\Client` always throws them as `Formyl\ApiException`, so its methods
return the answer only. A static analyser may need an `assert($me instanceof Formyl\Model\Me)`.

Answers from a newer version of the API still read: a field this SDK doesn't know is skipped, and an enum value it
doesn't list reads as `'unknown_default_open_api'` (each enum's `UNKNOWN_DEFAULT_OPEN_API`). A bound the spec gives a
request's field (a length, a range) is the API's to check, never one an answer is refused for; an operation's
parameters keep the generator's checks (more than 5 `getComparison` candidates throws an `InvalidArgumentException`
before anything is sent). A field the API answers as `null` is `null`. Integers are PHP's `int` (64 bits: times in
microseconds and costs in millionths of a dollar outgrow 32), other numbers `float`. Times are `\DateTime`; send a
`\DateTime` or a `\DateTimeImmutable`, which goes out in RFC 3339 in UTC. A score's value (`ScoreValue`) is a number
(`int` or `float`, as the JSON wrote it), `true` or `false`, a label (`string`), or `null`. Every answer is read as
UTF-8.

## Tracing needs no SDK

formyl reads traces as OpenTelemetry sends them. Set up OpenTelemetry PHP with the OTLP exporter over HTTP, as the
[PHP guide](https://formyl.ai/docs/opentelemetry/php) shows.

## Evaluating an agent

`formyl eval`, formyl's command-line tool, evaluates an agent written in any language, PHP included: it runs your agent
over a dataset's cases, scores the outputs, and compares the run with a baseline. See
[evaluations](https://formyl.ai/docs/evaluations).

## Where this code comes from

This client is generated by [openapi-generator](https://openapi-generator.tech) from formyl's API spec, in formyl's own
repository, with a hand-written constructor (`src/Client.php`). This repository is a copy of it, so it takes no pull
requests: write to support@formyl.ai about an issue or a change you need.

## Licence

MIT: see [LICENSE](LICENSE).
