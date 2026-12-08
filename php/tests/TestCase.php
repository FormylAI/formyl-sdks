<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Client;
use Formyl\ObjectSerializer;
use Formyl\Tests\Support\FakeApi;

/**
 * What every test of the SDK shares: a fake API started for the test's class, which each test answers as it needs, and
 * an environment in which neither FORMYL_API_KEY nor FORMYL_API_URL is set, unless a test sets it (withEnv). No test
 * reads the shell's.
 */
abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    /** The SDK's directory, sdks/php. */
    protected const ROOT = __DIR__ . '/..';

    private static ?FakeApi $sharedApi = null;

    /** @var array<string, string|false> */
    private array $savedEnv = [];

    protected static function api(): FakeApi
    {
        return self::$sharedApi ??= FakeApi::start();
    }

    public static function tearDownAfterClass(): void
    {
        self::$sharedApi?->stop();
        self::$sharedApi = null;
    }

    protected function setUp(): void
    {
        foreach (['FORMYL_API_KEY', 'FORMYL_API_URL'] as $name) {
            $this->savedEnv[$name] = getenv($name);
            putenv($name);
        }
        self::api()->forget();
        self::api()->answering(200, '{}');
    }

    protected function tearDown(): void
    {
        foreach ($this->savedEnv as $name => $value) {
            putenv($value === false ? $name : $name . '=' . $value);
        }
    }

    /**
     * Sets the process's variables for the rest of the test (null unsets one); tearDown puts them back.
     *
     * @param array<string, ?string> $vars
     */
    protected function withEnv(array $vars): void
    {
        foreach ($vars as $name => $value) {
            $this->savedEnv[$name] ??= getenv($name);
            putenv($value === null ? $name : $name . '=' . $value);
        }
    }

    /** A client of the fake API, given the test key in code. */
    protected function client(?FakeApi $api = null): Client
    {
        return new Client(apiKey: FakeApi::TEST_KEY, baseUrl: ($api ?? self::api())->url);
    }

    /** JSON decoded as the generated client decodes an answer (objects as stdClass), then read as the given type. */
    protected static function decode(string $json, string $type): mixed
    {
        return ObjectSerializer::deserialize(json_decode($json, false, 512, JSON_THROW_ON_ERROR), $type, []);
    }

    /** A file of the SDK's directory, read. */
    protected static function read(string $path): string
    {
        $text = file_get_contents(self::ROOT . '/' . $path);
        self::assertIsString($text, $path);

        return $text;
    }

    /**
     * Runs PHP code in a child process (the same PHP binary and ini) from the SDK's directory (its working directory,
     * so `require 'vendor/autoload.php'` finds the SDK's), and answers its exit status, standard output and standard
     * error.
     *
     * @param list<string> $phpArgs arguments to PHP before the code (such as -d settings)
     * @param array<string, string> $env variables added to the child's environment
     * @param list<string> $args arguments to the code ($argv[1] …)
     * @return array{int, string, string}
     */
    protected static function runPhp(string $code, array $phpArgs = [], array $env = [], array $args = []): array
    {
        $script = tempnam(sys_get_temp_dir(), 'formyl-test-');
        self::assertIsString($script);
        file_put_contents($script, $code);
        $childEnv = getenv();
        unset($childEnv['FORMYL_API_KEY'], $childEnv['FORMYL_API_URL']);
        $process = proc_open(
            [PHP_BINARY, ...$phpArgs, $script, ...$args],
            [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            self::ROOT,
            $env + $childEnv,
        );
        self::assertIsResource($process);
        $out = (string) stream_get_contents($pipes[1]);
        $err = (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        unlink($script);

        return [$status, $out, $err];
    }
}
