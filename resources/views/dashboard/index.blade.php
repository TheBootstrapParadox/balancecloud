@extends('layouts.app')

@php
$page_class = "dashboard";
$transactions_by_date = $transactions->sortByDesc('created_at')->groupBy(function($item) {
  return $item->created_at->format('Y-m-d');
});
@endphp

@push('js')
  <script src="{{ asset('/js/admin.js')}}"
@endpush

@section('content')
<div class="container">

  <div class="row">
    <div class="col-xs-12">
      <h1>Users</h1>
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12 col-md-4">
      <table class="table">
        <tbody>
          <tr>
            <td>User Count</td>
            <td>{{ $users->count() }}</td>
          </tr>
          <tr>
            <td>Early Adopters</td>
            <td>{{ $users->filter(function($user) { return $user->hasRole('early_adopter'); })->count() }}</td>
          </tr>
          <tr>
            <td>Editors</td>
            <td>{{ $users->filter(function($user) { return $user->hasRole('editor'); })->count() }}</td>
          </tr>
          <tr>
            <td>Admins</td>
            <td>{{ $users->filter(function($user) { return $user->hasRole('admin'); })->count() }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="col-xs-12 col-md-4">
      <bar-chart
        :chartdata="{ labels: ['January', 'February'], datasets: [ { label: 'Data One', backgroundColor: '#f87979', data: [40, 20] } ] }"
        :options="{ responsive: true, maintainAspectRatio: false }"
      />
    </div>
  </div> {{-- row --}}

  <div class="row">
    <div class="col-xs-12">
      <h1>Accounts</h1>
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12 col-md-4">
      <table class="table">
        <tbody>
          <tr>
            <td>Accounts Count</td>
            <td>{{ $accounts->count() }}</td>
          </tr>
          <tr>
            <td># Savings Accounts</td>
            <td>{{ $accounts->filter(function($account) { return $account->accountType->name == 'Savings'; })->count() }}</td>
          </tr>
          <tr>
            <td># Checking Accounts</td>
            <td>{{ $accounts->filter(function($account) { return $account->accountType->name == 'Checking'; })->count() }}</td>
          </tr>
          <tr>
            <td># Other Accounts</td>
            <td>{{ $accounts->filter(function($account) { return $account->accountType->name != 'Checking' && $account->accountType->name != 'Savings'; })->count() }}</td>
          </tr>
          <tr>
            <td>Avg # Per User</td>
            <td>{{ $accounts->count() / $users->count() }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div> {{-- row --}}
</div>
@endsection
