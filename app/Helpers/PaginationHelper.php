<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class PaginationHelper
{
    /**
     * Default pagination sizes
     */
    public const DEFAULT_SIZE = 15;
    public const MAX_SIZE = 100;
    public const ALLOWED_SIZES = [5, 10, 15, 20, 25, 50, 100];

    /**
     * Apply pagination to a query builder with request parameters
     *
     * @param Builder $query - Eloquent query builder
     * @param Request $request - HTTP request
     * @param array $options - Pagination options
     * @return LengthAwarePaginator
     */
    public static function paginate(Builder $query, Request $request, array $options = []): LengthAwarePaginator
    {
        $defaultOptions = [
            'size' => self::DEFAULT_SIZE,
            'page_name' => 'page',
            'path' => $request->url(),
            'allow_size_override' => true,
            'max_size' => self::MAX_SIZE,
        ];

        $options = array_merge($defaultOptions, $options);

        // Get size from request with validation
        $size = self::getSizeFromRequest($request, $options);

        // Get current page
        $page = $request->get($options['page_name'], 1);

        // Apply pagination
        $paginated = $query->paginate($size, ['*'], $options['page_name'], $page);

        // Add query parameters to pagination links
        $paginated->appends($request->query());

        return $paginated;
    }

    /**
     * Quick pagination with standard settings
     *
     * @param Builder $query
     * @param Request $request
     * @param int $defaultSize
     * @return LengthAwarePaginator
     */
    public static function quickPaginate(Builder $query, Request $request, int $defaultSize = self::DEFAULT_SIZE): LengthAwarePaginator
    {
        return self::paginate($query, $request, ['size' => $defaultSize]);
    }

    /**
     * Cursor pagination for better performance on large datasets
     *
     * @param Builder $query
     * @param Request $request
     * @param array $options
     * @return \Illuminate\Pagination\CursorPaginator
     */
    public static function cursorPaginate(Builder $query, Request $request, array $options = [])
    {
        $defaultOptions = [
            'size' => self::DEFAULT_SIZE,
            'cursor_name' => 'cursor',
            'allow_size_override' => true,
        ];

        $options = array_merge($defaultOptions, $options);
        $size = self::getSizeFromRequest($request, $options);

        $paginated = $query->cursorPaginate($size, ['*'], $options['cursor_name']);
        $paginated->appends($request->query());

        return $paginated;
    }

    /**
     * Simple pagination (without total count for better performance)
     *
     * @param Builder $query
     * @param Request $request
     * @param array $options
     * @return \Illuminate\Pagination\Paginator
     */
    public static function simplePaginate(Builder $query, Request $request, array $options = []): Paginator
    {
        $defaultOptions = [
            'size' => self::DEFAULT_SIZE,
            'page_name' => 'page',
        ];

        $options = array_merge($defaultOptions, $options);
        $size = self::getSizeFromRequest($request, $options);

        $paginated = $query->simplePaginate($size, ['*'], $options['page_name']);
        $paginated->appends($request->query());

        return $paginated;
    }

    /**
     * Get validated size value from request
     *
     * @param Request $request
     * @param array $options
     * @return int
     */
    private static function getSizeFromRequest(Request $request, array $options): int
    {
        // Ensure max_size is set
        if (!isset($options['max_size'])) {
            $options['max_size'] = self::MAX_SIZE;
        }

        if (!$options['allow_size_override']) {
            return $options['size'];
        }

        // Check for 'size' parameter first (takes precedence), then 'per_page' as fallback
        // TODO: Deprecate and remove per_page
        $requestedSize = (int) ($request->get('size') ?: $request->get('per_page', $options['size']));

        // Validate against allowed values first (this is stricter)
        if (in_array($requestedSize, self::ALLOWED_SIZES)) {
            return $requestedSize;
        }

        // If not in allowed values, use default
        return $options['size'];
    }

    /**
     * Build pagination response with metadata for APIs
     *
     * @param LengthAwarePaginator $paginated
     * @param Request $request
     * @return array
     */
    public static function buildPaginationResponse(LengthAwarePaginator $paginated, Request $request): array
    {
        return [
            'data' => $paginated->items(),
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
                'last_page' => $paginated->lastPage(),
                'from' => $paginated->firstItem(),
                'to' => $paginated->lastItem(),
                'has_more_pages' => $paginated->hasMorePages(),
                'links' => [
                    'first' => $paginated->url(1),
                    'last' => $paginated->url($paginated->lastPage()),
                    'prev' => $paginated->previousPageUrl(),
                    'next' => $paginated->nextPageUrl(),
                ]
            ],
            'meta' => [
                'path' => $paginated->path(),
                'size_options' => self::ALLOWED_SIZES,
                'request_params' => $request->query(),
            ]
        ];
    }

    /**
     * Combine SearchHelper and PaginationHelper
     *
     * @param string $modelClass
     * @param Request $request
     * @param array $searchConfig
     * @param array $paginationConfig
     * @return LengthAwarePaginator
     */
    public static function searchAndPaginate(string $modelClass, Request $request, array $searchConfig = [], array $paginationConfig = []): LengthAwarePaginator
    {
        // Apply search first
        $query = SearchHelper::applySearch($modelClass, $request,
            $searchConfig['searchable_fields'] ?? [],
            $searchConfig['filterable_fields'] ?? []
        );

        // Then paginate
        return self::paginate($query, $request, $paginationConfig);
    }
}
