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
    public const DEFAULT_PER_PAGE = 15;
    public const MAX_PER_PAGE = 100;
    public const ALLOWED_PER_PAGE = [5, 10, 15, 20, 25, 50, 100];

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
            'per_page' => self::DEFAULT_PER_PAGE,
            'page_name' => 'page',
            'path' => $request->url(),
            'allow_per_page_override' => true,
            'max_per_page' => self::MAX_PER_PAGE,
        ];

        $options = array_merge($defaultOptions, $options);

        // Get per_page from request with validation
        $perPage = self::getPerPageFromRequest($request, $options);

        // Get current page
        $page = $request->get($options['page_name'], 1);

        // Apply pagination
        $paginated = $query->paginate($perPage, ['*'], $options['page_name'], $page);

        // Add query parameters to pagination links
        $paginated->appends($request->query());

        return $paginated;
    }

    /**
     * Quick pagination with standard settings
     *
     * @param Builder $query
     * @param Request $request
     * @param int $defaultPerPage
     * @return LengthAwarePaginator
     */
    public static function quickPaginate(Builder $query, Request $request, int $defaultPerPage = self::DEFAULT_PER_PAGE): LengthAwarePaginator
    {
        return self::paginate($query, $request, ['per_page' => $defaultPerPage]);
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
            'per_page' => self::DEFAULT_PER_PAGE,
            'cursor_name' => 'cursor',
            'allow_per_page_override' => true,
        ];

        $options = array_merge($defaultOptions, $options);
        $perPage = self::getPerPageFromRequest($request, $options);

        $paginated = $query->cursorPaginate($perPage, ['*'], $options['cursor_name']);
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
            'per_page' => self::DEFAULT_PER_PAGE,
            'page_name' => 'page',
        ];

        $options = array_merge($defaultOptions, $options);
        $perPage = self::getPerPageFromRequest($request, $options);

        $paginated = $query->simplePaginate($perPage, ['*'], $options['page_name']);
        $paginated->appends($request->query());

        return $paginated;
    }

    /**
     * Get validated per_page value from request
     *
     * @param Request $request
     * @param array $options
     * @return int
     */
    private static function getPerPageFromRequest(Request $request, array $options): int
    {
        if (!$options['allow_per_page_override']) {
            return $options['per_page'];
        }

        $requestedPerPage = (int) $request->get('per_page', $options['per_page']);

        // Validate against allowed values
        if (in_array($requestedPerPage, self::ALLOWED_PER_PAGE)) {
            return $requestedPerPage;
        }

        // Ensure within max limit
        if ($requestedPerPage > 0 && $requestedPerPage <= $options['max_per_page']) {
            return $requestedPerPage;
        }

        return $options['per_page'];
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
                'per_page_options' => self::ALLOWED_PER_PAGE,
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
