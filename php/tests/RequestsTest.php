<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\ApiException;
use Formyl\Model\CompletedOutput;
use Formyl\Model\CompleteOutputsRequest;
use Formyl\Model\CreateDatasetRequest;

/**
 * What a call sends: its body as the API's JSON, times in RFC 3339 (in the body and in the query; a \DateTime or a
 * \DateTimeImmutable), a list in the query as its key repeated, and a boolean in the query as true or false.
 */
final class RequestsTest extends TestCase
{
    private const RUN = '01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f';

    public function testSendsABodysTimesInRfc3339InUtcWithAFractionOnlyWhenThereIsOne(): void
    {
        self::api()->answering(200, '{"outputs":[]}');
        $started = new \DateTime('2026-01-01T00:00:00Z');
        $outputs = [
            new CompletedOutput(['case_key' => 'c1', 'trial' => 1, 'status' => 'ok', 'outcome' => 4,
                'started_at' => $started, 'finished_at' => new \DateTimeImmutable('2026-01-01T00:00:01.5Z'),
                'metrics' => ['latency_ms' => 12]]),
            new CompletedOutput(['case_key' => 'c2', 'trial' => 1, 'status' => CompletedOutput::STATUS_ERROR,
                'error' => 'timeout', 'started_at' => new \DateTime('2026-01-01T01:00:00+01:00'),
                'finished_at' => new \DateTimeImmutable('2026-01-01T00:00:30Z')]),
        ];
        $this->client()->completeOutputs(self::RUN, 'test-idempotency-1', new CompleteOutputsRequest(['outputs' => $outputs]));

        $request = self::api()->request();
        self::assertSame(['PUT', '/v1/runs/' . self::RUN . '/outputs'], [$request['verb'], $request['path']]);
        self::assertSame('test-idempotency-1', $request['headers']['idempotency-key']);
        self::assertSame('application/json', $request['headers']['content-type']);
        self::assertSame(
            ['outputs' => [
                ['caseKey' => 'c1', 'trial' => 1, 'outcome' => 4, 'status' => 'ok', 'startedAt' => '2026-01-01T00:00:00Z',
                    'finishedAt' => '2026-01-01T00:00:01.500000Z', 'metrics' => ['latency_ms' => 12]],
                ['caseKey' => 'c2', 'trial' => 1, 'status' => 'error', 'error' => 'timeout',
                    'startedAt' => '2026-01-01T00:00:00Z', 'finishedAt' => '2026-01-01T00:00:30Z'],
            ]],
            json_decode($request['body'], true),
        );
        self::assertSame('+01:00', $outputs[1]->getStartedAt()->format('P'), "the caller's time isn't changed");
    }

    public function testSendsATimeInTheQueryInRfc3339(): void
    {
        self::api()->answering(404, '{"error":"not_found"}');
        $from = new \DateTimeImmutable('2026-01-01T01:00:00+01:00');
        try {
            // The generated docblocks name \DateTime; ObjectSerializer sends any \DateTimeInterface.
            $this->client()->getOverview(from: $from, to: $from->modify('+1 hour')); // @phpstan-ignore argument.type, argument.type
            self::fail('no exception');
        } catch (ApiException $e) {
            self::assertSame(404, $e->getCode());
        }
        self::assertSame(
            '/v1/overview?from=2026-01-01T00%3A00%3A00Z&to=2026-01-01T01%3A00%3A00Z&bucket=hour',
            self::api()->request()['path'],
        );
    }

    public function testSendsAListInTheQueryAsItsKeyRepeatedAsTheApiReadsIt(): void
    {
        self::api()->answering(404, '{"error":"not_found"}');
        $runs = array_map(static fn (string $end): string => '01a24468-bca6-7d6e-9c1f-3a5b7c9d0e' . $end, ['1f', '20', '21']);
        try {
            $this->client()->getComparison($runs[0], [$runs[1], $runs[2]]);
            self::fail('no exception');
        } catch (ApiException $e) {
            self::assertSame(404, $e->getCode());
        }
        self::assertSame(
            "/v1/comparisons?baseline={$runs[0]}&candidate={$runs[1]}&candidate={$runs[2]}&metrics=all",
            self::api()->request()['path'],
        );
    }

    /** The API reads a boolean in the query as `true` or `false`, and refuses `1` or `0` (400). */
    public function testSendsABooleanInTheQueryAsTrueOrFalse(): void
    {
        self::api()->answering(200, '{"scorers":[],"nextCursor":null}');
        $this->client()->listScorers('support');
        $this->client()->listScorers('support', archived: true);
        self::assertSame(
            ['/v1/scorers?project=support&archived=false&limit=100', '/v1/scorers?project=support&archived=true&limit=100'],
            array_column(self::api()->requests(), 'path'),
        );
    }

    public function testSendsARequestsOptionalFieldsOnlyWhenGivenAndANullItWasGivenAsNull(): void
    {
        self::api()->answering(404, '{"error":"not_found"}');
        foreach ([['project' => 'support', 'name' => 'd'], ['project' => 'support', 'name' => 'd', 'description' => null]] as $fields) {
            try {
                $this->client()->createDataset(new CreateDatasetRequest($fields));
                self::fail('no exception');
            } catch (ApiException $e) {
                self::assertSame(404, $e->getCode());
            }
        }
        self::assertSame(
            [['project' => 'support', 'name' => 'd'], ['project' => 'support', 'name' => 'd', 'description' => null]],
            array_map(static fn (array $r): mixed => json_decode($r['body'], true), self::api()->requests()),
        );
    }
}
