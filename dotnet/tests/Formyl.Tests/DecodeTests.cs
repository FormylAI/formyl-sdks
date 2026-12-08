using System;
using System.Text.Json;
using System.Threading.Tasks;
using Formyl.Api;
using Formyl.Client;
using Formyl.Model;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// The generated models read the API's answers as they are and as they will be: nulls in both of the 3.0 input's
/// nullable forms, integers past 32 bits, and fields and enum values added by later minor versions of the API. Each is
/// read with the options every operation reads its answer with (JsonSerializerOptionsProvider's, which FormylClient
/// uses), and the last through an operation, from the wire.
/// </summary>
public class DecodeTests
{
    private static readonly JsonSerializerOptions Json = JsonSerializerOptionsProvider.CreateDefaultOptions();

    internal const string Score =
        "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"outputId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
        + "\"caseKey\":\"c1\",\"trial\":1,\"scorerId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\","
        + "\"scorer\":\"length\",\"judgeTrial\":0,\"value\":VALUE,\"reason\":null,\"error\":null,"
        + "\"source\":\"upload\",\"tokens\":null,\"costMicros\":null,\"createdAt\":\"2026-01-01T00:00:00Z\"}";

    private const string TrialScore = "{\"judgeTrial\":0,\"value\":VALUE,\"reason\":null,\"error\":null}";

    private const string Run =
        "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"projectId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
        + "\"name\":\"nightly\",\"dataset\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\",\"name\":\"d\","
        + "\"version\":2,\"addedInALaterMinor\":\"x\"},\"trials\":1,\"scorers\":[],\"metadata\":{},"
        + "\"git\":{\"commit\":null,\"branch\":null},\"source\":\"SOURCE\",\"status\":\"STATUS\","
        + "\"startedAt\":\"2026-01-01T00:00:00Z\",\"finishedAt\":null,\"promptVersionId\":null,"
        + "\"addedInALaterMinor\":{\"status\":\"finished\",\"name\":\"not the run's\",\"list\":[{\"id\":1},[2]]}}";

    /// <summary>
    /// ScoreValue is a scalar oneOf (number, boolean or label) that a score may hold as null; the 3.0 copy of the spec
    /// gives it as allOf + nullable, at two sites. Each reads null as null, and each of the three kinds of value as
    /// itself.
    /// </summary>
    [Theory]
    [InlineData("null", null)]
    [InlineData("0.5", "number 0.5")]
    [InlineData("1", "number 1")]
    [InlineData("1765000000000000", "number 1765000000000000")]
    [InlineData("1e30", "number 1E+30")]
    [InlineData("1e-30", "number 1E-30")]
    [InlineData("-2.5e-300", "number -2.5E-300")]
    [InlineData("\"good\"", "string good")]
    [InlineData("\"0.5\"", "string 0.5")]
    [InlineData("true", "bool True")]
    [InlineData("false", "bool False")]
    public void A_score_value_of_null_a_number_a_string_or_a_boolean_decodes_at_both_sites(string json, string? want)
    {
        Score score = JsonSerializer.Deserialize<Score>(Score.Replace("VALUE", json, StringComparison.Ordinal), Json)!;
        Assert.Equal(want, Describe(score.Value));
        CaseSideTrialsInnerScoresInner trial =
            JsonSerializer.Deserialize<CaseSideTrialsInnerScoresInner>(TrialScore.Replace("VALUE", json, StringComparison.Ordinal), Json)!;
        Assert.Equal(want, Describe(trial.Value));
    }

    /// <summary>
    /// The API's numbers are JSON numbers as JavaScript reads them (doubles): one past decimal's range (about 7.9e28), or
    /// below its precision (1e-28), reads as itself, not as an error or a zero.
    /// </summary>
    [Fact]
    public void Numbers_past_decimals_range_or_precision_decode()
    {
        Rates rates = JsonSerializer.Deserialize<Rates>("{\"inputPerMTok\":1e30,\"outputPerMTok\":1e-30}", Json)!;
        Assert.Equal(1e30, rates.InputPerMTok);
        Assert.Equal(1e-30, rates.OutputPerMTok);
        Score score = JsonSerializer.Deserialize<Score>(Score.Replace("VALUE", "1e30", StringComparison.Ordinal), Json)!;
        Assert.Equal("number 1E+30", Describe(score.Value));
    }

