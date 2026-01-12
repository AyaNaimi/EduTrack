<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait CursorPaginateable
{
    /**
     * Apply cursor-based pagination to the query.
     */
    public function cursorPaginate(Builder $query, Request $request, int $perPage = 50): array
    {
        $perPage = min($request->get('per_page', $perPage), 500);
        $cursor = $request->get('cursor');

        // Get sort field and direction
        $sortField = $request->get('sort', 'id');
        $sortDirection = $request->get('direction', 'asc');

        // Validate sort field to prevent SQL injection
        $allowedSortFields = $this->getAllowedSortFields();
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'id';
        }

        // Build the query with cursor
        if ($cursor) {
            $cursorData = json_decode(base64_decode($cursor), true);
            if ($cursorData && isset($cursorData[$sortField])) {
                $operator = $sortDirection === 'desc' ? '<' : '>';
                $query->where($sortField, $operator, $cursorData[$sortField]);
            }
        }

        // Add order by for consistent results
        $query->orderBy($sortField, $sortDirection);

        // Eager load relationships if specified
        if ($request->has('with')) {
            $with = explode(',', $request->get('with'));
            $query->with($with);
        }

        // Select specific columns if requested
        if ($request->has('columns')) {
            $columns = explode(',', $request->get('columns'));
            $query->select(array_merge(['id'], $columns));
        }

        // Execute query with one extra item to check for next page
        $items = $query->limit($perPage + 1)->get();

        // Determine if there are more results
        $hasMore = $items->count() > $perPage;
        if ($hasMore) {
            $items = $items->take($perPage);
        }

        // Generate next cursor
        $nextCursor = null;
        if ($hasMore && $lastItem = $items->last()) {
            $nextCursor = base64_encode(json_encode([$sortField => $lastItem->$sortField]));
        }

        return [
            'data' => $items,
            'meta' => [
                'current_cursor' => $cursor,
                'next_cursor' => $nextCursor,
                'per_page' => $perPage,
                'has_more' => $hasMore,
                'sort' => $sortField,
                'direction' => $sortDirection,
            ],
        ];
    }

    /**
     * Get the allowed sort fields for this model.
     */
    protected function getAllowedSortFields(): array
    {
        return ['id', 'created_at', 'updated_at'];
    }
}
