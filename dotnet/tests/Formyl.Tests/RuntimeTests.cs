using System;
using System.Globalization;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// The tests run on the .NET release CI says they do: FORMYL_DOTNET_RUNTIME_MAJOR names it in each of CI's two runs (10,
/// the floor, then the newest stable release, onto which the net10.0 tests roll forward). Unset, there is nothing to check.
/// </summary>
public class RuntimeTests
{
    [Fact]
    public void The_tests_run_on_the_release_ci_names()
    {
        string? major = Environment.GetEnvironmentVariable("FORMYL_DOTNET_RUNTIME_MAJOR");
        if (string.IsNullOrEmpty(major))
            return;
        Assert.Equal(int.Parse(major, CultureInfo.InvariantCulture), Environment.Version.Major);
    }
}
