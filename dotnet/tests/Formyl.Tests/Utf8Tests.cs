using System;
using System.Text;
using System.Threading.Tasks;
using Formyl.Api;
using Formyl.Model;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// Every answer is decoded as UTF-8, whatever charset its Content-Type names (templates/libraries/generichost/
/// api.mustache). .NET's own default, HttpContent.ReadAsStringAsync, decodes by that charset: an answer a proxy labels
/// ISO-8859-1, or any other, would be garbled; the platform's locale plays no part in either.
/// </summary>
public class Utf8Tests
{
    private const string Text = "Café — 日本 ’";

    private static string MeNamed(string name) => FakeApi.Me.Replace("\"fixture\"", "\"" + name + "\"", StringComparison.Ordinal);

    [Theory]
    [InlineData("application/json")]
    [InlineData("application/json; charset=utf-8")]
    [InlineData("application/json; charset=iso-8859-1")]
    [InlineData("application/json; charset=us-ascii")]
    public async Task An_answer_reads_as_utf8_whatever_charset_it_names(string contentType)
    {
        using FakeApi api = FakeApi.AnsweringBytes(200, Encoding.UTF8.GetBytes(MeNamed(Text)), contentType);
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();
        IGetMeApiResponse response = await formyl.GetMeAsync();
        Assert.True(response.TryOk(out Me? me));
        Assert.Equal(Text, me.Workspace.Name);
        Assert.Contains(Text, response.RawContent, StringComparison.Ordinal);
    }

    [Fact]
    public async Task An_errors_body_reads_as_utf8_too()
    {
        using FakeApi api = FakeApi.AnsweringBytes(404, Encoding.UTF8.GetBytes("{\"error\":\"" + Text + "\"}"), "application/json; charset=iso-8859-1");
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();
        IGetDatasetApiResponse response = await formyl.GetDatasetAsync(Guid.Parse("00000000-0000-4000-8000-000000000000"));
        Assert.Equal(Text, response.NotFound()!.Error);
    }

    /// <summary>A request's body is UTF-8 JSON (application/json, which has no charset parameter: RFC 8259).</summary>
    [Fact]
    public async Task A_requests_body_is_sent_as_utf8()
    {
        using FakeApi api = FakeApi.Answering(400, "{\"error\":\"invalid_body\"}");
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();
        await formyl.CreateDatasetAsync(new CreateDatasetRequest(Text));
        Request r = api.Last;
        string sent = new UTF8Encoding(false, true).GetString(r.Body);
        using System.Text.Json.JsonDocument doc = System.Text.Json.JsonDocument.Parse(sent);
        Assert.Equal(Text, doc.RootElement.GetProperty("name").GetString());
        Assert.StartsWith("application/json", r.Header("content-type"), StringComparison.Ordinal);
    }
}
