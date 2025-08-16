# PaginationHelper Usage Guide

The `PaginationHelper` provides flexible pagination options that work seamlessly with `SearchHelper` and follow Laravel's pagination patterns.

## 🎯 **Pagination Strategies**

### 1. **Standard Pagination** (Most Common)

```php
// Returns: { data: [...], current_page: 1, per_page: 15, total: 250, ... }
$paginated = PaginationHelper::paginate($query, $request);
```

### 2. **Simple Pagination** (Better Performance)

```php
// Returns: { data: [...], current_page: 1, has_more_pages: true }
// No total count = faster queries
$paginated = PaginationHelper::simplePaginate($query, $request);
```

### 3. **Cursor Pagination** (Best for Large Datasets)

```php
// Uses cursor instead of page numbers = consistent performance
$paginated = PaginationHelper::cursorPaginate($query, $request);
```

### 4. **Combined Search + Pagination** (Recommended)

```php
$paginated = PaginationHelper::searchAndPaginate(
    User::class,
    $request,
    ['searchable_fields' => ['name', 'email']],
    ['per_page' => 20]
);
```

## 📋 **Supported Query Parameters**

### Pagination Parameters

- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15)
- `cursor` - Cursor for cursor pagination

### Validation

- **Allowed per_page**: 5, 10, 15, 20, 25, 50, 100
- **Max per_page**: 100
- **Default per_page**: 15

### Example API Calls

```
GET /api/users?page=2&per_page=25
GET /api/users?search=john&page=1&per_page=10
GET /api/users?cursor=eyJpZCI6MTAwfQ
```

## 🏗️ **Usage Patterns**

### Pattern 1: Controller with Combined Helper

```php
public function index(Request $request)
{
    return PaginationHelper::searchAndPaginate(
        User::class,
        $request,
        [
            'searchable_fields' => ['username', 'name', 'email'],
            'filterable_fields' => ['status', 'role']
        ],
        ['per_page' => 20]
    );
}
```

### Pattern 2: Separate Search and Pagination

```php
public function index(Request $request)
{
    // Step 1: Build query with search
    $query = SearchHelper::applySearch(
        User::class,
        $request,
        ['username', 'name', 'email']
    );

    // Step 2: Add custom logic
    $query->where('active', true)->orderBy('name');

    // Step 3: Paginate
    return PaginationHelper::paginate($query, $request);
}
```

### Pattern 3: High-Performance for Large Tables

```php
public function index(Request $request)
{
    $query = SearchHelper::applySearch(Transaction::class, $request, [
        'description', 'memo'
    ]);

    // Use cursor pagination for millions of records
    return PaginationHelper::cursorPaginate($query, $request);
}
```

## 🎯 **Response Formats**

### Standard Pagination Response

```json
{
  "data": [...],
  "current_page": 2,
  "per_page": 15,
  "total": 250,
  "last_page": 17,
  "from": 16,
  "to": 30,
  "links": {
    "first": "http://example.com/users?page=1",
    "last": "http://example.com/users?page=17",
    "prev": "http://example.com/users?page=1",
    "next": "http://example.com/users?page=3"
  }
}
```

### Enhanced API Response (with buildPaginationResponse)

```json
{
  "data": [...],
  "pagination": {
    "current_page": 2,
    "per_page": 15,
    "total": 250,
    "has_more_pages": true,
    "links": { ... }
  },
  "meta": {
    "per_page_options": [5, 10, 15, 20, 25, 50, 100],
    "request_params": { "search": "john", "page": 2 }
  }
}
```

## 🚀 **Performance Recommendations**

### Small Datasets (< 10,000 records)

```php
// Standard pagination is fine
PaginationHelper::paginate($query, $request);
```

### Medium Datasets (10,000 - 100,000 records)

```php
// Consider simple pagination to avoid count() queries
PaginationHelper::simplePaginate($query, $request);
```

### Large Datasets (> 100,000 records)

```php
// Use cursor pagination for consistent performance
PaginationHelper::cursorPaginate($query, $request);
```

## 🔧 **Integration with Frontend**

### Vue.js DataTable Integration

```javascript
// Frontend pagination works automatically
const loadUsers = async (params = {}) => {
  const response = await api.get('/admin/users', { params });
  users.value = response.data.data;
  totalRecords.value = response.data.total;
};

// PrimeVue DataTable handles pagination links
<DataTable
  :lazy="true"
  :totalRecords="totalRecords"
  @page="loadUsers"
/>
```

## 💡 **Best Practices**

1. **Use combined helper for simple cases**

    ```php
    PaginationHelper::searchAndPaginate(Model::class, $request, $searchConfig);
    ```

2. **Separate for complex queries**

    ```php
    $query = SearchHelper::applySearch(...);
    $query->with('relationships')->where(...);
    return PaginationHelper::paginate($query, $request);
    ```

3. **Choose pagination type by data size**

    - Standard: < 10k records
    - Simple: 10k-100k records
    - Cursor: > 100k records

4. **Always validate per_page parameter**

    - Helper automatically validates against allowed values
    - Prevents performance issues from large page sizes

5. **Add indexes for paginated queries**
    ```php
    // Add database indexes for:
    // - Pagination: id, created_at
    // - Search fields: name, email
    // - Filter fields: status, type
    ```
