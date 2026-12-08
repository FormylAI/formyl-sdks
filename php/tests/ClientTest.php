<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Api\DefaultApi;
use Formyl\ApiException;
use Formyl\Client;
use Formyl\Configuration;
use Formyl\Model\Me;
use Formyl\Tests\Support\FakeApi;

/**
 * new Formyl\Client(apiKey:, baseUrl:), against a fake API. EnvironmentTest covers Client::fromEnv() reading them from
 * FORMYL_API_KEY and FORMYL_API_URL.
 */
final class ClientTest extends TestCase
{
    private const ME = '{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1a2b3c4d5e6",'
        . '"name":"Acme","plan":"free"},"role":"member","userId":null}';

    protected function setUp(): void
    {
        parent::setUp();
        self::api()->answering(200, self::ME);
    }

    public function testSendsTheBearerAndTheUserAgentToTheBaseUrlAndReadsTheAnswer(): void
    {
        $me = $this->client()->getMe();

        self::assertInstanceOf(Me::class, $me);
        self::assertSame('Acme', $me->getWorkspace()->getName());
        self::assertSame('member', $me->getRole());
        self::assertNull($me->getUserId());
        $request = self::api()->request();
        self::assertSame('GET', $request['verb']);
        self::assertSame('/v1/me', $request['path']);
        self::assertSame('Bearer ' . FakeApi::TEST_KEY, $request['headers']['authorization']);
        self::assertSame('formyl-php/0.1.0', $request['headers']['user-agent']);
    }

    public function testNamesTheVersionInVersionInTheUserAgent(): void
    {
        self::assertSame(trim(self::read('VERSION')), Client::VERSION);
        $this->client()->getMe();
        self::assertSame('formyl-php/' . Client::VERSION, self::api()->request()['headers']['user-agent']);
    }

    public function testKeepsABaseUrlsPathWithOrWithoutATrailingSlash(): void
    {
        $url = self::api()->url;
        (new Client(apiKey: FakeApi::TEST_KEY, baseUrl: $url . '/formyl'))->getMe();
        (new Client(apiKey: FakeApi::TEST_KEY, baseUrl: $url . '/formyl/'))->getMe();
        (new Client(apiKey: FakeApi::TEST_KEY, baseUrl: $url . '/'))->getMe();

        self::assertSame(['/formyl/v1/me', '/formyl/v1/me', '/v1/me'], array_column(self::api()->requests(), 'path'));
    }

    public function testUsesTheApiByDefault(): void
    {
        $client = new Client(apiKey: FakeApi::TEST_KEY);
        self::assertSame('https://api.formyl.ai', $client->baseUrl());
        self::assertSame('https://api.formyl.ai', $client->getConfig()->getHost());
    }

    public function testIsTheGeneratedClientWithEveryOperationOfTheApi(): void
    {
        $client = $this->client();
        self::assertInstanceOf(DefaultApi::class, $client);
        foreach (['getMe', 'listProjects', 'createRun', 'uploadScores', 'getRunWithHttpInfo', 'getMeAsync'] as $method) {
            self::assertTrue(method_exists($client, $method), $method);
        }
        self::assertSame(self::api()->url, $client->baseUrl());
    }

    /** The key is in no output PHP makes of the client: var_dump, print_r, var_export, its __debugInfo, and more. */
    public function testNeverShowsTheKey(): void
    {
        $client = $this->client();
        $client->getMe(); // the connection is made

        $shown = [
            'var_dump' => self::printed(static fn () => var_dump($client)),
            'print_r' => print_r($client, true),
            '__debugInfo' => print_r($client->__debugInfo(), true),
            'var_export' => var_export($client, true),
            'json_encode' => (string) json_encode($client),
            '(array)' => print_r((array) $client, true),
            'config var_dump' => self::printed(static fn () => var_dump($client->getConfig())),
            'config print_r' => print_r($client->getConfig(), true),
            'config var_export' => var_export($client->getConfig(), true),
            'config toDebugReport' => Configuration::toDebugReport(),
        ];
        foreach ($shown as $how => $text) {
            self::assertStringNotContainsString(FakeApi::TEST_KEY, $text, $how);
        }
        self::assertSame(
            ['baseUrl' => self::api()->url, 'apiKey' => '[redacted]', 'userAgent' => 'formyl-php/' . Client::VERSION],
            $client->__debugInfo(),
        );
        self::assertStringContainsString('[redacted]', $shown['var_dump']);
        self::assertStringContainsString('[redacted]', $shown['print_r']);
    }

    public function testCannotBeSerializedWithItsKey(): void
    {
        try {
            $serialized = serialize($this->client());
        } catch (\Exception $e) {
            self::assertStringNotContainsString(FakeApi::TEST_KEY, $e->getMessage());
            return;
        }
        self::assertStringNotContainsString(FakeApi::TEST_KEY, $serialized);
    }

    /** An exception's trace holds its frames' arguments (unless zend.exception_ignore_args is on): never the key. */
    public function testNeverShowsTheKeyInAnErrorFromACall(): void
    {
        self::api()->answering(401, '{"error":"unauthorized"}');
        $ini = ini_set('zend.exception_ignore_args', '0');
        try {
            $this->client()->getMe();
            self::fail('no exception');
        } catch (ApiException $e) {
            self::assertSame(401, $e->getCode());
            foreach ([$e->getMessage(), (string) $e, $e->getTraceAsString(), print_r($e->getTrace(), true)] as $text) {
                self::assertStringNotContainsString(FakeApi::TEST_KEY, $text);
            }
        } finally {
            ini_set('zend.exception_ignore_args', (string) $ini);
        }
    }

    public function testNeverFollowsARedirectSoTheKeyGoesOnlyToTheApisAddress(): void
    {
        $elsewhere = FakeApi::start();
        try {
            $elsewhere->answering(200, self::ME);
            self::api()->answering(307, '', ['Location' => $elsewhere->url . '/v1/me']);

            try {
                $this->client()->getMe();
                self::fail('no exception');
            } catch (ApiException $e) {
                self::assertSame(307, $e->getCode());
            }
            self::assertSame([], $elsewhere->requests());
        } finally {
            $elsewhere->stop();
        }
    }

    public function testMakesItsOwnConfigurationNeitherTheGeneratorsGlobalDefaultNorAnotherClients(): void
    {
        $other = FakeApi::start();
        try {
            $other->answering(200, self::ME);
            (new Client(apiKey: 'first-test-value', baseUrl: self::api()->url))->getMe();
            (new Client(apiKey: 'second-test-value', baseUrl: $other->url))->getMe();

            self::assertSame('Bearer first-test-value', self::api()->request()['headers']['authorization']);
            self::assertSame('Bearer second-test-value', $other->request()['headers']['authorization']);
            self::assertSame('', Configuration::getDefaultConfiguration()->getAccessToken());
            self::assertSame('https://api.formyl.ai', Configuration::getDefaultConfiguration()->getHost());
        } finally {
            $other->stop();
        }
    }

    public function testRefusesToChangeTheKeyOfAClient(): void
    {
        $client = $this->client();
        $this->expectException(\LogicException::class);
        $client->getConfig()->setAccessToken('another-test-value');
    }

    /** What a callable printed. */
    private static function printed(callable $print): string
    {
        ob_start();
        try {
            $print();
        } finally {
            $out = (string) ob_get_clean();
        }

        return $out;
    }
}
