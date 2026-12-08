<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\Model\ApiKey;
use Formyl\Model\CaseSideTrialsInnerScoresInner;
use Formyl\Model\ComparisonRefused;
use Formyl\Model\Me;
use Formyl\Model\ModelPrice;
use Formyl\Model\ModelTotals;
use Formyl\Model\NewScore;
use Formyl\Model\PromptVersion;
use Formyl\Model\Rates;
use Formyl\Model\Run;
use Formyl\Model\RunDetail;
use Formyl\Model\RunSource;
use Formyl\Model\RunStatus;
use Formyl\Model\Scope;
use Formyl\Model\Score;
use Formyl\ObjectSerializer;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The generated models read the API's answers as they are and as they will be: nulls in both of the 3.0 input's
 * nullable forms, integers past 32 bits, numbers past a double's ordinary range, values past a bound the spec gives,
 * and fields and enum values added by later minor versions of the API. Each is read as an operation reads its answer
 * (json_decode, then ObjectSerializer::deserialize), and the last through an operation, from the wire.
 */
final class DecodeTest extends TestCase
{
    private const SCORE = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",'
        . '"caseKey":"c1","trial":1,"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length",'
        . '"judgeTrial":0,"value":VALUE,"reason":null,"error":null,"source":"upload","tokens":null,'
        . '"costMicros":null,"createdAt":"2026-01-01T00:00:00Z"}';

    private const TRIAL_SCORE = '{"judgeTrial":0,"value":VALUE,"reason":null,"error":null}';

    private const RUN = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","projectId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",'
        . '"name":"nightly","dataset":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","name":"d","version":2,'
        . '"addedInALaterMinor":"x"},"trials":1,"scorers":[],"metadata":{},"git":{"commit":null,"branch":null},'
        . '"source":"SOURCE","status":"STATUS","startedAt":"2026-01-01T00:00:00Z","finishedAt":null,'
        . '"promptVersionId":null,"addedInALaterMinor":{"status":"finished","name":"not the run\'s",'
        . '"list":[{"id":1},[2]]}}';

    private const API_KEY = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","name":"k","prefix":"p","scopes":SCOPES,'
        . '"projectId":null,"createdBy":null,"createdByRole":ROLE,"createdAt":"2026-01-01T00:00:00Z",'
        . '"lastUsedAt":null,"revokedAt":null}';

    /**
     * ScoreValue is a scalar oneOf (a number, a boolean or a label) that a score may hold as null; the 3.0 copy of the
     * spec gives it as allOf + nullable, at two sites. generator.yaml maps it to `mixed`, so each reads it as
     * json_decode does: null, an int or a float, a string, a bool.
     *
     * @return array<array{string, mixed}>
     */
    public static function scoreValues(): array
    {
        return [
            'null' => ['null', null], '0.5' => ['0.5', 0.5], '1' => ['1', 1], '0' => ['0', 0],
            'past 32 bits' => ['1765000000000000', 1765000000000000], '1e30' => ['1e30', 1e30],
            '1e-30' => ['1e-30', 1e-30], '-2.5e-300' => ['-2.5e-300', -2.5e-300], 'a label' => ['"good"', 'good'],
            'a numeric label' => ['"0.5"', '0.5'], 'true' => ['true', true], 'false' => ['false', false],
        ];
    }

    #[DataProvider('scoreValues')]
    public function testReadsAScoresValueAtBothSites(string $json, mixed $want): void
    {
        $score = self::decode(str_replace('VALUE', $json, self::SCORE), '\Formyl\Model\Score');
        $trial = self::decode(str_replace('VALUE', $json, self::TRIAL_SCORE), '\Formyl\Model\CaseSideTrialsInnerScoresInner');
        self::assertInstanceOf(Score::class, $score);
        self::assertInstanceOf(CaseSideTrialsInnerScoresInner::class, $trial);
        self::assertSame($want, $score->getValue());
        self::assertSame($want, $trial->getValue());
    }

    public function testSendsAScoresValueAsTheJsonValueItHolds(): void
    {
        foreach ([0.5, 1, true, false, 'good'] as $value) {
            $score = new NewScore(['case_key' => 'c1', 'trial' => 1, 'scorer' => 'length', 'value' => $value]);
            $sent = json_decode((string) json_encode(ObjectSerializer::sanitizeForSerialization($score)), true);
            self::assertIsArray($sent);
            self::assertSame($value, $sent['value']);
        }
    }

    public function testReadsTheApisNumbersAsFloatsPastAndBelowADoublesEverydayRange(): void
    {
        $rates = self::decode('{"inputPerMTok":1e30,"outputPerMTok":1e-30,"cachedInputPerMTok":0.2}', '\Formyl\Model\Rates');
        self::assertInstanceOf(Rates::class, $rates);
        self::assertSame([1e30, 1e-30, 0.2], [$rates->getInputPerMTok(), $rates->getOutputPerMTok(), $rates->getCachedInputPerMTok()]);
        $whole = self::decode('{"inputPerMTok":3,"outputPerMTok":15}', '\Formyl\Model\Rates');
        self::assertInstanceOf(Rates::class, $whole);
        self::assertSame(3.0, $whole->getInputPerMTok());
    }

