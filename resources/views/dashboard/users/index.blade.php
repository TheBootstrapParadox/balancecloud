@extends('layouts.app')
@section('title', 'Users | Admin')
@section('content')
<div class="container">
<div class="row">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name></th>
        <th>Email</th>
        <th>Username</th>
        <th>Roles</th>
        <th># of Accounts</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($users as $user)
        <tr>
          <td>
            {{ $user->id }}
          </td>
          <td>
            {{ $user->name }}
          </td>
          <td>
            {{ $user->email }}
          </td>
          <td>
            {{ $user->username }}
          </td>
          <td>
            {{
              $user->roles->map(function($item) {
                return $item->name;
              })->join(', ')
            }}
          </td>
          <td>
            {{ $user->accounts->count() }}
          </td>
          <td>
            &hellip;
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
</div>
@endsection
