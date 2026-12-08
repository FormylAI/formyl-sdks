using System;
using System.IO;
using System.Linq;
using System.Net.Http;
using System.Text.Json;
using System.Threading.Tasks;
using Formyl.Api;
using Formyl.Client;
using Formyl.Model;
using Microsoft.Extensions.Logging.Abstractions;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// The generated client works without FormylClient: its own JsonSerializerOptionsProvider reads every answer (ScoreValue
/// included), and a DefaultApi made from its own parts calls the API. And every generated file turns its warnings off,
/// so a new compiler or analyzer can't fail the build on code no one edits (templates/partial_header.mustache).
/// </summary>
public class GeneratedLayerTests
{
    [Fact]
    public void The_generated_options_read_every_kind_of_score_value()
    {
        JsonSerializerOptions json = new JsonSerializerOptionsProvider().Options;
        foreach ((string value, string? want) in new[]
        {
            ("0.5", "number 0.5"), ("1", "number 1"), ("1e30", "number 1E+30"), ("\"good\"", "string good"), ("\"0.5\"", "string 0.5"),
            ("true", "bool True"), ("null", null),
        })
        {
            Score score = JsonSerializer.Deserialize<Score>(DecodeTests.Score.Replace("VALUE", value, StringComparison.Ordinal), json)!;
            Assert.Equal(want, DecodeTests.Describe(score.Value));
        }
    }

    [Fact]
    public async Task A_bare_default_api_reads_scores_from_the_wire()
    {
        string body = "{\"scores\":[" + DecodeTests.Score.Replace("VALUE", "0.5", StringComparison.Ordinal) + "],\"nextCursor\":null}";
        using FakeApi api = FakeApi.Answering(200, body);
        using HttpClient http = new() { BaseAddress = new Uri(api.Url) };
        RateLimitProvider<BearerToken> tokens = new(new TokenContainer<BearerToken>(new[] { new BearerToken(FakeApi.TestKey) }));
        DefaultApi bare = new(NullLogger<DefaultApi>.Instance, http, new JsonSerializerOptionsProvider(), new DefaultApiEvents(), tokens);
        IListScoresApiResponse response = await bare.ListScoresAsync(Guid.Parse("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"));
        Assert.True(response.TryOk(out ListScores200Response? scores));
        Assert.Equal("number 0.5", DecodeTests.Describe(scores.Scores[0].Value));
        Assert.Equal("Bearer " + FakeApi.TestKey, api.Last.Header("authorization"));
    }

    [Fact]
    public void Every_generated_file_turns_its_warnings_off()
    {
        string[] files = Directory.GetFiles(Path.Combine(FakeApi.SdkDirectory(), "generated"), "*.cs", SearchOption.AllDirectories);
        Assert.True(files.Length > 100, "generated files found: " + files.Length);
        foreach (string file in files)
        {
            // The pragma comes before any code: only comments and blank lines above it.
            string[] before = File.ReadLines(file).TakeWhile(line => line != "#pragma warning disable").ToArray();
            Assert.True(before.Length < File.ReadLines(file).Count(), file + " has no `#pragma warning disable`");
            Assert.All(before, line => Assert.Matches(@"^\s*(//.*|/\*.*|\*.*|)$", line));
        }
    }
}
