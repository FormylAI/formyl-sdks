# formyl SDKs

The SDKs of [formyl](https://formyl.ai)'s public API, one directory for each language. Each calls every operation of
the API with an API key of your workspace (`FORMYL_API_KEY`); each directory's README shows how.

| Language | Directory | Install |
| --- | --- | --- |
| Python | [`python/`](python) | From PyPI: `pip install formyl` |
| TypeScript | [`typescript/`](typescript) | From npm: `npm install @formyl/sdk` |
| Go | [`go/`](go) | `go get github.com/FormylAI/formyl-sdks/go@main` |
| Rust | [`rust/`](rust) | In `Cargo.toml`: `formyl = { git = "https://github.com/FormylAI/formyl-sdks", branch = "main" }` |
| Java | [`java/`](java) | Clone this repository, then `mvn -f formyl-sdks/java install` and depend on `ai.formyl:formyl` |
| .NET | [`dotnet/`](dotnet) | Clone this repository, then `dotnet add reference formyl-sdks/dotnet/src/Formyl/Formyl.csproj` |
| Ruby | [`ruby/`](ruby) | In the `Gemfile`: `gem "formyl", git: "https://github.com/FormylAI/formyl-sdks", glob: "ruby/*.gemspec"` |
| PHP | [`php/`](php) | Clone this repository, add a `path` repository at `formyl-sdks/php`, then `composer require formyl/formyl:@dev` |

The Python and TypeScript SDKs are published to PyPI and npm, and their directories here only point there. The other
six are installed from this repository for now, as above; each will be published to its language's package site
later. Their directories' READMEs give the details: the versions of the language they need, the client, errors and
more.

Traces need no SDK: formyl reads them as OpenTelemetry sends them. The guides are at https://formyl.ai/docs.

## Where this code comes from

This repository is written by a mirror from formyl's own repository, where the SDKs are built and tested: the six
API clients are generated there from formyl's API spec. Each change there is copied here, so this repository takes no
pull requests. To report an issue, or to ask for a change you need, write to support@formyl.ai.

## Licence

MIT: see [LICENSE](LICENSE).