    /// <summary>A score value is sent as the JSON value it holds.</summary>
    [Fact]
    public void A_score_value_is_written_as_its_value()
    {
        Assert.Equal("0.5", JsonSerializer.Serialize(new ScoreValue(0.5), Json));
        Assert.Equal("true", JsonSerializer.Serialize(new ScoreValue(true), Json));
        Assert.Equal("\"good\"", JsonSerializer.Serialize(new ScoreValue("good"), Json));
    }

    internal static string? Describe(ScoreValue? value) => value switch
    {
        null => null,
        { Double: double d } => "number " + d.ToString("R", System.Globalization.CultureInfo.InvariantCulture),
        { Bool: bool b } => "bool " + b,
        { String: string s } => "string " + s,
        _ => "empty",
    };

    /// <summary>Microseconds and micro-dollars outgrow 32 bits: every integer the spec gives no format is a long.</summary>
    [Fact]
    public void Integers_past_32_bits_decode()
    {
        ModelPrice price = JsonSerializer.Deserialize<ModelPrice>(
            "{\"provider\":\"anthropic\",\"model\":\"m\",\"calls\":3,\"unpricedCalls\":0,"
            + "\"lastSeenUs\":1765000000000000,\"source\":\"builtin\",\"price\":null,\"upcoming\":[]}", Json)!;
        Assert.Equal(1_765_000_000_000_000L, price.LastSeenUs);
        Assert.Null(price.Price);
        // A 40-minute call, and 3,000 dollars, in micro-units.
        ModelTotals totals = JsonSerializer.Deserialize<ModelTotals>(
            "{\"calls\":100,\"costMicros\":3000000000,\"unpriced\":0,\"durationUs\":2400000000}", Json)!;
        Assert.Equal(2_400_000_000L, totals.DurationUs);
        Assert.Equal(3_000_000_000L, totals.CostMicros);
    }

    /// <summary>A nullable field the API answers as null reads as null, an optional one answered null as set and null.</summary>
    [Fact]
    public void Nulls_in_optional_and_required_fields_decode()
    {
        ApiKey key = JsonSerializer.Deserialize<ApiKey>(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"name\":\"k\",\"prefix\":\"p\",\"scopes\":[\"read\"],"
            + "\"projectId\":null,\"createdBy\":null,\"createdByRole\":null,\"createdAt\":\"2026-01-01T00:00:00Z\","
            + "\"lastUsedAt\":null,\"revokedAt\":null}", Json)!;
        Assert.Null(key.LastUsedAt);
        Assert.Null(key.ProjectId);
        Assert.Null(key.RevokedAt);
        Assert.Null(key.CreatedByRole);
        Assert.Contains("\"createdByRole\":null", JsonSerializer.Serialize(key, Json), StringComparison.Ordinal);
    }

    /// <summary>
    /// An optional field answered as null is told apart from one left out: its Option's IsSet, public so a caller can read
    /// it (templates/libraries/generichost/Option.mustache).
    /// </summary>
    [Fact]
    public void An_optional_field_answered_null_is_told_from_one_left_out()
    {
        Assert.True(typeof(Option<int>).GetProperty("IsSet")?.GetMethod?.IsPublic, "Option<T>.IsSet isn't public");
        const string key =
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"name\":\"k\",\"prefix\":\"p\",\"scopes\":[\"read\"],"
            + "\"projectId\":null,\"createdBy\":null,ROLE\"createdAt\":\"2026-01-01T00:00:00Z\",\"lastUsedAt\":null,\"revokedAt\":null}";
        ApiKey answeredNull = JsonSerializer.Deserialize<ApiKey>(key.Replace("ROLE", "\"createdByRole\":null,", StringComparison.Ordinal), Json)!;
        Assert.True(answeredNull.CreatedByRoleOption.IsSet);
        Assert.Null(answeredNull.CreatedByRole);
        ApiKey leftOut = JsonSerializer.Deserialize<ApiKey>(key.Replace("ROLE", "", StringComparison.Ordinal), Json)!;
        Assert.False(leftOut.CreatedByRoleOption.IsSet);
        Assert.DoesNotContain("createdByRole", JsonSerializer.Serialize(leftOut, Json), StringComparison.Ordinal);
    }

