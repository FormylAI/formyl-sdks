using System;
using System.Collections.Generic;
using System.Net;
using System.Text.Json;
using System.Threading.Tasks;
using Formyl.Api;
using Formyl.Client;
using Formyl.Model;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// An answer is read by its HTTP status, never by its body's shape: each operation's response says which status came
/// (StatusCode, Is&lt;Status&gt;), and reads the body as the type the API documents for that status (&lt;Status&gt;()).
/// </summary>
public class ErrorsTests
{
    private static readonly Guid Unknown = Guid.Parse("00000000-0000-4000-8000-000000000000");

    private static readonly string[] SentFields = { "dataset", "name", "source", "version" };

    private static FormylClient Client(FakeApi api) => FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();

    private static CreateRunRequest ARun() => new(Unknown.ToString(), 1, "r", NewRunSource.Sdk);

    [Fact]
    public async Task A_404_is_its_status_with_the_errors_code_in_its_body()
    {
        using FakeApi api = FakeApi.Answering(404, "{\"error\":\"not_found\"}");
        using FormylClient formyl = Client(api);
        IGetDatasetApiResponse response = await formyl.GetDatasetAsync(Unknown);
        Assert.Equal(HttpStatusCode.NotFound, response.StatusCode);
        Assert.True(response.IsNotFound);
        Assert.False(response.IsOk);
        Assert.Null(response.Ok());
        Assert.False(response.TryOk(out _));
        Assert.Equal("not_found", response.NotFound()!.Error);
    }

    [Fact]
    public async Task A_401_is_its_status()
    {
        using FakeApi api = FakeApi.Answering(401, "{\"error\":\"unauthorized\"}");
        using FormylClient formyl = Client(api);
        IGetMeApiResponse response = await formyl.GetMeAsync();
        Assert.Equal(HttpStatusCode.Unauthorized, response.StatusCode);
        Assert.True(response.IsUnauthorized);
        Assert.True(response.TryUnauthorized(out ErrorBody? body));
        Assert.Equal("unauthorized", body.Error);
    }

    /// <summary>createRun's 413 is a RunLimit, read from the body by the caller who matched on the status.</summary>
    [Fact]
    public async Task A_413_is_its_status_with_its_run_limit_in_its_body()
    {
        using FakeApi api = FakeApi.Answering(413, "{\"error\":\"metadata_too_large\",\"limit\":65536}");
        using FormylClient formyl = Client(api);
        ICreateRunApiResponse response = await formyl.CreateRunAsync(ARun());
        Assert.Equal(HttpStatusCode.RequestEntityTooLarge, response.StatusCode);
        Assert.True(response.IsContentTooLarge);
        RunLimit limit = response.ContentTooLarge()!;
        Assert.Equal(RunLimit.ErrorEnum.MetadataTooLarge, limit.Error);
        Assert.Equal(65536L, limit.Limit);
    }

    /// <summary>A body shaped as another status's type is still read as its own status says.</summary>
    [Fact]
    public async Task The_status_not_the_bodys_shape_decides()
    {
        using FakeApi api = FakeApi.Answering(404, "{\"error\":\"metadata_too_large\",\"limit\":65536}");
        using FormylClient formyl = Client(api);
        ICreateRunApiResponse response = await formyl.CreateRunAsync(ARun());
        Assert.True(response.IsNotFound);
        Assert.False(response.IsContentTooLarge);
        Assert.Null(response.ContentTooLarge());
        Assert.Equal("metadata_too_large", response.NotFound()!.Error);
    }

    /// <summary>A status the operation doesn't list, and a body of no documented shape, are still the status and the body.</summary>
    [Fact]
    public async Task Any_other_status_or_body_is_still_its_status()
    {
        using (FakeApi api = FakeApi.Answering(500, "{\"error\":\"internal\"}"))
        using (FormylClient formyl = Client(api))
        {
            IGetMeApiResponse response = await formyl.GetMeAsync();
            Assert.Equal(HttpStatusCode.InternalServerError, response.StatusCode);
            Assert.False(response.IsOk);
            Assert.Equal("{\"error\":\"internal\"}", response.RawContent);
        }

        using (FakeApi api = FakeApi.Answering(404, "<html>not json</html>"))
        using (FormylClient formyl = Client(api))
        {
            IGetDatasetApiResponse response = await formyl.GetDatasetAsync(Unknown);
            Assert.True(response.IsNotFound);
            Assert.Equal("<html>not json</html>", response.RawContent);
            Assert.False(response.TryNotFound(out _));
        }
    }

    /// <summary>A required parameter left null is refused before anything is sent.</summary>
    [Fact]
    public async Task A_required_parameter_left_out_is_refused_before_the_call()
    {
        using FakeApi api = FakeApi.Start();
        using FormylClient formyl = Client(api);
        ArgumentNullException e = await Assert.ThrowsAsync<ArgumentNullException>(() => formyl.GetPromptAsync(null!));
        Assert.Equal("name", e.ParamName);
        await Assert.ThrowsAsync<ArgumentNullException>(() => formyl.CreateRunAsync(null!));
        Assert.Empty(api.Requests);
    }

    /// <summary>
    /// A request's required fields are its constructor's parameters, so none can be forgotten; and a required enum given
    /// as its type's default (0, no value of the API's) is refused, never sent as a value the caller didn't choose.
    /// </summary>
    [Fact]
    public async Task A_required_field_is_never_given_a_default()
    {
        JsonSerializerOptions json = JsonSerializerOptionsProvider.CreateDefaultOptions();
        Assert.Throws<NotImplementedException>(() => JsonSerializer.Serialize(new FinishRunRequest(default), json));
        Assert.Throws<NotImplementedException>(
            () => JsonSerializer.Serialize(new CreateRunRequest(Unknown.ToString(), 1, "r", default), json));

        using FakeApi api = FakeApi.Start();
        using FormylClient formyl = Client(api);
        await Assert.ThrowsAsync<NotImplementedException>(() => formyl.FinishRunAsync(Unknown, new FinishRunRequest(default)));
        Assert.Empty(api.Requests);

        // An optional field left out isn't sent at all: the API applies its own default.
        Dictionary<string, JsonElement> sent = JsonSerializer.Deserialize<Dictionary<string, JsonElement>>(
            JsonSerializer.Serialize(new CreateRunRequest(Unknown.ToString(), 1, "r", NewRunSource.Sdk), json))!;
        Assert.Equal(SentFields, Sorted(sent.Keys));
    }

    private static List<string> Sorted(IEnumerable<string> keys)
    {
        List<string> list = new(keys);
        list.Sort(StringComparer.Ordinal);
        return list;
    }
}
