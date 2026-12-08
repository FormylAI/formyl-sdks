using System;
using System.Collections.Generic;
using System.Threading.Tasks;
using Formyl.Api;
using Xunit;

namespace Formyl.Tests;

/// <summary>The tests that set the process's FORMYL_ variables run alone, never beside a test reading them.</summary>
[CollectionDefinition("environment", DisableParallelization = true)]
public class EnvironmentVariables
{
}

/// <summary>
/// FormylClient.FromEnvironment(), reading FORMYL_API_KEY and FORMYL_API_URL: the builder's reading with an environment
/// given as a map, and FromEnvironment() itself with the process's variables set (and put back).
/// </summary>
[Collection("environment")]
public class FromEnvironmentTests
{
    private static Func<string, string?> Env(string? key, string? url)
    {
        Dictionary<string, string> vars = new();
        if (key != null)
            vars["FORMYL_API_KEY"] = key;
        if (url != null)
            vars["FORMYL_API_URL"] = url;
        return name => vars.TryGetValue(name, out string? value) ? value : null;
    }

    [Theory]
    [InlineData(null)]
    [InlineData("")]
    [InlineData("   ")]
    public void Without_a_key_it_fails_naming_the_variable(string? missing)
    {
        InvalidOperationException e = Assert.Throws<InvalidOperationException>(() => FormylClient.CreateBuilder().Build(Env(missing, null)));
        Assert.Contains("FORMYL_API_KEY", e.Message, StringComparison.Ordinal);
    }

    [Theory]
    [InlineData(null)]
    [InlineData("")]
    [InlineData("  ")]
    public void With_a_key_and_no_url_the_api_is_formyls(string? url)
    {
        using FormylClient formyl = FormylClient.CreateBuilder().Build(Env(FakeApi.TestKey, url));
        Assert.Equal("https://api.formyl.ai", formyl.BaseUrl);
    }

    [Theory]
    [InlineData("api.formyl.ai")]
    [InlineData("ftp://api.formyl.ai")]
    [InlineData("https://")]
    [InlineData("http://exa mple.com")]
    public void A_url_that_is_no_http_url_fails_naming_the_variable(string bad)
    {
        InvalidOperationException e = Assert.Throws<InvalidOperationException>(() => FormylClient.CreateBuilder().Build(Env(FakeApi.TestKey, bad)));
        Assert.Contains("FORMYL_API_URL", e.Message, StringComparison.Ordinal);
    }

    [Fact]
    public void A_key_an_http_header_cannot_carry_fails_naming_the_variable()
    {
        InvalidOperationException e = Assert.Throws<InvalidOperationException>(
            () => FormylClient.CreateBuilder().Build(Env("test-not-a-key\r\nX: y", null)));
        Assert.Contains("FORMYL_API_KEY", e.Message, StringComparison.Ordinal);
        Assert.DoesNotContain("X: y", e.Message, StringComparison.Ordinal);
    }

    [Fact]
    public async Task The_builders_values_win_over_the_environments_and_what_it_leaves_out_comes_from_it()
    {
        using FakeApi api = FakeApi.Start();
        using (FormylClient formyl = FormylClient.CreateBuilder().ApiKey(FakeApi.TestKey).BaseUrl(api.Url)
            .Build(Env("test-not-a-key-from-the-environment", "http://127.0.0.1:1")))
        {
            await formyl.GetMeAsync();
        }

        Assert.True(api.Last.Header("authorization") == "Bearer " + FakeApi.TestKey, "ApiKey didn't win");

        using (FormylClient formyl = FormylClient.CreateBuilder().Build(Env("test-not-a-key-from-the-environment", api.Url)))
        {
            await formyl.GetMeAsync();
        }

        Assert.True(api.Last.Header("authorization") == "Bearer test-not-a-key-from-the-environment", "the builder didn't read FORMYL_API_KEY");
    }

    /// <summary>FromEnvironment() reads the process's variables.</summary>
    [Fact]
    public async Task From_environment_reads_the_processs_variables()
    {
        string? key = Environment.GetEnvironmentVariable("FORMYL_API_KEY");
        string? url = Environment.GetEnvironmentVariable("FORMYL_API_URL");
        try
        {
            Environment.SetEnvironmentVariable("FORMYL_API_KEY", null);
            Environment.SetEnvironmentVariable("FORMYL_API_URL", null);
            InvalidOperationException e = Assert.Throws<InvalidOperationException>(FormylClient.FromEnvironment);
            Assert.Contains("FORMYL_API_KEY", e.Message, StringComparison.Ordinal);

            Environment.SetEnvironmentVariable("FORMYL_API_KEY", FakeApi.TestKey);
            using (FormylClient formyl = FormylClient.FromEnvironment())
                Assert.Equal("https://api.formyl.ai", formyl.BaseUrl);

            Environment.SetEnvironmentVariable("FORMYL_API_URL", "ftp://api.formyl.ai");
            e = Assert.Throws<InvalidOperationException>(FormylClient.FromEnvironment);
            Assert.Contains("FORMYL_API_URL", e.Message, StringComparison.Ordinal);

            using FakeApi api = FakeApi.Start();
            Environment.SetEnvironmentVariable("FORMYL_API_URL", api.Url + "/");
            using (FormylClient formyl = FormylClient.FromEnvironment())
            {
                IGetMeApiResponse response = await formyl.GetMeAsync();
                Assert.True(response.IsOk);
                Assert.Equal(api.Url, formyl.BaseUrl);
            }

            Request r = api.Last;
            Assert.Equal("/v1/me", r.Path);
            Assert.True(r.Header("authorization") == "Bearer " + FakeApi.TestKey, "Authorization isn't the key's");
            Assert.Equal("formyl-dotnet/" + FakeApi.SdkVersion(), r.Header("user-agent"));
        }
        finally
        {
            Environment.SetEnvironmentVariable("FORMYL_API_KEY", key);
            Environment.SetEnvironmentVariable("FORMYL_API_URL", url);
        }
    }
}
