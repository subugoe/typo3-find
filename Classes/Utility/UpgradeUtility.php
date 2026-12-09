<?php

declare(strict_types=1);

namespace Subugoe\Find\Utility;

class UpgradeUtility
{
    public static function handleSolariumUpgrade(array $connectionSettings): array
    {
        trigger_error('Please read the upgrading instructions at https://github.com/subugoe/typo3-find/blob/main/UPGRADING.md', E_USER_DEPRECATED);

        if (str_contains((string)$connectionSettings['path'], '/solr/')) {
            $connectionSettings['core'] = str_replace('/solr/', '', $connectionSettings['path']);
            $connectionSettings['core'] = str_replace('/', '', $connectionSettings['core']);
            $connectionSettings['path'] = '/';
        } elseif (empty($connectionSettings['core'])) {
            // Solarium 7 needs an explicit core: take the last path segment as core.
            $segments = array_filter(explode('/', trim((string)$connectionSettings['path'], '/')));
            if ($segments !== []) {
                $connectionSettings['core'] = (string)array_pop($segments);
                $connectionSettings['path'] = '/' . implode('/', $segments) . '/';
            }
        }

        return $connectionSettings;
    }
}
