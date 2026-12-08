<?php

declare(strict_types=1);

namespace Formyl\Tests\Support;

/**
 * A fake of formyl's API on a loopback port: PHP's built-in web server, running fake-api-router.php in a process of
 * its own, so the client's requests go over the wire as they do to the API. It answers each request by the rules it was
 * last given (answer(), answering()), and keeps every request it was sent (requests()).
 */
final class FakeApi
{
    /** The key every test gives the client: not shaped like a formyl key. */
    public const TEST_KEY = 'test-not-a-key';

    /** @var resource */
    private $process;

    private function __construct(public readonly string $url, private readonly string $dir, mixed $process)
    {
        if (!is_resource($process)) {
            throw new \RuntimeException('FakeApi: the server did not start');
        }
        $this->process = $process;
    }

    /** A fake answering every request with a 200 and an empty JSON object, until it is told otherwise. */
    public static function start(): self
    {
        $dir = sys_get_temp_dir() . '/formyl-fake-api-' . bin2hex(random_bytes(8));
        if (!mkdir($dir, 0700)) {
            throw new \RuntimeException('FakeApi: no directory ' . $dir);
        }
        $port = self::freePort();
        $env = getenv();
        $env['FAKE_API_DIR'] = $dir;
        unset($env['FORMYL_API_KEY'], $env['FORMYL_API_URL']);
        $process = proc_open(
            [PHP_BINARY, '-n', '-d', 'variables_order=EGPCS', '-S', '127.0.0.1:' . $port, __DIR__ . '/fake-api-router.php'],
            [0 => ['file', '/dev/null', 'r'], 1 => ['file', $dir . '/server.log', 'a'], 2 => ['file', $dir . '/server.log', 'a']],
            $pipes,
            $dir,
            $env,
        );
        $api = new self('http://127.0.0.1:' . $port, $dir, $process);
        $api->answering(200, '{}');
        $api->waitUntilListening($port);

        return $api;
    }

    /**
     * Answers each request with the first rule whose path (without the query) is the request's, or which names none.
     *
     * @param list<array{path?: ?string, status: int, body: string, headers?: array<string, string>}> $rules
     */
    public function answer(array $rules): void
    {
        $normal = [];
        foreach ($rules as $rule) {
            $normal[] = [
                'path' => $rule['path'] ?? null,
                'status' => $rule['status'],
                'headers' => $rule['headers'] ?? [],
                'body' => base64_encode($rule['body']),
            ];
        }
        file_put_contents($this->dir . '/rules.json.new', json_encode($normal, JSON_THROW_ON_ERROR));
        rename($this->dir . '/rules.json.new', $this->dir . '/rules.json');
    }

    /**
     * Answers every request with one status and body (JSON, unless the headers say otherwise).
     *
     * @param array<string, string> $headers
     */
    public function answering(int $status, string $body, array $headers = []): void
    {
        $this->answer([['status' => $status, 'body' => $body, 'headers' => $headers]]);
    }

    /**
     * The requests received so far, oldest first. Each is kept before it is answered, so a call's request is here
     * once the call returns.
     *
     * @return list<array{verb: string, path: string, headers: array<string, string>, body: string}>
     */
    public function requests(): array
    {
        $file = $this->dir . '/requests.jsonl';
        if (!is_file($file)) {
            return [];
        }
        $requests = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            /** @var array{verb: string, path: string, headers: array<string, string>, body: string} $request */
            $request = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
            $request['body'] = (string) base64_decode($request['body'], true);
            $requests[] = $request;
        }

        return $requests;
    }

    /**
     * The one request received so far, failing unless there is exactly one.
     *
     * @return array{verb: string, path: string, headers: array<string, string>, body: string}
     */
    public function request(): array
    {
        $requests = $this->requests();
        if (count($requests) !== 1) {
            throw new \RuntimeException('FakeApi: ' . count($requests) . ' requests, not one');
        }

        return $requests[0];
    }

    /** Forgets the requests received so far. */
    public function forget(): void
    {
        @unlink($this->dir . '/requests.jsonl');
    }

    public function stop(): void
    {
        proc_terminate($this->process);
        proc_close($this->process);
        foreach (glob($this->dir . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->dir);
    }

    /** A port no one listens on now (bound to port 0 and closed again). */
    public static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $code, $message);
        if ($socket === false) {
            throw new \RuntimeException('FakeApi: no free port: ' . $message);
        }
        $name = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        return (int) substr($name, (int) strrpos($name, ':') + 1);
    }

    private function waitUntilListening(int $port): void
    {
        $deadline = microtime(true) + 10;
        while (microtime(true) < $deadline) {
            $socket = @stream_socket_client('tcp://127.0.0.1:' . $port, $code, $message, 0.2);
            if ($socket !== false) {
                fclose($socket);

                return;
            }
            usleep(20_000);
        }
        $this->stop();
        throw new \RuntimeException('FakeApi: the server never listened on port ' . $port);
    }
}
