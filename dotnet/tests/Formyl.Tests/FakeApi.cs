using System;
using System.Collections.Generic;
using System.Globalization;
using System.IO;
using System.Linq;
using System.Net;
using System.Net.Sockets;
using System.Text;
using System.Threading.Tasks;

namespace Formyl.Tests;

/// <summary>A request the fake API got: its method, path with its query, headers (names lower-cased) and body.</summary>
internal sealed record Request(string Method, string Path, IReadOnlyDictionary<string, string> Headers, byte[] Body)
{
    public string? Header(string name) => Headers.TryGetValue(name.ToLowerInvariant(), out string? value) ? value : null;

    public string BodyText => Encoding.UTF8.GetString(Body);
}

/// <summary>A fake API on 127.0.0.1: it records each request and answers every one alike.</summary>
internal sealed class FakeApi : IDisposable
{
    /// <summary>A stand-in for a key, deliberately not shaped like formyl's (so no scan takes it for one).</summary>
    public const string TestKey = "test-not-a-key-0123456789abcdef";

    /// <summary>getMe's answer, as the API gives it.</summary>
    public const string Me =
        "{\"workspace\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"publicId\":\"w1\",\"name\":\"fixture\","
        + "\"plan\":\"free\"},\"role\":\"member\",\"userId\":null}";

    private readonly HttpListener _listener;
    private readonly List<Request> _requests = new();
    private readonly int _status;
    private readonly byte[] _body;
    private readonly string _contentType;
    private readonly string? _location;
    private readonly Task _serving;

    private FakeApi(int status, byte[] body, string contentType, string? location)
    {
        _status = status;
        _body = body;
        _contentType = contentType;
        _location = location;
        (_listener, Url) = Listen();
        _serving = Task.Run(ServeAsync);
    }

    /// <summary>The fake API's base URL, with no trailing slash.</summary>
    public string Url { get; }

    /// <summary>One that answers getMe.</summary>
    public static FakeApi Start() => Answering(200, Me);

    /// <summary>One that answers this status with this JSON body.</summary>
    public static FakeApi Answering(int status, string body) =>
        new(status, Encoding.UTF8.GetBytes(body), "application/json", null);

    /// <summary>One that answers this status with these bytes, and this Content-Type.</summary>
    public static FakeApi AnsweringBytes(int status, byte[] body, string contentType) => new(status, body, contentType, null);

    /// <summary>One that answers 307 to this URL.</summary>
    public static FakeApi Redirecting(string to) => new(307, Array.Empty<byte>(), "application/json", to);

    public IReadOnlyList<Request> Requests
    {
        get
        {
            lock (_requests)
            {
                return _requests.ToList();
            }
        }
    }

    /// <summary>The last request it got.</summary>
    public Request Last => Requests.Count > 0 ? Requests[^1] : throw new InvalidOperationException("the fake API got no request");

    public void Dispose()
    {
        _listener.Stop();
        _listener.Close();
        try
        {
            _serving.Wait(TimeSpan.FromSeconds(5));
        }
        catch (AggregateException)
        {
            // The listener stopped mid-request: nothing to answer.
        }
    }

    /// <summary>The SDK's version, as VERSION holds it.</summary>
    public static string SdkVersion() => File.ReadAllText(Path.Combine(SdkDirectory(), "VERSION")).Trim();

    /// <summary>sdks/dotnet (the SDK's directory), found above the test's build directory.</summary>
    public static string SdkDirectory()
    {
        for (DirectoryInfo? dir = new(AppContext.BaseDirectory); dir != null; dir = dir.Parent)
        {
            if (File.Exists(Path.Combine(dir.FullName, "VERSION")) && File.Exists(Path.Combine(dir.FullName, "src", "Formyl", "Formyl.csproj")))
                return dir.FullName;
        }

        throw new InvalidOperationException("sdks/dotnet not found above " + AppContext.BaseDirectory);
    }

    private static (HttpListener, string) Listen()
    {
        for (int attempt = 0; ; attempt++)
        {
            TcpListener probe = new(IPAddress.Loopback, 0);
            probe.Start();
            int port = ((IPEndPoint)probe.LocalEndpoint).Port;
            probe.Stop();
            string url = "http://127.0.0.1:" + port.ToString(CultureInfo.InvariantCulture);
            HttpListener listener = new();
            listener.Prefixes.Add(url + "/");
            try
            {
                listener.Start();
                return (listener, url);
            }
            catch (HttpListenerException) when (attempt < 10)
            {
                listener.Close();
            }
        }
    }

    private async Task ServeAsync()
    {
        while (_listener.IsListening)
        {
            HttpListenerContext context;
            try
            {
                context = await _listener.GetContextAsync().ConfigureAwait(false);
            }
            catch (Exception e) when (e is HttpListenerException or ObjectDisposedException or InvalidOperationException)
            {
                return;
            }

            Dictionary<string, string> headers = new();
            foreach (string? name in context.Request.Headers.AllKeys)
            {
                if (name != null)
                    headers[name.ToLowerInvariant()] = context.Request.Headers[name] ?? "";
            }

            using MemoryStream body = new();
            await context.Request.InputStream.CopyToAsync(body).ConfigureAwait(false);
            lock (_requests)
            {
                _requests.Add(new Request(context.Request.HttpMethod, context.Request.RawUrl ?? "", headers, body.ToArray()));
            }

            context.Response.StatusCode = _status;
            context.Response.ContentType = _contentType;
            if (_location != null)
                context.Response.RedirectLocation = _location;
            context.Response.ContentLength64 = _body.Length;
            if (_body.Length > 0)
                await context.Response.OutputStream.WriteAsync(_body).ConfigureAwait(false);
            context.Response.Close();
        }
    }
}
