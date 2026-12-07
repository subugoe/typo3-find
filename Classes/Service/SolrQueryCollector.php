<?php

declare(strict_types=1);

namespace Subugoe\Find\Service;

use Solarium\Core\Client\Request;
use Solarium\Core\Event\PostExecuteRequest;
use Solarium\Core\Event\PreExecuteRequest;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Gathers Solr requests of the current process for the TYPO3 admin panel.
 *
 * Solarium dispatches its events through TYPO3's PSR-14 dispatcher, so the
 * listener attributes below see every request without touching the provider.
 */
class SolrQueryCollector
{
    private const int MAX_QUERIES = 50;

    private array $connection = [];

    private array $queries = [];

    private array $startTimes = [];

    public function setConnection(string $name, array $options): void
    {
        $this->connection = [
            'name'    => $name,
            'host'    => (string)($options['host'] ?? ''),
            'port'    => (string)($options['port'] ?? ''),
            'path'    => (string)($options['path'] ?? '/'),
            'scheme'  => (string)($options['scheme'] ?? 'http'),
            'core'    => (string)($options['core'] ?? ''),
            'timeout' => (string)($options['timeout'] ?? ''),
        ];
    }

    public function getConnection(): array
    {
        return $this->connection;
    }

    public function getQueries(): array
    {
        return $this->queries;
    }

    public function getTotalTime(): float
    {
        return array_sum(array_column($this->queries, 'time'));
    }

    #[AsEventListener(event: PreExecuteRequest::class)]
    public function beforeRequest(PreExecuteRequest $event): void
    {
        $this->startTimes[spl_object_id($event->getRequest())] = microtime(true);
    }

    #[AsEventListener(event: PostExecuteRequest::class)]
    public function afterRequest(PostExecuteRequest $event): void
    {
        $request   = $event->getRequest();
        $requestId = spl_object_id($request);
        $time      = isset($this->startTimes[$requestId])
            ? (microtime(true) - $this->startTimes[$requestId]) * 1000
            : 0.0;
        unset($this->startTimes[$requestId]);

        $params   = $request->getParams();
        $response = json_decode($event->getResponse()->getBody(), true);
        $endpoint = $event->getEndpoint();

        $this->queries[] = [
            'handler'  => $request->getHandler() ?: 'select',
            'query'    => $this->stringify($params['q'] ?? ''),
            'filters'  => $this->stringifyList($params['fq'] ?? []),
            'params'   => $this->stringifyParams($params),
            'rows'     => $this->stringify($params['rows'] ?? ''),
            'start'    => $this->stringify($params['start'] ?? ''),
            'numFound' => $response['response']['numFound'] ?? null,
            'qTime'    => $response['responseHeader']['QTime'] ?? null,
            'status'   => $event->getResponse()->getStatusCode(),
            'core'     => $endpoint->getCore() ?? '',
            'time'     => round($time, 2),
        ];

        if (count($this->queries) > self::MAX_QUERIES) {
            array_shift($this->queries);
        }
    }

    private function stringifyParams(array $params): array
    {
        $result = [];

        foreach ($params as $key => $value) {
            if (is_array($value)) {
                $result[$key] = implode(', ', $this->stringifyList($value));
            } elseif ($value !== null) {
                $result[$key] = (string)$value;
            }
        }

        return $result;
    }

    private function stringifyList(mixed $values): array
    {
        if (!is_array($values)) {
            return $values === null || $values === '' ? [] : [(string)$values];
        }

        return array_map(static fn(mixed $value): string => (string)$value, $values);
    }

    private function stringify(mixed $value): string
    {
        return is_array($value) ? implode(', ', $this->stringifyList($value)) : (string)($value ?? '');
    }
}
