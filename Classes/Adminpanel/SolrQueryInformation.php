<?php

declare(strict_types=1);

namespace Subugoe\Find\Adminpanel;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Subugoe\Find\Service\SolrQueryCollector;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Adminpanel\ModuleApi\AbstractSubModule;
use TYPO3\CMS\Adminpanel\ModuleApi\DataProviderInterface;
use TYPO3\CMS\Adminpanel\ModuleApi\ModuleData;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;

#[Autoconfigure(public: true)]
class SolrQueryInformation extends AbstractSubModule implements DataProviderInterface
{
    public function __construct(
        private readonly ViewFactoryInterface $viewFactory,
        private readonly SolrQueryCollector $queryCollector,
    ) {}

    public function getIdentifier(): string
    {
        return 'find_solr_queries';
    }

    public function getLabel(): string
    {
        return $this->getLanguageService()->sL(
            'find.be:adminpanel.queries'
        );
    }

    public function getDataToStore(ServerRequestInterface $request, ResponseInterface $response): ModuleData
    {
        $queries = $this->queryCollector->getQueries();

        return new ModuleData([
            'connection'   => $this->queryCollector->getConnection(),
            'queries'      => $queries,
            'totalQueries' => count($queries),
            'totalTime'    => $this->queryCollector->getTotalTime(),
        ]);
    }

    public function getContent(ModuleData $data): string
    {
        $viewFactoryData = new ViewFactoryData(
            templateRootPaths: ['EXT:find/Resources/Private/Templates/Adminpanel/'],
            partialRootPaths: ['EXT:adminpanel/Resources/Private/Partials/'],
            layoutRootPaths: ['EXT:adminpanel/Resources/Private/Layouts/'],
        );
        $view = $this->viewFactory->create($viewFactoryData);
        $view->assignMultiple($data->getArrayCopy());
        $view->assign('languageKey', $this->getBackendUser()->user['lang'] ?? null);

        return $view->render('SolrQueryInformation');
    }
}
