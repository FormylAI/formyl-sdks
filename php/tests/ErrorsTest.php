<?php

declare(strict_types=1);

namespace Formyl\Tests;

use Formyl\ApiException;
use Formyl\Client;
use Formyl\Model\CreateRunRequest;
use Formyl\Model\ErrorBody;
use Formyl\Model\FinishRunRequest;
use Formyl\Model\NewScore;
use Formyl\Model\RunLimit;
use Formyl\Model\SetEmailChoiceRequest;
use Formyl\ObjectSerializer;
use Formyl\Tests\Support\FakeApi;

/**
 * An answer that isn't a success throws Formyl\ApiException, read by its HTTP status (getCode()), never by its body's
 * shape: its response object is the type the API documents for that status, and its body is as sent. And a request
 * gives nothing required a default: a parameter left out is refused before anything is sent, a body's field left out
 * isn't sent.
 */
final class ErrorsTest extends TestCase
{
    private const DATASET = '00000000-0000-4000-8000-000000000000';

    private static function runRequest(): CreateRunRequest
    {
        return new CreateRunRequest(['project' => 'support', 'dataset' => self::DATASET, 'version' => 2,
            'name' => 'nightly', 'source' => 'sdk']);
    }

    private function raised(callable $call): ApiException
    {
        try {
            $call();
        } catch (ApiException $e) {
            return $e;
        }
        self::fail('no ApiException was thrown');
    }

    public function testIsA404WithTheErrorsCodeInItsBody(): void
    {
        self::api()->answering(404, '{"error":"not_found","message":"No such dataset."}');
        $error = $this->raised(fn () => $this->client()->getDataset(self::DATASET));

        self::assertSame(404, $error->getCode());
        $body = $error->getResponseObject();
        self::assertInstanceOf(ErrorBody::class, $body);
        self::assertSame('not_found', $body->getError());
        self::assertSame('{"error":"not_found","message":"No such dataset."}', $error->getResponseBody());
        self::assertSame('/v1/datasets/' . self::DATASET, self::api()->request()['path']);
    }

    public function testIsA401WhenTheKeyIsRefused(): void
    {
        self::api()->answering(401, '{"error":"unauthorized"}');
        self::assertSame(401, $this->raised(fn () => $this->client()->getMe())->getCode());
    }

    public function testIsA413FromCreateRunItsRunLimitTheResponseObject(): void
    {
        self::api()->answering(413, '{"error":"metadata_too_large","limit":65536}');
        $error = $this->raised(fn () => $this->client()->createRun(self::runRequest()));

        self::assertSame(413, $error->getCode());
        $limit = $error->getResponseObject();
        self::assertInstanceOf(RunLimit::class, $limit);
        self::assertSame(RunLimit::ERROR_METADATA_TOO_LARGE, $limit->getError());
        self::assertSame(65536, $limit->getLimit());
    }

    public function testIsDecidedByTheStatusNotByTheBodysShape(): void
    {
        self::api()->answering(404, '{"error":"metadata_too_large","limit":65536}');
        $error = $this->raised(fn () => $this->client()->createRun(self::runRequest()));
        self::assertSame(404, $error->getCode());
        self::assertInstanceOf(ErrorBody::class, $error->getResponseObject());
    }

    public function testIsStillTheStatusAndTheBodyForAStatusTheOperationDoesntListOrABodyOfNoJson(): void
    {
        self::api()->answering(502, 'Bad gateway', ['Content-Type' => 'text/plain']);
        $error = $this->raised(fn () => $this->client()->getMe());
        self::assertSame([502, 'Bad gateway', null], [$error->getCode(), $error->getResponseBody(), $error->getResponseObject()]);
    }

    public function testIsAnApiExceptionWithStatus0WhenTheApiCantBeReached(): void
    {
        $client = new Client(apiKey: FakeApi::TEST_KEY, baseUrl: 'http://127.0.0.1:' . FakeApi::freePort());
        $error = $this->raised(fn () => $client->getMe());
        self::assertSame(0, $error->getCode());
        self::assertNull($error->getResponseBody());
    }

    public function testRefusesARequiredParameterLeftOutBeforeAnythingIsSent(): void
    {
        $client = $this->client();
        $calls = [
            'dataset_id' => fn () => $client->getDataset(null), // @phpstan-ignore argument.type (left out on purpose)
            'create_run_request' => fn () => $client->createRun(null), // @phpstan-ignore argument.type (left out on purpose)
        ];
        foreach ($calls as $name => $call) {
            try {
                $call();
                self::fail('no exception for ' . $name);
            } catch (\InvalidArgumentException $e) {
                self::assertStringContainsString($name, $e->getMessage());
            }
        }
        self::assertSame([], self::api()->requests());
    }

    /**
     * A request's required fields have no default: one left out isn't sent (the API refuses the request, 400 naming it),
     * and valid() says so first; it is never sent as a value the caller didn't choose. An optional field left out isn't
     * sent, except where the spec gives the API's own default (createRun's trials, 1; a case's source, upload), which is
     * then sent as that same value.
     */
    public function testNeverGivesARequiredFieldADefault(): void
    {
        foreach (['dataset', 'version', 'name', 'source'] as $field) {
            $fields = ['project' => 'support', 'dataset' => self::DATASET, 'version' => 2, 'name' => 'nightly', 'source' => 'sdk'];
            unset($fields[$field]);
            $request = new CreateRunRequest($fields);
            self::assertArrayNotHasKey($field, (array) ObjectSerializer::sanitizeForSerialization($request));
            self::assertFalse($request->valid(), $field);
        }
        foreach ([new FinishRunRequest(), new SetEmailChoiceRequest(),
            new NewScore(['case_key' => 'c1', 'trial' => 1, 'value' => 1])] as $request) {
            self::assertFalse($request->valid(), $request::class);
        }
        self::assertSame([], (array) ObjectSerializer::sanitizeForSerialization(new FinishRunRequest()));
        self::assertSame([], (array) ObjectSerializer::sanitizeForSerialization(new SetEmailChoiceRequest()));

        $sent = (array) ObjectSerializer::sanitizeForSerialization(self::runRequest());
        self::assertSame(['project', 'dataset', 'version', 'name', 'trials', 'source'], array_keys($sent));
        self::assertSame(1, $sent['trials']);
    }

    public function testRefusesAKnownBadValueForAnEnumClassBeforeSending(): void
    {
        $request = self::runRequest();
        $request->setSource('not-a-source'); // @phpstan-ignore argument.type (an enum's value is its string; this one isn't one)
        $this->expectException(\InvalidArgumentException::class);
        $this->client()->createRun($request);
    }
}
