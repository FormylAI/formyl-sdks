<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Client;
use Formyl\Tests\Support\FakeApi;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Client::fromEnv() reading FORMYL_API_KEY and FORMYL_API_URL, and both ways of making a client refusing what they
 * can't use, naming where it came from (the variable or the argument) and never showing the key.
 */
final class EnvironmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        self::api()->answering(200, '{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f",'
            . '"publicId":"w1a2b3c4d5e6","name":"n","plan":"free"},"role":"member","userId":null}');
    }

    /** @return array<string, array{?string}> */
    public static function missing(): array
    {
        return ['unset' => [null], 'empty' => ['']];
    }

    #[DataProvider('missing')]
    public function testFailsNamingFormylApiKeyWhenItIsMissing(?string $missing): void
    {
        $this->withEnv(['FORMYL_API_KEY' => $missing, 'FORMYL_API_URL' => self::api()->url]);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('FORMYL_API_KEY');
        Client::fromEnv();
    }

    public function testFailsNamingApiKeyWhenItIsGivenEmpty(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('apiKey');
        new Client(apiKey: '');
    }

    #[DataProvider('missing')]
    public function testUsesTheApiWhenFormylApiUrlIsMissing(?string $url): void
    {
        $this->withEnv(['FORMYL_API_KEY' => FakeApi::TEST_KEY, 'FORMYL_API_URL' => $url]);
        self::assertSame('https://api.formyl.ai', Client::fromEnv()->baseUrl());
    }

    public function testReadsTheProcesssFormylApiKeyAndFormylApiUrl(): void
    {
        $this->withEnv(['FORMYL_API_KEY' => FakeApi::TEST_KEY, 'FORMYL_API_URL' => self::api()->url]);
        Client::fromEnv()->getMe();
        $request = self::api()->request();
        self::assertSame('Bearer ' . FakeApi::TEST_KEY, $request['headers']['authorization']);
        self::assertSame('formyl-php/' . Client::VERSION, $request['headers']['user-agent']);
    }

    public function testTheConstructorReadsNoVariable(): void
    {
        $this->withEnv(['FORMYL_API_KEY' => 'env-test-value', 'FORMYL_API_URL' => 'http://127.0.0.1:9']);
        (new Client(apiKey: FakeApi::TEST_KEY, baseUrl: self::api()->url))->getMe();
        self::assertSame('Bearer ' . FakeApi::TEST_KEY, self::api()->request()['headers']['authorization']);
        self::assertSame('https://api.formyl.ai', (new Client(apiKey: FakeApi::TEST_KEY))->baseUrl());
    }

    /** @return array<string, array{string}> */
    public static function badUrls(): array
    {
        $urls = ['api.formyl.ai', 'ftp://api.formyl.ai', 'https://', 'https:///v1', 'https://api.formyl.ai?x=1',
            'https://api.formyl.ai#top', 'not a url', 'https://api.formyl.ai:99999', 'https://api.formyl.ai:0',
            "https://api.formyl.ai/\n", 'https://api formyl.ai'];

        return array_combine($urls, array_map(static fn (string $url): array => [$url], $urls));
    }

    #[DataProvider('badUrls')]
    public function testFailsNamingFormylApiUrlWhenItIsNotAnApiAddress(string $bad): void
    {
        $this->withEnv(['FORMYL_API_KEY' => FakeApi::TEST_KEY, 'FORMYL_API_URL' => $bad]);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('FORMYL_API_URL');
        Client::fromEnv();
    }

    #[DataProvider('badUrls')]
    public function testFailsNamingBaseUrlWhenItIsNotAnApiAddress(string $bad): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('baseUrl');
        new Client(apiKey: FakeApi::TEST_KEY, baseUrl: $bad);
    }

    public function testRefusesAUrlHoldingAUserNameOrPasswordWithoutShowingIt(): void
    {
        // Built here, so no fixture in the source looks like a URL with userinfo.
        $url = 'https://' . implode(':', ['user-part', 'pass-part']) . '@api.formyl.ai';
        try {
            new Client(apiKey: FakeApi::TEST_KEY, baseUrl: $url);
            self::fail('no exception');
        } catch (\InvalidArgumentException $e) {
            self::assertStringContainsString('baseUrl', $e->getMessage());
            self::assertStringNotContainsString('pass-part', $e->getMessage());
        }
    }

    /** @return array<string, array{string}> */
    public static function badKeys(): array
    {
        return [
            'a new line' => ["has a\nnew line"], 'a return' => ["has a\rreturn"], 'a tab' => ["has\ta tab"],
            'a space' => ['has a space'], 'non-ASCII' => ['non-ascii-é'], 'a trailing new line' => ["trailing-new-line\n"],
        ];
    }

    #[DataProvider('badKeys')]
    public function testRefusesAKeyAnHttpHeaderCantCarryNamingWhereItCameFromNeverShowingIt(string $bad): void
    {
        foreach (['apiKey' => fn () => new Client(apiKey: $bad, baseUrl: self::api()->url),
            'FORMYL_API_KEY' => function () use ($bad): void {
                $this->withEnv(['FORMYL_API_KEY' => $bad, 'FORMYL_API_URL' => self::api()->url]);
                Client::fromEnv();
            }] as $source => $make) {
            try {
                $make();
                self::fail('no exception for ' . $source);
            } catch (\InvalidArgumentException $e) {
                self::assertStringContainsString($source, $e->getMessage());
                self::assertStringNotContainsString($bad, $e->getMessage());
            }
        }
        self::assertSame([], self::api()->requests());
    }

    /** #[\SensitiveParameter]: a failing constructor's trace shows its key argument as a SensitiveParameterValue. */
    public function testKeepsTheKeyOutOfAFailingConstructorsTrace(): void
    {
        $ini = ini_set('zend.exception_ignore_args', '0');
        try {
            new Client(apiKey: FakeApi::TEST_KEY, baseUrl: 'not a url');
            self::fail('no exception');
        } catch (\InvalidArgumentException $e) {
            self::assertStringNotContainsString(FakeApi::TEST_KEY, print_r($e->getTrace(), true));
            self::assertStringNotContainsString(FakeApi::TEST_KEY, (string) $e);
        } finally {
            ini_set('zend.exception_ignore_args', (string) $ini);
        }
    }
}
