using System;
using System.Collections.Generic;
using System.Diagnostics;
using System.IO;
using System.Linq;
using System.Net;
using System.Net.Http;
using System.Reflection;
using System.Text.RegularExpressions;
using System.Threading.Tasks;
using Formyl.Api;
using Formyl.Model;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// The client made with FormylClient.CreateBuilder(), against a fake API. Every test gives the key and the base URL in
/// code, so the shell's FORMYL_ variables don't matter here (FromEnvironmentTests covers reading them).
/// </summary>
public class FormylClientTests
{
    private static FormylClient Client(FakeApi api) =>
        FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();

    [Fact]
    public async Task A_call_sends_the_bearer_and_the_user_agent_to_the_base_url()
    {
        using FakeApi api = FakeApi.Start();
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url + "/").Build();
        IGetMeApiResponse response = await formyl.GetMeAsync();
        Assert.True(response.TryOk(out Me? me));
        Assert.Equal(Role.Member, me.Role);
        Assert.Equal("fixture", me.Workspace.Name);
        Request r = api.Last;
        Assert.Equal("GET", r.Method);
        Assert.Equal("/v1/me", r.Path);
        Assert.True(r.Header("authorization") == "Bearer " + FakeApi.TestKey, "Authorization isn't `Bearer <key>`");
        Assert.Equal("formyl-dotnet/" + FakeApi.SdkVersion(), r.Header("user-agent"));
        Assert.Equal(api.Url, formyl.BaseUrl);
    }

    [Fact]
    public async Task A_base_url_with_a_path_keeps_it()
    {
        using FakeApi api = FakeApi.Start();
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url + "/behind/a/proxy/").Build();
        await formyl.GetMeAsync();
        Assert.Equal("/behind/a/proxy/v1/me", api.Last.Path);
    }

    /// <summary>
    /// The caller's HttpClient sends the requests, through its own handlers, and isn't changed: its BaseAddress and
    /// default headers are as the caller left them, and disposing the SDK's client leaves it usable.
    /// </summary>
    [Fact]
    public async Task The_http_client_given_sends_the_requests_and_is_not_changed()
    {
        using FakeApi api = FakeApi.Start();
        Recording recording = new(new HttpClientHandler());
        using HttpClient http = new(recording);
        http.DefaultRequestHeaders.Add("X-Caller", "kept");
        using (FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).HttpClient(http).Build())
        {
            await formyl.GetMeAsync();
        }

        Assert.Equal(1, recording.Sent);
        Request r = api.Last;
        Assert.True(r.Header("authorization") == "Bearer " + FakeApi.TestKey, "Authorization isn't `Bearer <key>`");
        Assert.Equal("formyl-dotnet/" + FakeApi.SdkVersion(), r.Header("user-agent"));
        Assert.Equal("kept", r.Header("x-caller"));
        Assert.Null(http.BaseAddress);
        Assert.False(http.DefaultRequestHeaders.Contains("Authorization"));
        Assert.Empty(http.DefaultRequestHeaders.UserAgent);
        using HttpResponseMessage after = await http.GetAsync(new Uri(api.Url + "/v1/me"));
        Assert.Equal(HttpStatusCode.OK, after.StatusCode);
    }

    /// <summary>A redirect isn't followed by the SDK's own client: the key goes to the API's address only.</summary>
    [Fact]
    public async Task A_redirect_is_the_answer_not_followed()
    {
        using FakeApi other = FakeApi.Start();
        using FakeApi api = FakeApi.Redirecting(other.Url + "/v1/me");
        using FormylClient formyl = Client(api);
        IGetMeApiResponse response = await formyl.GetMeAsync();
        Assert.Equal(HttpStatusCode.TemporaryRedirect, response.StatusCode);
        Assert.NotNull(api.Last.Header("authorization"));
        Assert.Empty(other.Requests);
    }

    /// <summary>
    /// A caller's HttpClient that follows redirects follows them, as the caller chose, but .NET drops Authorization
    /// when it does: the other address never gets the key.
    /// </summary>
    [Fact]
    public async Task A_callers_client_that_follows_a_redirect_does_not_send_the_key_on()
    {
        using FakeApi other = FakeApi.Start();
        using FakeApi api = FakeApi.Redirecting(other.Url + "/v1/me");
        using HttpClient following = new(new HttpClientHandler { AllowAutoRedirect = true });
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).HttpClient(following).Build();
        IGetMeApiResponse response = await formyl.GetMeAsync();
        Assert.True(response.IsOk);
        Assert.NotNull(api.Last.Header("authorization"));
        Assert.Null(other.Last.Header("authorization"));
    }

    [Theory]
    [InlineData("")]
    [InlineData("  ")]
    [InlineData(null)]
    public void A_blank_api_key_fails_naming_it(string? blank)
    {
        ArgumentException e = Assert.ThrowsAny<ArgumentException>(() => FormylClient.CreateBuilder().ApiKey(blank!));
        Assert.Contains("ApiKey", e.Message, StringComparison.Ordinal);
        Assert.Contains("FORMYL_API_KEY", e.Message, StringComparison.Ordinal);
    }

    [Fact]
    public void A_key_an_http_header_cannot_carry_fails_without_showing_it()
    {
        ArgumentException e = Assert.Throws<ArgumentException>(() => FormylClient.CreateBuilder().ApiKey("test-not-a-key\nsecond-line"));
        Assert.Contains("ApiKey", e.Message, StringComparison.Ordinal);
        Assert.DoesNotContain("second-line", e.Message, StringComparison.Ordinal);
    }

    [Theory]
    [InlineData("api.formyl.ai")]
    [InlineData("ftp://api.formyl.ai")]
    [InlineData("https://")]
    [InlineData("http://exa mple.com")]
    [InlineData("https://api.formyl.ai?x=1")]
    [InlineData("https://api.formyl.ai#top")]
    [InlineData("")]
    [InlineData(" ")]
    [InlineData(null)]
    public void A_base_url_that_is_no_http_url_fails_naming_it(string? bad)
    {
        ArgumentException e = Assert.ThrowsAny<ArgumentException>(() => FormylClient.CreateBuilder().BaseUrl(bad!));
        Assert.Contains("BaseUrl", e.Message, StringComparison.Ordinal);
    }

    /// <summary>The URL isn't repeated: one with a password or a token in it would land in a log.</summary>
    [Fact]
    public void A_base_url_with_credentials_fails_without_showing_them()
    {
        // Put together here, so no literal in the file looks like an email address.
        string withCredentials = "https://someone:hunter2-secret" + '@' + "api.formyl.ai";
        ArgumentException e = Assert.Throws<ArgumentException>(() => FormylClient.CreateBuilder().BaseUrl(withCredentials));
        Assert.Contains("BaseUrl", e.Message, StringComparison.Ordinal);
        Assert.DoesNotContain("hunter2", e.Message, StringComparison.Ordinal);
    }

    [Fact]
    public void The_key_never_appears_in_the_clients_printed_or_debugger_forms()
    {
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl("https://api.formyl.ai").Build();
        FormylClientBuilder builder = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey);
        List<string> forms = new()
        {
            formyl.ToString(),
            builder.ToString(),
            formyl.BearerTokenProvider.ToString() ?? "",
        };
        foreach (object o in new object[] { formyl, builder, formyl.BearerTokenProvider })
        {
            forms.Add(DebuggerDisplayOf(o));
            forms.AddRange(DebugViewOf(o));
        }

        foreach (string form in forms)
            Assert.False(form.Contains(FakeApi.TestKey[5..], StringComparison.Ordinal), "a printed form holds the key: " + form);
        Assert.Contains("https://api.formyl.ai", formyl.ToString(), StringComparison.Ordinal);
        Assert.Contains("redacted", formyl.ToString(), StringComparison.Ordinal);
        Assert.Contains("redacted", builder.ToString(), StringComparison.Ordinal);
        Assert.Contains("redacted", DebuggerDisplayOf(formyl), StringComparison.Ordinal);
    }

    [Fact]
    public void The_default_base_url_is_formyls_api()
    {
        Assert.Equal("https://api.formyl.ai", FormylClient.DefaultBaseUrl);
    }

    /// <summary>VERSION, the project's Version, generator.yaml's packageVersion and FormylClient.Version are one.</summary>
    [Fact]
    public void The_sdks_version_is_one_everywhere()
    {
        string version = FakeApi.SdkVersion();
        Assert.Equal(FormylClient.Version, version);
        string csproj = File.ReadAllText(Path.Combine(FakeApi.SdkDirectory(), "src", "Formyl", "Formyl.csproj"));
        Assert.Equal(version, Regex.Match(csproj, "<Version>([^<]+)</Version>").Groups[1].Value);
        // generator.yaml generates the client in formyl's repository; a copy of the SDK without it builds all the same.
        string generator = Path.Combine(FakeApi.SdkDirectory(), "generator.yaml");
        if (File.Exists(generator))
            Assert.Contains("packageVersion: " + version + "\n", File.ReadAllText(generator), StringComparison.Ordinal);
    }

    /// <summary>searchTraces has 13 optional parameters: only those given are sent.</summary>
    [Fact]
    public async Task Only_the_optional_parameters_given_are_sent()
    {
        using FakeApi api = FakeApi.Answering(400, "{\"error\":\"project_required\"}");
        using FormylClient formyl = Client(api);
        ISearchTracesApiResponse response = await formyl.SearchTracesAsync(project: "support", limit: 5);
        Assert.True(response.IsBadRequest);
        Assert.Equal("/v1/traces?project=support&limit=5", api.Last.Path);
    }

    [Fact]
    public async Task Disposing_the_client_disposes_its_own_http_client_only()
    {
        using FakeApi api = FakeApi.Start();
        FormylClient own = Client(api);
        own.Dispose();
        await Assert.ThrowsAsync<ObjectDisposedException>(() => own.GetMeAsync());

        using HttpClient http = new();
        FormylClient given = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).HttpClient(http).Build();
        given.Dispose();
        using HttpResponseMessage after = await http.GetAsync(new Uri(api.Url + "/v1/me"));
        Assert.Equal(HttpStatusCode.OK, after.StatusCode);
    }

    /// <summary>The string a debugger shows for the object: its DebuggerDisplay, which names a member of it.</summary>
    internal static string DebuggerDisplayOf(object o)
    {
        DebuggerDisplayAttribute? display = o.GetType().GetCustomAttribute<DebuggerDisplayAttribute>();
        Assert.True(display != null, o.GetType().Name + " has no DebuggerDisplay");
        Match member = Regex.Match(display.Value, @"^\{(\w+)(\(\))?(,nq)?\}$");
        Assert.True(member.Success, o.GetType().Name + "'s DebuggerDisplay names no single member: " + display.Value);
        string name = member.Groups[1].Value;
        const BindingFlags any = BindingFlags.Instance | BindingFlags.Public | BindingFlags.NonPublic;
        object? value = member.Groups[2].Success
            ? o.GetType().GetMethod(name, any, Type.EmptyTypes)!.Invoke(o, null)
            : o.GetType().GetProperty(name, any)!.GetValue(o);
        return value?.ToString() ?? "";
    }

    /// <summary>What a debugger shows when the object is expanded: its DebuggerTypeProxy's members.</summary>
    internal static IEnumerable<string> DebugViewOf(object o)
    {
        DebuggerTypeProxyAttribute? proxy = o.GetType().GetCustomAttribute<DebuggerTypeProxyAttribute>();
        Assert.True(proxy != null, o.GetType().Name + " has no DebuggerTypeProxy, so a debugger shows its fields");
        Type type = o.GetType().Assembly.GetType(proxy.ProxyTypeName.Split(',')[0])
            ?? Type.GetType(proxy.ProxyTypeName)
            ?? throw new InvalidOperationException("no proxy type " + proxy.ProxyTypeName);
        object view = Activator.CreateInstance(type, BindingFlags.Instance | BindingFlags.Public | BindingFlags.NonPublic, null, new[] { o }, null)!;
        return type.GetProperties(BindingFlags.Instance | BindingFlags.Public)
            .Select(p => p.Name + "=" + p.GetValue(view))
            .Concat(type.GetFields(BindingFlags.Instance | BindingFlags.Public).Select(f => f.Name + "=" + f.GetValue(view)))
            .ToList();
    }

    /// <summary>A caller's handler, counting what it sends.</summary>
    private sealed class Recording : DelegatingHandler
    {
        public Recording(HttpMessageHandler inner) : base(inner)
        {
        }

        public int Sent { get; private set; }

        protected override Task<HttpResponseMessage> SendAsync(HttpRequestMessage request, System.Threading.CancellationToken cancellationToken)
        {
            Sent++;
            return base.SendAsync(request, cancellationToken);
        }
    }
}