    /**
     * A bound the spec gives (a length, a range, a pattern) is the API's to check on a request; an answer is never
     * refused for one, so a later API that moves it (a price past today's maximum, a longer ID) is still read
     * (templates/model_generic.mustache).
     */
    public function testReadsAnAnswerHoldingAValuePastABoundTheSpecGives(): void
    {
        $rates = self::decode('{"inputPerMTok":20000,"outputPerMTok":-1}', '\Formyl\Model\Rates');
        self::assertInstanceOf(Rates::class, $rates);
        self::assertSame([20000.0, -1.0], [$rates->getInputPerMTok(), $rates->getOutputPerMTok()]);
        $me = self::decode('{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1","name":"n",'
            . '"plan":"free"},"role":"member","userId":null}', '\Formyl\Model\Me');
        self::assertInstanceOf(Me::class, $me);
        self::assertSame('w1', $me->getWorkspace()->getPublicId());
        self::assertFalse($me->getWorkspace()->valid(), 'valid() still reports the bound');
        $score = self::decode(str_replace(['VALUE', '"trial":1'], ['1', '"trial":0'], self::SCORE), '\Formyl\Model\Score');
        self::assertInstanceOf(Score::class, $score);
        self::assertSame(0, $score->getTrial());
    }

    public function testReadsIntegersPast32BitsMicrosecondsAndMicroDollars(): void
    {
        $price = self::decode('{"provider":"anthropic","model":"m","calls":3,"unpricedCalls":0,'
            . '"lastSeenUs":1765000000000000,"source":"builtin","price":null,"upcoming":[]}', '\Formyl\Model\ModelPrice');
        self::assertInstanceOf(ModelPrice::class, $price);
        self::assertSame(1765000000000000, $price->getLastSeenUs());
        self::assertNull($price->getPrice());
        // A 40-minute call, and 3,000 dollars, in micro-units.
        $totals = self::decode('{"calls":100,"costMicros":3000000000,"unpriced":0,"durationUs":2400000000}', '\Formyl\Model\ModelTotals');
        self::assertInstanceOf(ModelTotals::class, $totals);
        self::assertSame([2400000000, 3000000000], [$totals->getDurationUs(), $totals->getCostMicros()]);
    }

    public function testReadsNullInANullableFieldAsNullAndKeepsItWhenWritten(): void
    {
        $key = self::decode(str_replace(['SCOPES', 'ROLE'], ['["read"]', 'null'], self::API_KEY), '\Formyl\Model\ApiKey');
        self::assertInstanceOf(ApiKey::class, $key);
        self::assertNull($key->getLastUsedAt());
        self::assertNull($key->getProjectId());
        self::assertNull($key->getRevokedAt());
        self::assertNull($key->getCreatedByRole());
        $written = (array) ObjectSerializer::sanitizeForSerialization($key);
        self::assertArrayHasKey('createdByRole', $written);
        self::assertArrayHasKey('lastUsedAt', $written);
        self::assertNull($written['lastUsedAt']);

        $run = self::decode(str_replace(['SOURCE', 'STATUS'], ['sdk', 'running'], self::RUN), '\Formyl\Model\Run');
        self::assertInstanceOf(Run::class, $run);
        self::assertNull($run->getFinishedAt());
        self::assertNull($run->getPromptVersionId());
    }

