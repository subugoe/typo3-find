<?php
declare(strict_types=1);
namespace Subugoe\Find\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Fluid\View\StandaloneView;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class TemplateRenderTempTest extends UnitTestCase
{
    #[Test]
    public function solrPanelTemplateRenders(): void
    {
        $view = GeneralUtility::makeInstance(StandaloneView::class);
        $view->setTemplatePathAndFilename('EXT:find/Resources/Private/Templates/Adminpanel/SolrQueryInformation.html');
        $view->assignMultiple([
            'languageKey' => 'en',
            'connection' => ['name' => 'default', 'scheme' => 'http', 'host' => 'solr', 'port' => '8983', 'path' => '/solr', 'core' => 'find', 'timeout' => '5'],
            'queries' => [[
                'handler' => 'select', 'query' => 'title:Gauss', 'filters' => ['type:book'],
                'params' => ['q' => 'title:Gauss', 'rows' => '10'], 'numFound' => 7, 'qTime' => 4,
                'status' => 200, 'core' => 'find', 'time' => 12.34,
            ]],
            'totalQueries' => 1,
            'totalTime' => 12.34,
        ]);
        $html = $view->render();
        self::assertStringContainsString('title:Gauss', $html);
        self::assertStringContainsString('solr:8983', $html);
    }
}
