@extends('layouts.app')
@section('title', 'Users | Admin')
@section('content')
<div class="container">
<div class="row">
  <table class="table">
    <thead>
      <tr>
        <th>Username</th>
        <th>Name</th>
        <th>Email</th>
        <th>Joined</th>
        <th>Roles</th>
        <th># of Accounts</th>
        <th># of Transactions</th>
        <th>Latest Transaction Entered</th>
        {{-- <th>Actions</th> --}}
      </tr>
    </thead>
    <tbody>
      @foreach ($users as $user)
        <tr>
          <td>
            <a href="{{ route('dashboard.users.show', ['user' => $user->id]) }}">{{ $user->username }}</a>
          </td>
          <td>
            {{ $user->name }}
          </td>
          <td>
            {{ $user->email }}
          </td>
          <td>
            {{ $user->created_at->format('M d, Y') }}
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
            {{ $user->transactions->count() }}
          </td>
          <td>
            {{ 
              $user->latestTransaction()
              ? $user->latestTransaction()->format('M d, Y')
              : null
            }}
          </td>
          {{-- <td>
            &hellip;
          </td> --}}
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $users->links() }}
</div>
</div>
@endsection