    /**
     * The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
     * answers. A field this SDK doesn't know is skipped, whatever it holds, and an enum value it doesn't list reads as
     * "unknown_default_open_api" (generator.yaml: enumUnknownDefaultCase), in an enum class's field, an inline enum's,
     * a nullable one's and a list's.
     */
    public function testReadsAnAnswerFromALaterMinorVersionOfTheApi(): void
    {
        $grown = self::decode(str_replace(['SOURCE', 'STATUS'], ['from_a_later_minor', 'paused_in_a_later_minor'], self::RUN), '\Formyl\Model\Run');
        self::assertInstanceOf(Run::class, $grown);
        self::assertSame('01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f', $grown->getId());
        self::assertSame('nightly', $grown->getName());
        self::assertSame(2, $grown->getDataset()->getVersion());
        self::assertSame(RunStatus::UNKNOWN_DEFAULT_OPEN_API, $grown->getStatus());
        self::assertSame(RunSource::UNKNOWN_DEFAULT_OPEN_API, $grown->getSource());
        self::assertSame('unknown_default_open_api', $grown->getStatus());
        self::assertSame(RunStatus::FINISHED, self::decode('"finished"', '\Formyl\Model\RunStatus'));

        $me = self::decode('{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1a2b3c4d5e6",'
            . '"name":"n","plan":"free","addedInALaterMinor":true},"role":"member","userId":null}', '\Formyl\Model\Me');
        self::assertInstanceOf(Me::class, $me);
        self::assertSame('n', $me->getWorkspace()->getName());

        // A nullable inline enum's new value isn't read as null, which the API's null means; a list's isn't refused.
        $key = self::decode(str_replace(['SCOPES', 'ROLE'], ['["read","a_later_scope"]', '"auditor"'], self::API_KEY), '\Formyl\Model\ApiKey');
        self::assertInstanceOf(ApiKey::class, $key);
        self::assertSame(ApiKey::CREATED_BY_ROLE_UNKNOWN_DEFAULT_OPEN_API, $key->getCreatedByRole());
        self::assertSame([Scope::READ, Scope::UNKNOWN_DEFAULT_OPEN_API], $key->getScopes());

        // An inline enum (a score's source), and a list of one (a refused comparison's narrowWith).
        $score = self::decode(str_replace(['VALUE', '"upload"'], ['1', '"a_later_source"'], self::SCORE), '\Formyl\Model\Score');
        self::assertInstanceOf(Score::class, $score);
        self::assertSame(Score::SOURCE_UNKNOWN_DEFAULT_OPEN_API, $score->getSource());
        $refused = self::decode('{"error":"comparison_too_large","narrowWith":["scorer","a_later_narrowing"]}', '\Formyl\Model\ComparisonRefused');
        self::assertInstanceOf(ComparisonRefused::class, $refused);
        self::assertSame(['scorer', ComparisonRefused::NARROW_WITH_UNKNOWN_DEFAULT_OPEN_API], $refused->getNarrowWith());
    }

    /**
     * Schemas the spec closes against unknown request fields are open in the SDK's input (downlevel drops
     * additionalProperties: false): a prompt's model gaining a setting, a message a hint, a price's rates a kind.
     */
    public function testReadsAPromptVersionWhoseModelGainedASettingAndRatesThatGainedAKind(): void
    {
        $version = self::decode('{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","promptId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",'
            . '"name":"support","version":3,"kind":"chat","messages":[{"role":"user","content":"hi",'
            . '"cacheHint":"later"}],"variables":[],"model":{"provider":"anthropic","model":"m",'
            . '"temperature":0.2,"reasoningEffort":"high"},"note":null,"authorMemberId":null,'
            . '"authorKeyId":null,"createdAt":"2026-01-01T00:00:00Z"}', '\Formyl\Model\PromptVersion');
        self::assertInstanceOf(PromptVersion::class, $version);
        self::assertSame('m', $version->getModel()->getModel());
        self::assertSame(0.2, $version->getModel()->getTemperature());
        self::assertSame(3, $version->getVersion());
        self::assertSame('hi', ($version->getMessages() ?? [])[0]->getContent());

        $rates = self::decode('{"inputPerMTok":3,"outputPerMTok":15,"audioInputPerMTok":40}', '\Formyl\Model\Rates');
        self::assertInstanceOf(Rates::class, $rates);
        self::assertSame([3.0, 15.0], [$rates->getInputPerMTok(), $rates->getOutputPerMTok()]);
    }

    public function testReadsTimesAsDateTimesWithTheirFraction(): void
    {
        $key = self::decode(str_replace(['SCOPES', 'ROLE', '"lastUsedAt":null'], ['[]', 'null', '"lastUsedAt":"2026-01-01T00:00:01.25Z"'], self::API_KEY), '\Formyl\Model\ApiKey');
        self::assertInstanceOf(ApiKey::class, $key);
        $used = $key->getLastUsedAt();
        self::assertInstanceOf(\DateTime::class, $used);
        self::assertSame('2026-01-01T00:00:01.250000+00:00', $used->format('Y-m-d\TH:i:s.uP'));
    }

    public function testReadsAGrownAnswerThroughAnOperationFromTheWire(): void
    {
        $body = str_replace(
            ['SOURCE', 'STATUS', '"promptVersionId":null'],
            ['sdk', 'queued_in_a_later_minor', '"promptVersionId":null,"outputs":{"total":3,"completed":3,"errors":1,"later":0}'],
            self::RUN,
        );
        self::api()->answering(200, $body);
        $run = $this->client()->getRun('01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f');

        self::assertInstanceOf(RunDetail::class, $run);
        self::assertSame(RunStatus::UNKNOWN_DEFAULT_OPEN_API, $run->getStatus());
        self::assertSame(RunSource::SDK, $run->getSource());
        self::assertNull($run->getPromptVersionId());
        self::assertSame(1, $run->getOutputs()->getErrors());
        self::assertEquals(new \DateTime('2026-01-01T00:00:00Z'), $run->getStartedAt());
    }
}
