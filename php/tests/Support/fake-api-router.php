<?php

// The fake API's router, for PHP's built-in web server (`php -S 127.0.0.1:<port> fake-api-router.php`, started by
// FakeApi): it keeps each request it is sent, as a line of requests.jsonl, and answers with the first of the rules in
// rules.json whose path is the request's (without its query), or which names none. Both files are in the directory
// FAKE_API_DIR names.

declare(strict_types=1);

$dir = (string) getenv('FAKE_API_DIR');

$headers = [];
foreach (getallheaders() as $name => $value) {
    $headers[strtolower($name)] = $value;
}
$uri = is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : '/';
$request = [
    'verb' => is_string($_SERVER['REQUEST_METHOD'] ?? null) ? $_SERVER['REQUEST_METHOD'] : 'GET',
    'path' => $uri,
    'headers' => $headers,
    'body' => base64_encode((string) file_get_contents('php://input')),
];
file_put_contents($dir . '/requests.jsonl', json_encode($request, JSON_THROW_ON_ERROR) . "\n", FILE_APPEND | LOCK_EX);

/** @var list<array{path: ?string, status: int, headers: array<string, string>, body: string}> $rules */
$rules = json_decode((string) file_get_contents($dir . '/rules.json'), true, 512, JSON_THROW_ON_ERROR);
$path = (string) parse_url($uri, PHP_URL_PATH);
foreach ($rules as $rule) {
    if ($rule['path'] !== null && $rule['path'] !== $path) {
        continue;
    }
    http_response_code($rule['status']);
    header('Content-Type: application/json');
    foreach ($rule['headers'] as $name => $value) {
        header($name . ': ' . $value);
    }
    header('Connection: close');
    echo base64_decode($rule['body'], true);
    return true;
}

http_response_code(500);
header('Content-Type: text/plain');
echo 'FakeApi: no rule answers ' . $path;
return true;
