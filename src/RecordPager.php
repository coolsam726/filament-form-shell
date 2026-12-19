<?php

declare(strict_types=1);

namespace Coolsam\FormShell;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RecordPager
{
    /**
     * @return array{position: int, total: int, previous: int|string|null, next: int|string|null}
     */
    public static function locate(Model $record, Builder $query): array
    {
        $ids = $query
            ->clone()
            ->pluck($record->getKeyName())
            ->map(fn (mixed $id): int|string => is_numeric($id) ? (int) $id : (string) $id)
            ->values()
            ->all();

        $current = $record->getKey();
        $index = array_search($current, $ids, true);

        $total = count($ids);

        if ($index === false || $total === 0) {
            return [
                'position' => 1,
                'total' => max(1, $total),
                'previous' => null,
                'next' => null,
            ];
        }

        return [
            'position' => $index + 1,
            'total' => $total,
            'previous' => $ids[$index - 1] ?? null,
            'next' => $ids[$index + 1] ?? null,
        ];
    }
}
