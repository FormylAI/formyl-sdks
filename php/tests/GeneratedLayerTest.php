<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Client;
use Formyl\Configuration;
use Formyl\Tests\Support\FakeApi;

/**
 * The generated client works without the hand-written Formyl\Client: loaded alone (generated/lib, in a process whose
 * autoloader can't find src/), with its own Configuration, it sends the token and formyl's user agent, and reads an
 * answer, a score's value and an enum value it doesn't list included.
 */
final class GeneratedLayerTest extends TestCase
{
    public function testHasFormylsUserAgentAndTheApiByDefault(): void
    {
        $config = new Configuration();
        self::assertSame('formyl-php/' . Client::VERSION, $config->getUserAgent());
        self::assertSame('https://api.formyl.ai', $config->getHost());
    }

    public function testCallsTheApiAndReadsItsAnswerWithTheGeneratorsOwnConfiguration(): void
    {
        self::api()->answering(200, '{"scores":[{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f",'
            . '"outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20","caseKey":"c1","trial":1,'
            . '"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length","judgeTrial":0,"value":0.5,'
            . '"reason":null,"error":null,"source":"a_later_source","tokens":null,"costMicros":null,'
            . '"createdAt":"2026-01-01T00:00:00Z"}],"nextCursor":null}');
        $code = <<<'PHP'
            <?php
            $loader = require 'vendor/autoload.php';
            $loader->setPsr4('Formyl\\', [getcwd() . '/generated/lib']);
            if (class_exists(Formyl\Client::class)) {
                throw new RuntimeException('the hand-written layer can be loaded');
            }
            $config = (new Formyl\Configuration())->setHost($argv[1])->setAccessToken($argv[2]);
            $api = new Formyl\Api\DefaultApi(new GuzzleHttp\Client(), $config);
            $page = $api->listScores('01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f');
            $score = $page->getScores()[0];
            echo var_export($score->getValue(), true), ' ', $score->getSource(), ' ', var_export($page->getNextCursor(), true);
            PHP;
        [$status, $out, $err] = self::runPhp($code, args: [self::api()->url, FakeApi::TEST_KEY]);

        self::assertSame(0, $status, $err . $out);
        self::assertSame('0.5 unknown_default_open_api NULL', $out);
        $request = self::api()->request();
        self::assertSame('Bearer ' . FakeApi::TEST_KEY, $request['headers']['authorization']);
        self::assertSame('formyl-php/' . Client::VERSION, $request['headers']['user-agent']);
        self::assertSame('/v1/runs/01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f/scores?limit=100', $request['path']);
    }
}
