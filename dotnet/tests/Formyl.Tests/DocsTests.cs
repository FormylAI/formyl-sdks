using System;
using System.Collections.Generic;
using System.IO;
using System.Linq;
using System.Text.RegularExpressions;
using Microsoft.CodeAnalysis;
using Microsoft.CodeAnalysis.CSharp;
using Microsoft.CodeAnalysis.CSharp.Syntax;
using Xunit;

namespace Formyl.Tests;

/// <summary>
/// Every C# example a reader may copy compiles against this library, warnings included: each operation's in the
/// generated docs (templates/api_doc.mustache), the generated index's (README.solution.mustache), and the SDK README's.
/// Each makes the client with FormylClient; none teaches the generic host the SDK leaves out.
/// </summary>
public class DocsTests
{
    private static readonly Regex Block = new("```(?:csharp|cs)\n(.*?)```", RegexOptions.Singleline);

    /// <summary>
    /// The warnings `dotnet build` turns off by default (its NoWarn): an assembly's references unified with the newer
    /// runtime's, as when the net10.0 library is compiled against, run on a later release.
    /// </summary>
    private static readonly Dictionary<string, ReportDiagnostic> Unification = new()
    {
        ["CS1701"] = ReportDiagnostic.Suppress,
        ["CS1702"] = ReportDiagnostic.Suppress,
    };

    private static IEnumerable<string> Pages()
    {
        string sdk = FakeApi.SdkDirectory();
        return Directory.GetFiles(Path.Combine(sdk, "generated"), "*.md", SearchOption.AllDirectories)
            .Append(Path.Combine(sdk, "README.md"))
            .OrderBy(p => p, StringComparer.Ordinal);
    }

    [Fact]
    public void Every_example_in_the_docs_and_the_readme_compiles()
    {
        List<MetadataReference> references = ((string)AppContext.GetData("TRUSTED_PLATFORM_ASSEMBLIES")!)
            .Split(Path.PathSeparator)
            .Where(p => p.Length > 0)
            .Select(p => (MetadataReference)MetadataReference.CreateFromFile(p))
            .Append(MetadataReference.CreateFromFile(typeof(FormylClient).Assembly.Location))
            .Append(MetadataReference.CreateFromFile(typeof(Microsoft.Extensions.Logging.ILogger).Assembly.Location))
            .ToList();
        CSharpParseOptions parse = new(LanguageVersion.CSharp12);

        int examples = 0;
        int operations = 0;
        List<string> failures = new();
        foreach (string page in Pages())
        {
            string text = File.ReadAllText(page).Replace("\r\n", "\n", StringComparison.Ordinal);
            int n = 0;
            foreach (Match m in Block.Matches(text))
            {
                n++;
                examples++;
                string code = m.Groups[1].Value;
                if (code.Contains("FormylClient.FromEnvironment()", StringComparison.Ordinal) || code.Contains("FormylClient.CreateBuilder()", StringComparison.Ordinal))
                    operations += code.Contains("Example\n{", StringComparison.Ordinal) ? 1 : 0;
                else
                    failures.Add($"{Path.GetFileName(page)} example {n}: doesn't make the client with FormylClient");

                SyntaxTree tree = CSharpSyntaxTree.ParseText(code, parse);
                bool program = tree.GetCompilationUnitRoot().Members.OfType<GlobalStatementSyntax>().Any()
                    || code.Contains("static async Task Main(", StringComparison.Ordinal);
                CSharpCompilation compilation = CSharpCompilation.Create(
                    "Example" + examples,
                    new[] { tree },
                    references,
                    new CSharpCompilationOptions(
                        program ? OutputKind.ConsoleApplication : OutputKind.DynamicallyLinkedLibrary,
                        nullableContextOptions: NullableContextOptions.Enable)
                        .WithSpecificDiagnosticOptions(Unification));
                using MemoryStream output = new();
                IEnumerable<Diagnostic> problems = compilation.Emit(output).Diagnostics
                    .Where(d => d.Severity is DiagnosticSeverity.Error or DiagnosticSeverity.Warning);
                failures.AddRange(problems.Take(3).Select(d => $"{Path.GetFileName(page)} example {n}: {d}"));
            }
        }

        Assert.True(examples > 70, "examples found: " + examples);
        Assert.True(operations > 70, "operation examples found: " + operations);
        Assert.True(failures.Count == 0, string.Join("\n", failures.Take(20)));
    }

    [Fact]
    public void No_page_teaches_the_generic_host()
    {
        foreach (string page in Pages())
        {
            string text = File.ReadAllText(page);
            foreach (string host in new[] { "ConfigureApi", "Host.Create", "AddApiHttpClients", "IHostBuilder", "HostConfiguration" })
                Assert.False(text.Contains(host, StringComparison.Ordinal), page + " mentions " + host);
        }
    }
}
