<?php

namespace App\Service\Learning360\UtilityLink;

readonly class LinkDifferentialCalculator
{
    public function diff(array $current, array $target): array
    {
        $toAdd = [];
        $toRemove = [];
        $toEdit = [];

        $currentMap = \array_column(array: $current, column_key: 'url', index_key: 'type');
        $targetMap = \array_column(array: $target, column_key: 'url', index_key: 'type');

        foreach ($targetMap as $type => $url) {
            if (!isset($currentMap[$type])) {
                $toAdd[] = ['type' => $type, 'url' => $url];
            } elseif ($currentMap[$type] !== $url) {
                $toEdit[] = ['type' => $type, 'url' => $url];
            }
        }

        foreach ($currentMap as $type => $url) {
            if (!isset($targetMap[$type])) {
                $toRemove[] = ['type' => $type, 'url' => $url];
            }
        }

        return \compact('toAdd', 'toEdit', 'toRemove');
    }
}
