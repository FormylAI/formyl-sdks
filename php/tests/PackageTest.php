<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Client;

/**
 * The package as composer.json makes it: formyl's name, authors and licence; its few runtime dependencies (Guzzle, the
 * PSR interfaces it implements, and the json and mbstring extensions); no publishing configuration; its tools locked;
 * and the generated client made by the openapi-generator release sdks/generator.lock pins, from templates that each
 * name it.
 */
final class PackageTest extends TestCase
{
    /** @return array<string, mixed> */
    private static function composer(string $file = 'composer.json'): array
    {
        $json = json_decode(self::read($file), true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($json);

        /** @var array<string, mixed> $json */
        return $json;
    }

    /**
     * The openapi-generator release sdks/generator.lock pins. The lock is formyl's repository's, beside the SDKs: a copy
     * of the package without it (formyl's public repository) skips the tests that read it.
     */
    private static function pinned(): string
    {
        if (!is_file(self::ROOT . '/../generator.lock')) {
            self::markTestSkipped('no sdks/generator.lock beside the package: checked in formyl\'s own repository');
        }
        if (preg_match('/^version=(.+)$/m', self::read('../generator.lock'), $match) !== 1) {
            self::fail('sdks/generator.lock names no version');
        }

        return $match[1];
    }

    public function testIsFormylsUnderMit(): void
    {
        $composer = self::composer();
        self::assertSame('formyl/formyl', $composer['name']);
        self::assertSame('MIT', $composer['license']);
        self::assertSame('https://formyl.ai', $composer['homepage']);
        self::assertSame([['name' => 'Formyl, LLC', 'email' => 'support@formyl.ai', 'homepage' => 'https://formyl.ai']], $composer['authors']);
        self::assertStringStartsWith("MIT License\n\nCopyright (c) 2026 Formyl, LLC", self::read('LICENSE'));
        self::assertSame(trim(self::read('VERSION')), Client::VERSION);
        self::assertSame('0.1.0', Client::VERSION);
    }

    public function testNeedsPhp83AndGuzzleAlone(): void
    {
        $require = self::composer()['require'];
        self::assertIsArray($require);
        self::assertSame(['php', 'ext-json', 'ext-mbstring', 'guzzlehttp/guzzle', 'guzzlehttp/psr7', 'psr/http-client'], array_keys($require));
        self::assertSame('^8.3', $require['php']);
    }

    /** Not published to a package site yet: installed from formyl's public repository through a path repository. */
    public function testHasNoPublishingConfiguration(): void
    {
        $keys = array_keys(self::composer());
        self::assertSame([], array_values(array_diff($keys, ['name', 'description', 'type', 'license', 'homepage',
            'authors', 'support', 'require', 'require-dev', 'autoload', 'autoload-dev', 'config', 'scripts',
            'scripts-descriptions'])));
    }

    /** composer.lock pins every tool and library the tests use, resolved for the floor (PHP 8.3). */
    public function testLocksItsDependenciesForTheFloor(): void
    {
        $lock = self::composer('composer.lock');
        self::assertSame(['php' => '8.3.0'], $lock['platform-overrides']);
        $names = array_column([...(array) $lock['packages'], ...(array) $lock['packages-dev']], 'name');
        self::assertContains('guzzlehttp/guzzle', $names);
        self::assertContains('phpunit/phpunit', $names);
        self::assertContains('phpstan/phpstan', $names);
    }

    /**
     * The lock names no person: tools/trim-lock.php, composer.json's post-update-cmd, takes each package's authors,
     * support and funding out once Composer has written it.
     */
    public function testLocksNoPackagesAuthors(): void
    {
        $lock = self::composer('composer.lock');
        foreach ([...(array) $lock['packages'], ...(array) $lock['packages-dev']] as $package) {
            self::assertIsArray($package);
            self::assertSame([], array_intersect(['authors', 'support', 'funding'], array_keys($package)), (string) json_encode($package['name']));
        }
        self::assertDoesNotMatchRegularExpression('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', self::read('composer.lock'));
        $scripts = self::composer()['scripts'];
        self::assertIsArray($scripts);
        self::assertSame('@php tools/trim-lock.php', $scripts['post-update-cmd']);
    }

    public function testHasAGeneratedClientWithFormylsUserAgent(): void
    {
        self::assertStringContainsString("'formyl-php/" . Client::VERSION . "'", self::read('generated/lib/Configuration.php'));
    }

    public function testHasAGeneratedClientMadeByThePinnedOpenapiGenerator(): void
    {
        self::assertSame(self::pinned(), trim(self::read('generated/.openapi-generator/VERSION')));
        self::assertStringContainsString('Generator version: ' . self::pinned(), self::read('generated/lib/Configuration.php'));
    }

    /**
     * The generated client links to no person's account: only to organisations (the OpenAPI Initiative's spec, Guzzle's
     * code it copies) and formyl's own (templates/FormDataProcessor.mustache took out the one that was a person's).
     */
    public function testLinksToNoPersonsAccount(): void
    {
        $accounts = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . '/generated', \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            \assert($file instanceof \SplFileInfo);
            preg_match_all('#github\.com/([A-Za-z0-9_.-]+)#', (string) file_get_contents($file->getPathname()), $found);
            $accounts = [...$accounts, ...$found[1]];
        }
        self::assertSame([], array_values(array_diff(array_unique($accounts), ['FormylAI', 'OAI', 'guzzle'])));
    }

    /** The templates are formyl's repository's, as the lock is: a copy of the package without them skips this. */
    public function testOverridesOnlyTemplatesThatNameThePinnedReleaseAndKeepTheApacheNotice(): void
    {
        if (!is_dir(self::ROOT . '/templates')) {
            self::markTestSkipped('no templates/ in the package: checked in formyl\'s own repository');
        }
        $templates = glob(self::ROOT . '/templates/*.mustache') ?: [];
        self::assertNotEmpty($templates);
        foreach ($templates as $template) {
            $text = (string) file_get_contents($template);
            self::assertStringContainsString('formyl: from openapi-generator ' . self::pinned(), $text, $template);
            self::assertStringContainsString('Apache License, Version 2.0', $text, $template);
        }
    }
}
