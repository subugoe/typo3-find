<?php

declare(strict_types=1);

namespace Subugoe\Find\Updates;

#[\TYPO3\CMS\Core\Attribute\UpgradeWizard('subugoeFindCTypeMigration')]
final class SubugoeFindCTypeMigration extends \TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate "Subugoe Find" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "Subugoe Find" plugins are now registered as content element. Update migrates existing records and backend user permissions.';
    }

    /**
     * This must return an array containing the "list_type" to "CType" mapping
     *
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'find_find' => 'find_find',
        ];
    }
}
