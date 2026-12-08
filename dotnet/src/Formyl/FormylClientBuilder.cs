using System;
using System.Diagnostics;
using System.Linq;
using System.Net.Http;

namespace Formyl;

/// <summary>
/// Makes a <see cref="FormylClient"/> from values given in code; each one left out is read as
/// <see cref="FormylClient.FromEnvironment"/> reads it. <c>FormylClient.CreateBuilder()</c> gives one.
/// </summary>
[DebuggerDisplay("{ToString(),nq}")]
[DebuggerTypeProxy(typeof(BuilderDebugView))]
public sealed class FormylClientBuilder
{
    private string? _apiKey;
    private string? _baseUrl;
    private HttpClient? _httpClient;

    internal FormylClientBuilder()
    {
    }

    /// <summary>The API key, in place of <c>FORMYL_API_KEY</c>.</summary>
    /// <exception cref="ArgumentException">The key is blank, or holds a character an HTTP header can't carry.</exception>
    public FormylClientBuilder ApiKey(string apiKey)
    {
        string key = apiKey?.Trim() ?? "";
        if (key.Length == 0)
        {
            throw new ArgumentException(
                "formyl: the key given to ApiKey is empty; give a key, or leave ApiKey out to read " + FormylClient.ApiKeyVariable,
                nameof(apiKey));
        }

        if (!CanBeAHeader(key))
            throw new ArgumentException("formyl: ApiKey holds a character an HTTP header can't carry, such as a line break", nameof(apiKey));
        _apiKey = key;
        return this;
    }

    /// <summary>
    /// The API's base URL, in place of <c>FORMYL_API_URL</c> (<see cref="FormylClient.DefaultBaseUrl"/> when neither is
    /// given): an http or https URL with a host, and no credentials, query or fragment.
    /// </summary>
    /// <exception cref="ArgumentException">The URL isn't one; the message doesn't repeat it.</exception>
    public FormylClientBuilder BaseUrl(string baseUrl)
    {
        _baseUrl = ParseBaseUrl(baseUrl) ?? throw new ArgumentException(BadUrl("BaseUrl"), nameof(baseUrl));
        return this;
    }

    /// <summary>
    /// The HttpClient requests go through (one from IHttpClientFactory, say), in place of the client's own: its handlers,
    /// proxy, timeout and default headers apply, and it is used as it is, never changed. The key and the user agent are
    /// set on each request, and requests go to the base URL whatever its BaseAddress. Its redirect policy is its own: a
    /// handler that follows redirects drops the key's Authorization header when it does (.NET's). Disposing the
    /// <see cref="FormylClient"/> leaves it to the caller.
    /// </summary>
    public FormylClientBuilder HttpClient(HttpClient httpClient)
    {
        ArgumentNullException.ThrowIfNull(httpClient);
        _httpClient = httpClient;
        return this;
    }

    /// <summary>The client.</summary>
    /// <exception cref="InvalidOperationException">
    /// A value read from the environment is missing or can't be used; the message names the variable.
    /// </exception>
    public FormylClient Build() => Build(Environment.GetEnvironmentVariable);

    /// <summary>The client, reading what the builder wasn't given from <paramref name="environment"/>.</summary>
    internal FormylClient Build(Func<string, string?> environment)
    {
        string? key = _apiKey;
        if (key == null)
        {
            key = environment(FormylClient.ApiKeyVariable)?.Trim() ?? "";
            if (key.Length == 0)
            {
                throw new InvalidOperationException(
                    "formyl: " + FormylClient.ApiKeyVariable + " is not set; set it to a formyl API key, or give one with "
                    + "FormylClient.CreateBuilder().ApiKey(…)");
            }

            if (!CanBeAHeader(key))
            {
                throw new InvalidOperationException(
                    "formyl: " + FormylClient.ApiKeyVariable + " holds a character an HTTP header can't carry, such as a line break");
            }
        }

        string? url = _baseUrl;
        if (url == null)
        {
            string? raw = environment(FormylClient.ApiUrlVariable);
            url = string.IsNullOrWhiteSpace(raw)
                ? FormylClient.DefaultBaseUrl
                : ParseBaseUrl(raw) ?? throw new InvalidOperationException(BadUrl(FormylClient.ApiUrlVariable));
        }

        return new FormylClient(key, url, _httpClient);
    }

    /// <inheritdoc/>
    public override string ToString() =>
        "FormylClientBuilder { ApiKey = " + (_apiKey != null ? "[redacted]" : "(from " + FormylClient.ApiKeyVariable + ")")
        + ", BaseUrl = " + (_baseUrl ?? "(from " + FormylClient.ApiUrlVariable + ")")
        + ", HttpClient = " + (_httpClient != null ? "given" : "the client's own") + " }";

    /// <summary>Printable ASCII only: what an HTTP header can carry, with no line break to start another.</summary>
    private static bool CanBeAHeader(string value) => value.All(c => c >= 0x20 && c < 0x7f);

    private static string BadUrl(string from) =>
        "formyl: " + from + " is not an http or https URL with a host (such as " + FormylClient.DefaultBaseUrl
        + "), or it holds credentials, a query or a fragment";

    /// <summary>An http or https URL with a host and no credentials, query or fragment, without its trailing slash; or null.</summary>
    private static string? ParseBaseUrl(string? raw)
    {
        if (string.IsNullOrWhiteSpace(raw) || !Uri.TryCreate(raw.Trim(), UriKind.Absolute, out Uri? uri))
            return null;
        bool usable = (uri.Scheme == Uri.UriSchemeHttp || uri.Scheme == Uri.UriSchemeHttps)
            && uri.Host.Length > 0
            && uri.UserInfo.Length == 0
            && uri.Query.Length == 0
            && uri.Fragment.Length == 0
            && !raw.Contains(' ', StringComparison.Ordinal);
        return usable ? uri.GetLeftPart(UriPartial.Path).TrimEnd('/') : null;
    }

    /// <summary>What a debugger shows of a builder when expanded: what it was given, never the key.</summary>
    private sealed class BuilderDebugView
    {
        private readonly FormylClientBuilder _builder;

        public BuilderDebugView(FormylClientBuilder builder) => _builder = builder;

        public string ApiKey => _builder._apiKey != null ? "[redacted]" : "(from " + FormylClient.ApiKeyVariable + ")";

        public string BaseUrl => _builder._baseUrl ?? "(from " + FormylClient.ApiUrlVariable + ")";

        public bool HttpClientGiven => _builder._httpClient != null;
    }
}
