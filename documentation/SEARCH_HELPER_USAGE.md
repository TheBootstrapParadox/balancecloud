# SearchHelper Usage Guide

The `SearchHelper` provides a flexible way to add search, filtering, and sorting to any Eloquent model without writing repetitive code.

## Quick Start

### Basic Usage

```php
use App\Helpers\SearchHelper;

// Simple search across username, name, email
$query = SearchHelper::applySearch(
    User::class,
    $request,
    ['username', 'name', 'email'], // searchable fields
    ['status', 'role'] // filterable fields (exact match)
);

$users = $query->get();
```

### Advanced Usage

```php
$query = SearchHelper::advancedSearch(User::class, $request, [
    'searchable_fields' => ['username', 'name', 'email'],
    'filterable_fields' => ['status', 'role'],
    'relationship_searches' => [
        'profile' => ['bio', 'location'], // Search in relationships
    ],
    'custom_filters' => [
        function($query, $request) {
            if ($request->get('only_active')) {
                $query->where('status', 'active');
            }
        }
    ],
    'default_sort' => ['field' => 'created_at', 'direction' => 'desc']
]);
```

## Supported Query Parameters

### Search Parameters

- `search` - Global search across specified fields
- `sort` - Field to sort by
- `order` - Sort direction (`asc` or `desc`)
- `date_from` - Filter records from this date
- `date_to` - Filter records to this date

### Filter Parameters

Any field specified in `filterable_fields` can be used as a query parameter for exact matching.

### Example API Calls

```
GET /api/users?search=john
GET /api/users?search=admin&status=active
GET /api/users?sort=created_at&order=desc
GET /api/users?date_from=2023-01-01&date_to=2023-12-31
```

## Usage Examples by Entity

### Users Controller

```php
public function index(Request $request)
{
    $query = SearchHelper::applySearch(
        User::class,
        $request,
        ['username', 'name', 'email'],
        ['status', 'role']
    );

    return $query->orderBy('username')->get();
}
```

### Accounts Controller

```php
public function index(Request $request)
{
    $query = SearchHelper::advancedSearch(Account::class, $request, [
        'searchable_fields' => ['name', 'account_number', 'description'],
        'filterable_fields' => ['type', 'status', 'user_id'],
        'relationship_searches' => [
            'user' => ['username', 'name', 'email']
        ],
        'default_sort' => ['field' => 'name', 'direction' => 'asc']
    ]);

    return $query->get();
}
```

### Transactions Controller

```php
public function index(Request $request)
{
    $query = SearchHelper::advancedSearch(Transaction::class, $request, [
        'searchable_fields' => ['description', 'memo'],
        'filterable_fields' => ['type', 'category', 'account_id'],
        'relationship_searches' => [
            'account' => ['name'],
            'user' => ['username']
        ],
        'custom_filters' => [
            function($query, $request) {
                // Amount range filter
                if ($request->has('amount_min')) {
                    $query->where('amount', '>=', $request->get('amount_min'));
                }
                if ($request->has('amount_max')) {
                    $query->where('amount', '<=', $request->get('amount_max'));
                }
            }
        ]
    ]);

    return $query->get();
}
```

## Helper Methods

### Get Searchable Fields Automatically

```php
$fields = SearchHelper::getSearchableFields(User::class, ['password']);
// Returns all fillable fields except password and common excludes
```

### Build Response with Metadata

```php
return SearchHelper::buildSearchResponse($query, $request);
// Returns: { data: [...], meta: { total: 100, search_term: "john", ... } }
```

## Integration with Frontend

The SearchHelper works seamlessly with the Vue.js DataTable search functionality:

```javascript
// Frontend will call:
// GET /api/admin/users?search=john&sort=username&order=asc
```

## Best Practices

1. **Keep searchable fields relevant** - Only include fields users would actually search
2. **Use filterable fields for exact matches** - Status, categories, IDs, etc.
3. **Implement custom filters for complex logic** - Date ranges, numerical comparisons
4. **Always validate sort fields** - Ensure users can only sort by allowed fields
5. **Consider performance** - Add database indexes for frequently searched fields
