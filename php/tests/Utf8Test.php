<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\ApiException;
use Formyl\Model\Me;
use Formyl\Tests\Support\FakeApi;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Every answer is read as UTF-8, the API's encoding: whatever charset its Content-Type names (none, utf-8, or a wrong
 * one), and whatever the process's default charset and locale are. Errors' bodies too. (PHP's strings are bytes, and
 * json_decode reads them as UTF-8, so the bytes the API sent are the bytes a caller reads.)
 */
final class Utf8Test extends TestCase
{
    private const NAME = "Café 日本 \u{1F680}";

    private static function me(): string
    {
        return (string) json_encode(['workspace' => ['id' => '01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f',
            'publicId' => 'w1a2b3c4d5e6', 'name' => self::NAME, 'plan' => 'free'], 'role' => 'member', 'userId' => null]);
    }

    /** @return array<string, array{string}> */
    public static function contentTypes(): array
    {
        return ['no charset' => ['application/json'], 'utf-8' => ['application/json; charset=utf-8'],
            'a wrong charset' => ['application/json; charset=iso-8859-1']];
    }

    #[DataProvider('contentTypes')]
    public function testReadsAnAnswerAsUtf8WhateverItsContentTypeSays(string $type): void
    {
        self::api()->answering(200, self::me(), ['Content-Type' => $type]);
        $me = $this->client()->getMe();
        self::assertInstanceOf(Me::class, $me);
        $name = $me->getWorkspace()->getName();
        self::assertSame(self::NAME, $name);
        self::assertTrue(mb_check_encoding($name, 'UTF-8'));
    }

    public function testReadsAnErrorsBodyAsUtf8(): void
    {
        self::api()->answering(404, (string) json_encode(['error' => 'not_found', 'message' => self::NAME]));
        try {
            $this->client()->getMe();
            self::fail('no exception');
        } catch (ApiException $e) {
            $body = $e->getResponseBody();
            self::assertIsString($body);
            $body = json_decode($body, true);
            self::assertIsArray($body);
            self::assertSame(self::NAME, $body['message']);
        }
    }

    /** A process whose default and internal charsets are ISO-8859-1 and whose locale is C: defaults that aren't UTF-8. */
    public function testReadsAnAnswerAsUtf8InAProcessWhoseDefaultsArent(): void
    {
        self::api()->answering(200, self::me());
        $code = <<<'PHP'
            <?php
            require 'vendor/autoload.php';
            setlocale(LC_ALL, 'C');
            if (ini_get('default_charset') !== 'ISO-8859-1') {
                throw new RuntimeException('the default charset is ' . ini_get('default_charset'));
            }
            $name = Formyl\Client::fromEnv()->getMe()->getWorkspace()->getName();
            echo ini_get('default_charset'), ' ', setlocale(LC_CTYPE, '0'), ' ', bin2hex($name);
            PHP;
        [$status, $out, $err] = self::runPhp(
            $code,
            ['-d', 'default_charset=ISO-8859-1', '-d', 'internal_encoding=ISO-8859-1'],
            ['FORMYL_API_KEY' => FakeApi::TEST_KEY, 'FORMYL_API_URL' => self::api()->url, 'LANG' => 'C', 'LC_ALL' => 'C'],
        );
        self::assertSame(0, $status, $err . $out);
        self::assertSame('ISO-8859-1 C ' . bin2hex(self::NAME), $out);
    }
}
