<?php

use Subugoe\Find\Adminpanel\SolrModule;
use Subugoe\Find\Adminpanel\SolrQueryInformation;
use Subugoe\Find\Controller\SearchController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || exit;

$autoexec = static function (): void {
    ExtensionUtility::configurePlugin(
        'Find',
        'Find',
        [
            SearchController::class => 'index, detail, suggest',
        ],
        [
            SearchController::class => 'index, detail, suggest',
        ],
        ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
    );

    $GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['adminpanel']['modules']['find_solr'] = [
        'module'     => SolrModule::class,
        'after'      => ['debug'],
        'submodules' => [
            'find_solr_queries' => [
                'module' => SolrQueryInformation::class,
            ],
        ],
    ];
};
$autoexec();
unset($autoexec);
