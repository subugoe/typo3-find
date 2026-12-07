<?php

declare(strict_types=1);

namespace Subugoe\Find\Adminpanel;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Adminpanel\ModuleApi\AbstractModule;
use TYPO3\CMS\Adminpanel\ModuleApi\ShortInfoProviderInterface;

#[Autoconfigure(public: true)]
class SolrModule extends AbstractModule implements ShortInfoProviderInterface
{
    public function getIdentifier(): string
    {
        return 'find_solr';
    }

    public function getIconIdentifier(): string
    {
        return 'actions-search';
    }

    public function getLabel(): string
    {
        return $this->getLanguageService()->sL(
            'LLL:EXT:find/Resources/Private/Language/locallang_be.xlf:adminpanel.module.label'
        );
    }

    public function getShortInfo(): string
    {
        $submodule = $this->subModules['find_solr_queries'] ?? null;

        if ($submodule === null || !isset($this->moduleData[$submodule])) {
            return '';
        }

        $data = $this->moduleData[$submodule];

        return sprintf(
            '%d · %s ms',
            $data['totalQueries'] ?? 0,
            number_format((float)($data['totalTime'] ?? 0), 1)
        );
    }
}