    /// <summary>
    /// The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
    /// answers. A field this SDK doesn't know is skipped (its value whole, whatever it holds), and an enum value it
    /// doesn't list reads as the enum's UnknownDefaultOpenApi (generator.yaml: enumUnknownDefaultCase), in a field, a
    /// nullable field and a list.
    /// </summary>
    [Fact]
    public void Answers_from_a_later_minor_version_decode()
    {
        Run run = JsonSerializer.Deserialize<Run>(
            Run.Replace("SOURCE", "from_a_later_minor", StringComparison.Ordinal).Replace("STATUS", "paused_in_a_later_minor", StringComparison.Ordinal), Json)!;
        Assert.Equal(Guid.Parse("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"), run.Id);
        Assert.Equal("nightly", run.Name);
        Assert.Equal(2L, run.Dataset.VarVersion);
        Assert.Equal(1L, run.Trials);
        Assert.Null(run.FinishedAt);
        Assert.Null(run.PromptVersionId);
        Assert.Equal(RunStatus.UnknownDefaultOpenApi, run.Status);
        Assert.Equal(RunSource.UnknownDefaultOpenApi, run.Source);
        Assert.Equal(RunStatus.UnknownDefaultOpenApi, JsonSerializer.Deserialize<RunStatus>("\"paused_in_a_later_minor\"", Json));
        Assert.Equal(RunStatus.Finished, JsonSerializer.Deserialize<RunStatus>("\"finished\"", Json));

        Me me = JsonSerializer.Deserialize<Me>(
            "{\"workspace\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"publicId\":\"w1\",\"name\":\"n\","
            + "\"plan\":\"free\",\"addedInALaterMinor\":true},\"role\":\"member\",\"userId\":null}", Json)!;
        Assert.Equal("n", me.Workspace.Name);

        // A nullable enum's new value isn't read as null, which the API's null means; a list's new value isn't refused.
        ApiKey key = JsonSerializer.Deserialize<ApiKey>(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"name\":\"k\",\"prefix\":\"p\",\"scopes\":[\"read\","
            + "\"a_later_scope\"],\"projectId\":null,\"createdBy\":null,\"createdByRole\":\"auditor\","
            + "\"createdAt\":\"2026-01-01T00:00:00Z\",\"lastUsedAt\":null,\"revokedAt\":null}", Json)!;
        Assert.Equal(ApiKey.CreatedByRoleEnum.UnknownDefaultOpenApi, key.CreatedByRole);
        Assert.Equal(new[] { Scope.Read, Scope.UnknownDefaultOpenApi }, key.Scopes);

        // Schemas the spec closes against unknown request fields are open in the SDK's input too (downlevel drops
        // additionalProperties: false): a prompt's model gaining a setting, a message a hint, a price's rates a kind.
        PromptVersion version = JsonSerializer.Deserialize<PromptVersion>(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"promptId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
            + "\"name\":\"support\",\"version\":3,\"kind\":\"chat\",\"messages\":[{\"role\":\"user\","
            + "\"content\":\"hi\",\"cacheHint\":\"later\"}],\"variables\":[],\"model\":{\"provider\":\"anthropic\","
            + "\"model\":\"m\",\"temperature\":0.2,\"reasoningEffort\":\"high\"},\"note\":null,"
            + "\"authorMemberId\":null,\"authorKeyId\":null,\"createdAt\":\"2026-01-01T00:00:00Z\"}", Json)!;
        Assert.Equal("m", version.Model.Model);
        Assert.Equal(0.2, version.Model.Temperature);
        Assert.Equal(3L, version.VarVersion);
        Assert.Equal("hi", version.Messages![0].Content);

        Rates rates = JsonSerializer.Deserialize<Rates>("{\"inputPerMTok\":3,\"outputPerMTok\":15,\"audioInputPerMTok\":40}", Json)!;
        Assert.Equal(3.0, rates.InputPerMTok);
        Assert.Equal(15.0, rates.OutputPerMTok);
    }

    /// <summary>The same, through an operation: getRun reads a grown answer from the wire.</summary>
    [Fact]
    public async Task An_operation_reads_a_grown_answer()
    {
        string body = Run.Replace("SOURCE", "sdk", StringComparison.Ordinal).Replace("STATUS", "queued_in_a_later_minor", StringComparison.Ordinal)
            .Replace("\"promptVersionId\":null", "\"promptVersionId\":null,\"outputs\":{\"total\":3,\"completed\":3,\"errors\":1,\"later\":0}", StringComparison.Ordinal);
        using FakeApi api = FakeApi.Answering(200, body);
        using FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url).Build();
        IGetRunApiResponse response = await formyl.GetRunAsync(Guid.Parse("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"));
        Assert.True(response.TryOk(out RunDetail? run));
        Assert.Equal(RunStatus.UnknownDefaultOpenApi, run.Status);
        Assert.Equal(RunSource.Sdk, run.Source);
        Assert.Null(run.PromptVersionId);
        Assert.Equal(1L, run.Outputs.Errors);
    }
}
