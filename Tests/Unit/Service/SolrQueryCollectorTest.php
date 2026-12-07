<?php

declare(strict_types=1);

namespace Subugoe\Find\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\Test;
use Solarium\Core\Client\Endpoint;
use Solarium\Core\Client\Request;
use Solarium\Core\Client\Response;
use Solarium\Core\Event\PostExecuteRequest;
use Solarium\Core\Event\PreExecuteRequest;
use Subugoe\Find\Service\SolrQueryCollector;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class SolrQueryCollectorTest extends UnitTestCase
{
    #[Test]
    public function recordsConnectionAndRequestDetails(): void
    {
        $collector = new SolrQueryCollector();
        $collector->setConnection('default', ['host' => 'solr', 'port' => 8983, 'core' => 'find']);

        $request = new Request();
        $request->setHandler('select');
        $request->setParams(['q' => 'title:Gauss', 'fq' => ['type:book'], 'rows' => 10]);

        $response = new Response('{"responseHeader":{"QTime":4,"status":0},"response":{"numFound":7,"docs":[]}}', ['HTTP/1.1 200 OK']);

        $collector->beforeRequest(new PreExecuteRequest($request, new Endpoint()));
        $collector->afterRequest(new PostExecuteRequest($request, new Endpoint(), $response));

        $queries = $collector->getQueries();

        self::assertCount(1, $queries);
        self::assertSame('title:Gauss', $queries[0]['query']);
        self::assertSame(['type:book'], $queries[0]['filters']);
        self::assertSame('10', $queries[0]['params']['rows']);
        self::assertSame(7, $queries[0]['numFound']);
        self::assertSame(4, $queries[0]['qTime']);
        self::assertSame('default', $collector->getConnection()['name']);
        self::assertSame('find', $collector->getConnection()['core']);
        self::assertGreaterThanOrEqual(0.0, $collector->getTotalTime());
    }

    #[Test]
    public function requestWithoutStartEventIsStillRecordedWithZeroTime(): void
    {
        $collector = new SolrQueryCollector();
        $request   = new Request();
        $request->setHandler('admin/ping');

        $response = new Response('{"responseHeader":{"QTime":0,"status":0}}', ['HTTP/1.1 200 OK']);

        $collector->afterRequest(new PostExecuteRequest($request, new Endpoint(), $response));

        $queries = $collector->getQueries();

        self::assertCount(1, $queries);
        self::assertSame('admin/ping', $queries[0]['handler']);
        self::assertSame(0.0, $queries[0]['time']);
    }

    #[Test]
    public function keepsOnlyTheNewestFiftyRequests(): void
    {
        $collector = new SolrQueryCollector();

        for ($i = 0; $i < 51; $i++) {
            $request = new Request();
            $request->setParams(['q' => (string)$i]);
            $collector->afterRequest(new PostExecuteRequest($request, new Endpoint(), new Response('{}', ['HTTP/1.1 200 OK'])));
        }

        $queries = $collector->getQueries();

        self::assertCount(50, $queries);
        self::assertSame('1', $queries[0]['query']);
        self::assertSame('50', $queries[49]['query']);
    }
}
