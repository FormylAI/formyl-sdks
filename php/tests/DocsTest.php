<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Tests\Support\FakeApi;

/**
 * Every PHP example a reader may copy runs as it is: each operation's in the generated docs (templates/api_doc.mustache),
 * the generated index's (README.mustache) and the SDK README's. Each makes the client with Formyl\Client::fromEnv(),
 * here against a fake API that answers getMe and refuses everything else with a 404, as the examples' own catch reads.
 * And every page's links lead to a page that exists.
 */
final class DocsTest extends TestCase
{
    private const ME = '{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1a2b3c4d5e6",'
        . '"name":"Acme","plan":"free"},"role":"member","userId":null}';

    /** @return list<string> the pages, as paths from the SDK's directory */
    private static function pages(): array
    {
        $pages = ['README.md', 'generated/README.md'];
        foreach (['generated/docs/Api', 'generated/docs/Model'] as $dir) {
            $found = glob(self::ROOT . '/' . $dir . '/*.md') ?: [];
            sort($found);
            foreach ($found as $page) {
                $pages[] = $dir . '/' . basename($page);
            }
        }

        return $pages;
    }

    /** @return list<string> a page's ```php blocks */
    private static function examples(string $page): array
    {
        preg_match_all('/^```php\n(.*?)^```$/ms', self::read($page), $matches);

        return $matches[1];
    }

    /** Runs an example in this process, as a reader's script would run it, and answers what it printed. */
    private static function runExample(string $code): string
    {
        $autoload = "require_once(__DIR__ . '/vendor/autoload.php');";
        self::assertStringStartsWith("<?php\n" . $autoload . "\n", $code, 'an example starts as a script does');
        $body = substr($code, strlen("<?php\n" . $autoload . "\n"));
        ob_start();
        try {
            (static function (string $body): void {
                eval($body);
            })($body);
        } finally {
            $out = (string) ob_get_clean();
        }

        return $out;
    }

    protected function setUp(): void
    {
        parent::setUp();
        self::api()->answer([
            ['path' => '/v1/me', 'status' => 200, 'body' => self::ME],
            ['status' => 404, 'body' => '{"error":"not_found","message":"No such thing."}'],
        ]);
        $this->withEnv(['FORMYL_API_KEY' => FakeApi::TEST_KEY, 'FORMYL_API_URL' => self::api()->url]);
    }

    public function testAreFoundOnEveryPageThatHasThem(): void
    {
        self::assertGreaterThanOrEqual(3, count(self::examples('README.md')));
        self::assertCount(1, self::examples('generated/README.md'));
        $operations = (int) preg_match_all('/^## `[a-zA-Z]+\(\)`$/m', self::read('generated/docs/Api/DefaultApi.md'));
        self::assertGreaterThan(50, $operations);
        self::assertCount($operations, self::examples('generated/docs/Api/DefaultApi.md'));
    }

    public function testRunAsTheyAreOnEveryPage(): void
    {
        $ran = 0;
        foreach (self::pages() as $page) {
            foreach (self::examples($page) as $i => $code) {
                try {
                    self::runExample($code);
                } catch (\Throwable $e) {
                    self::fail($page . ' example ' . ($i + 1) . ': ' . $e::class . ': ' . $e->getMessage() . "\n" . $code);
                }
                $ran++;
            }
        }
        self::assertGreaterThan(75, $ran);
    }

    public function testMakeTheClientWithFromEnvNeverWithTheGeneratorsGlobalConfiguration(): void
    {
        foreach (self::pages() as $page) {
            self::assertDoesNotMatchRegularExpression(
                '/getDefaultConfiguration|setAccessToken|YOUR_ACCESS_TOKEN|new Formyl\\\\Api\\\\DefaultApi|\$apiInstance/',
                self::read($page),
                $page,
            );
        }
        foreach (self::examples('generated/docs/Api/DefaultApi.md') as $code) {
            self::assertStringContainsString('$client = Formyl\Client::fromEnv();', $code);
        }
    }

    public function testReadAnAnswerThatIsntASuccessByItsStatus(): void
    {
        $examples = self::examples('generated/docs/Api/DefaultApi.md');
        $out = self::runExample($examples[0]);
        self::assertStringContainsString('404', $out);
        foreach ([...$examples, ...self::examples('generated/README.md')] as $code) {
            self::assertStringContainsString('catch (Formyl\ApiException $e)', $code);
            self::assertStringContainsString('$e->getCode()', $code);
        }
    }

    public function testLinkOnlyToPagesThatExist(): void
    {
        foreach (self::pages() as $page) {
            preg_match_all('/\]\(([^)#\s]+)(#[^)]*)?\)/', self::read($page), $links);
            foreach ($links[1] as $link) {
                if (preg_match('/^[a-z]+:/', $link)) {
                    continue;
                }
                self::assertFileExists(dirname(self::ROOT . '/' . $page) . '/' . $link, $page . ' links to ' . $link);
            }
        }
    }
}
