<?php

declare(strict_types=1);

namespace Formyl;

use Formyl\Api\DefaultApi;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\RequestOptions;

/**
 * formyl's public API client: the generated Formyl\Api\DefaultApi, every operation of the API a method (getMe,
 * listProjects, createRun …, each with its WithHttpInfo and Async variants), sending the key as
 * `Authorization: Bearer <key>` and `User-Agent: formyl-php/<version>` to the API's address.
 *
 *     $client = Formyl\Client::fromEnv();                       // FORMYL_API_KEY and FORMYL_API_URL
 *     $client = new Formyl\Client(apiKey: $key, baseUrl: 'https://api.formyl.ai');
 *
 * Its configuration (getConfig()) is its own, never the generator's global Configuration::getDefaultConfiguration(),
 * and holds the key only as a \SensitiveParameterValue, so neither var_dump, print_r nor var_export of the client or
 * its configuration shows it, and a failing constructor's trace doesn't either (#[\SensitiveParameter]). Its HTTP
 * client follows no redirect, so the key goes to the API's address only.
 */
final class Client extends DefaultApi
{
    /** The SDK's version (VERSION), named in its user agent. */
    public const VERSION = '0.1.0';

    /** The API, when neither baseUrl nor FORMYL_API_URL names another. */
    public const DEFAULT_API_URL = 'https://api.formyl.ai';

    /** A key is sent in an HTTP header: printable ASCII, no space. */
    private const KEY = '/^[\x21-\x7e]+$/D';

    private readonly string $baseUrl;

    /**
     * The client, given its key and the API's address in code.
     *
     * @param string $apiKey an API key of the workspace (the console makes one on its API keys page)
     * @param string $baseUrl the API's address: https://api.formyl.ai unless you run your own
     *
     * @throws \InvalidArgumentException naming apiKey or baseUrl when it can't be used (never showing the key)
     */
    public function __construct(#[\SensitiveParameter] string $apiKey, string $baseUrl = self::DEFAULT_API_URL)
    {
        $key = new \SensitiveParameterValue(self::checkKey($apiKey, 'apiKey'));
        $this->baseUrl = self::checkUrl($baseUrl, 'baseUrl');

        $config = new class ($key) extends Configuration {
            public function __construct(private readonly \SensitiveParameterValue $key)
            {
                parent::__construct();
            }

            /** The client's key, as the generated operations read it. */
            public function getAccessToken(): string
            {
                $key = $this->key->getValue();
                \assert(\is_string($key));

                return $key;
            }

            /** @param string $accessToken */
            public function setAccessToken($accessToken): never
            {
                throw new \LogicException('A Formyl\Client keeps the key it was made with: make another client for another key');
            }
        };
        $config->setHost($this->baseUrl);
        $config->setUserAgent('formyl-php/' . self::VERSION);

        parent::__construct(new HttpClient([RequestOptions::ALLOW_REDIRECTS => false]), $config);
    }

    /**
     * The client, made from the environment: FORMYL_API_KEY, an API key of the workspace (required), and
     * FORMYL_API_URL, the API's address (https://api.formyl.ai when unset or empty).
     *
     * @throws \InvalidArgumentException naming the variable when it is missing or can't be used (never showing the key)
     */
    public static function fromEnv(): self
    {
        $key = getenv('FORMYL_API_KEY');
        $url = getenv('FORMYL_API_URL');

        return new self(
            self::checkKey($key === false ? null : $key, 'FORMYL_API_KEY'),
            $url === false || $url === '' ? self::DEFAULT_API_URL : self::checkUrl($url, 'FORMYL_API_URL'),
        );
    }

    /** The API's address, as requests are sent to it (no trailing slash). */
    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * What var_dump and print_r show of the client: its key redacted.
     *
     * @return array{baseUrl: string, apiKey: string, userAgent: string}
     */
    public function __debugInfo(): array
    {
        return ['baseUrl' => $this->baseUrl, 'apiKey' => '[redacted]', 'userAgent' => 'formyl-php/' . self::VERSION];
    }

    /** The key, or an error naming where it came from that never shows it. */
    private static function checkKey(#[\SensitiveParameter] ?string $key, string $source): string
    {
        if ($key === null || $key === '') {
            throw new \InvalidArgumentException(sprintf(
                '%s is %s: give an API key of your workspace (the console makes one on its API keys page)',
                $source,
                $key === null ? 'not set' : 'empty',
            ));
        }
        if (preg_match(self::KEY, $key) !== 1) {
            throw new \InvalidArgumentException($source . " isn't an API key: a key is printable ASCII with no space");
        }

        return $key;
    }

    /**
     * The URL without its trailing slash, or an error naming where it came from: an http or https URL with a host and
     * a port, and nothing a request's URL can't carry or mustn't (a user, a query, a fragment, a space).
     */
    private static function checkUrl(string $url, string $source): string
    {
        $parts = preg_match('/[\x00-\x20\x7f]/', $url) === 1 ? false : parse_url($url);
        $ok = \is_array($parts)
            && \in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && ($parts['host'] ?? '') !== ''
            && (!isset($parts['port']) || $parts['port'] >= 1) // parse_url refuses a port past 65535
            && !isset($parts['user']) && !isset($parts['pass'])
            && !str_contains($url, '?') && !str_contains($url, '#');
        if (!$ok) {
            throw new \InvalidArgumentException($source . " isn't the API's address: give an http or https URL with a "
                . 'host, and no user, query or fragment (https://api.formyl.ai unless you run your own)');
        }

        return rtrim($url, '/');
    }
}
