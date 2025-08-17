# Copilot Instructions for Balance Cloud App

## Project Overview
This is a Laravel-based financial application with a Vue.js admin interface for managing users, accounts, transactions, and transaction names.

## Development Guidelines

### General Principles
- **Stick to requirements**: Only implement what is explicitly requested. Avoid premature optimization or "future-proofing"
- **Follow existing patterns**: Study existing controllers, models, and views before creating new ones
- **Keep it simple**: Don't add unnecessary complexity

### Backend (Laravel) Guidelines

#### Model Relationships
- **Only add relationships when they are actually needed** for the current functionality
- Don't add relationships "just in case" they might be useful later
- Example: Don't add `user()` relationship to models unless it's required for the specific feature

#### API Controllers
- Follow the existing pattern in `app/Http/Controllers/Api/Admin/`
- Use `WithHelper::build(request()->with, ModelClass::class)` for show methods
- Use proper validation with unique rules that respect user ownership
- For admin controllers, consider which methods are actually needed:
  - Users: No create/store (users register themselves)
  - TransactionNames: Only show/update needed

#### Validation Rules
- Use proper unique validation that respects user ownership
- Example: `Rule::unique('table', 'field')->where('user_id', $model->user_id)->ignore($model->id)`

#### Route Organization
- Use resource routes with appropriate restrictions (`->only()` or `->except()`)
- Admin API routes go in `routes/admin_api.php`
- Follow the existing middleware and route structure

### Frontend (Vue.js) Guidelines

#### Component Structure
- Follow the existing pattern in `resources/js/admin/views/`
- Use consistent imports: Card, Button, DataTable, Column, Tag, Toast, etc.
- Include proper navigation (back buttons), loading states, and error handling

#### Data Tables
- For server-side pagination: Follow the pattern in `users/List.vue`
- For client-side pagination: Use simple DataTable with `paginator`, `rows`, `rowsPerPageOptions`
- Include search/filter functionality when appropriate
- Use consistent column formatting (IDs in monospace, proper date/currency formatting)

#### Form Handling
- Use PrimeVue Form component
- Include proper validation and error handling
- Provide clear feedback for save/update operations
- Include cancel functionality that navigates appropriately

#### Navigation
- Use `router.push()` for navigation between views
- Follow existing URL patterns (`/model-name/{id}`, `/model-name/{id}/edit`)
- Update router.js with new routes following existing patterns

### API Integration Notes

#### WithHelper Usage
- Use `?with=relationship1,relationship2` query parameters to load relationships
- Example: `users/${id}?with=accounts.balance,transactionNames`
- The WithHelper automatically handles the relationship loading

#### Error Handling
- Always include try/catch blocks for API calls
- Use toast notifications for user feedback
- Provide retry functionality for failed operations

## Common Patterns

### Controller Method Structure
```php
public function show(Model $model) 
{
    return WithHelper::build(request()->with, ModelClass::class)->find($model->id);
}

public function update(Request $request, Model $model) 
{
    $request->validate([
        'field' => 'required|string|max:255|unique:table,field,' . $model->id
    ]);

    $model->update($request->only(['field']));
    return $model->fresh();
}
```

### Vue Component Structure
- Import necessary PrimeVue components
- Set up reactive data with ref()
- Include formatDate() and formatCurrency() helpers when needed
- Use consistent loading states and error handling
- Follow the card-based layout pattern

## Project-Specific Notes

### TransactionNames
- Are user-owned (have user_id)
- Names must be unique per user
- Should show related transactions in details view
- Only need show/update functionality (no create/delete through admin)

### Users (Admin)
- Admins can only update existing users, not create new ones
- User creation happens through registration, not admin interface

### Relationships to be Careful With
- Don't automatically add user relationships to models unless specifically needed
- Keep model relationships minimal and purposeful

## File Organization
- Controllers: `app/Http/Controllers/Api/Admin/`
- Models: `app/Models/`
- Vue Views: `resources/js/admin/views/`
- Routes: `routes/admin_api.php`
- Router: `resources/js/admin/router.js`

## Remember
- Read these instructions before starting work on this repository
- Update these instructions when new patterns or decisions are established
- Ask for clarification if requirements are unclear rather than making assumptions
