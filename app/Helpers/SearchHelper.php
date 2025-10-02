<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SearchHelper
{
    /**
     * Apply search filters to an Eloquent query builder
     *
     * @param Builder|string $query - Query builder instance or model class name
     * @param Request $request - HTTP request containing search parameters
     * @param array $searchableFields - Fields that can be searched
     * @param array $filterableFields - Fields that can be filtered with exact matches
     * @return Builder
     */
    public static function applySearch($query, Request $request, array $searchableFields = [], array $filterableFields = [])
    {
        // If query is a string (model class), create a new query
        if (is_string($query)) {
            $query = $query::query();
        }

        // Global search across multiple fields
        if ($request->has('search') && !empty($request->get('search'))) {
            $searchTerm = $request->get('search');
            $query->where(function ($q) use ($searchableFields, $searchTerm) {
                foreach ($searchableFields as $field) {
                    $q->orWhere($field, 'like', "%{$searchTerm}%");
                }
            });
        }

        // Individual field filters (exact matches)
        foreach ($filterableFields as $field) {
            if ($request->has($field) && !empty($request->get($field))) {
                $query->where($field, $request->get($field));
            }
        }

        // Date range filters
        if ($request->has('date_from') && !empty($request->get('date_from'))) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->has('date_to') && !empty($request->get('date_to'))) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        // Sorting
        if ($request->has('sort') && !empty($request->get('sort'))) {
            $sortField = $request->get('sort');
            $sortOrder = $request->get('order', 'asc');

            // Validate sort order
            $sortOrder = in_array(strtolower($sortOrder), ['asc', 'desc']) ? $sortOrder : 'asc';

            $query->orderBy($sortField, $sortOrder);
        }

        return $query;
    }

    /**
     * Quick search method for simple cases
     *
     * @param string $modelClass - Model class name
     * @param Request $request - HTTP request
     * @param array $searchableFields - Fields to search in
     * @return Builder
     */
    public static function quickSearch(string $modelClass, Request $request, array $searchableFields = [])
    {
        return self::applySearch($modelClass, $request, $searchableFields);
    }

    /**
     * Advanced search with custom conditions
     *
     * @param Builder|string $query - Query builder or model class
     * @param Request $request - HTTP request
     * @param array $config - Configuration array
     * @return Builder
     */
    public static function advancedSearch($query, Request $request, array $config = [])
    {
        $defaultConfig = [
            'searchable_fields' => [],
            'filterable_fields' => [],
            'relationship_searches' => [],
            'custom_filters' => [],
            'default_sort' => null,
        ];

        $config = array_merge($defaultConfig, $config);

        // If query is a string (model class), create a new query
        if (is_string($query)) {
            $query = $query::query();
        }

        // Apply basic search
        $query = self::applySearch($query, $request, $config['searchable_fields'], $config['filterable_fields']);

        // Relationship searches
        foreach ($config['relationship_searches'] as $relationship => $fields) {
            if ($request->has('search') && !empty($request->get('search'))) {
                $searchTerm = $request->get('search');
                $query->orWhereHas($relationship, function ($q) use ($fields, $searchTerm) {
                    foreach ($fields as $field) {
                        $q->orWhere($field, 'like', "%{$searchTerm}%");
                    }
                });
            }
        }

        // Custom filters
        foreach ($config['custom_filters'] as $filterCallback) {
            if (is_callable($filterCallback)) {
                call_user_func($filterCallback, $query, $request);
            }
        }

        // Apply default sorting if no sort specified
        if (!$request->has('sort') && !empty($config['default_sort']) && is_array($config['default_sort'])) {
            $query->orderBy($config['default_sort']['field'], $config['default_sort']['direction'] ?? 'asc');
        }

        return $query;
    }

    /**
     * Get searchable fields for a model based on its fillable attributes
     *
     * @param string $modelClass - Model class name
     * @param array $excludeFields - Fields to exclude from search
     * @return array
     */
    public static function getSearchableFields(string $modelClass, array $excludeFields = []): array
    {
        $model = new $modelClass;
        $fillable = $model->getFillable();

        // Default exclude common non-searchable fields
        $defaultExcludes = ['password', 'remember_token', 'email_verified_at', 'created_at', 'updated_at'];
        $excludeFields = array_merge($defaultExcludes, $excludeFields);

        return array_diff($fillable, $excludeFields);
    }

    /**
     * Build search response with metadata
     *
     * @param Builder $query - Query builder
     * @param Request $request - HTTP request
     * @return array
     */
    public static function buildSearchResponse(Builder $query, Request $request): array
    {
        $totalCount = $query->count();
        $results = $query->get();

        return [
            'data' => $results,
            'meta' => [
                'total' => $totalCount,
                'search_term' => $request->get('search'),
                'filters_applied' => array_filter($request->only(['search', 'sort', 'order', 'date_from', 'date_to'])),
                'has_search' => $request->has('search') && !empty($request->get('search')),
            ]
        ];
    }
}
