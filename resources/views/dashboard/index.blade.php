@extends('layouts.app')

@php
$page_class = "dashboard";

$transactions_by_month = [
  'labels' => [],
  'datasets' => [
    [
      'label' => 'Month',
      'data' => [],
      'backgroundColor' => '#7ca9'
    ]
  ],
];

$transactions->sortBy('created_at')
  ->filter(function($item){
    return $item->created_at->addYear() >= now();
  })
  ->groupBy(function($item) {
    return $item->created_at->format('m/Y');
  })
  ->each(function ($items, $key) use (&$transactions_by_month) {
    array_push($transactions_by_month['labels'], $key);
    array_push($transactions_by_month['datasets'][0]['data'], $items->count());
  });

$new_users_by_month = [
  'labels' => [],
  'datasets' => [
    [
      'label' => 'Month',
      'data' => [],
      'backgroundColor' => '#fca9'
    ]
  ],
];

$users->sortBy('created_at')
  ->filter(function($item){
    return $item->created_at->addYear() >= now();
  })
  ->groupBy(function($item) {
    return $item->created_at->format('m/Y');
  })->each(function ($items, $key) use (&$new_users_by_month) {
    array_push($new_users_by_month['labels'], $key);
    array_push($new_users_by_month['datasets'][0]['data'], $items->count());
  });

$accounts_per_user = [
  'labels' => ["1", "2", "3", "4 or more"],
  'datasets' => [
    [
      'label' => '# Users',
      'data' => [0, 0, 0, 0],
      'backgroundColor' => ['#99a','#d36','#661','#282']
    ]
  ]
];

$users->each(function($user) use (&$accounts_per_user) {
  if ($user->transactions->count() == 0) {
    return;
  }
  $count = $user->accounts->count();
  switch ($count) {
    case 0:
      return;
    case 1:
    case 2:
    case 3:
      $idx = $count - 1;
      break;
    default:
      $idx = 3;
      break;
  }
  $accounts_per_user['datasets'][0]['data'][$idx]++;
});

@endphp

@push('js')
  <script src="{{ asset('/js/admin.js')}}"></script>
  <script src="{{ asset('/js/dashboards.js')}}"></script>
  <script>
    let userPieCharts = [];
    userPieCharts.push(new BalanceChart(
      $('#users-chart1').get(0),
      'line',
      {
        labels: @json($new_users_by_month['labels']),
        datasets: @json($new_users_by_month['datasets'])
      },
      {
        title: {
          text: 'New Users over time',
          fontFamily: '"Crete Round", "sans-serif"',
          display: false,
          position: 'top',
        },
      }
    ));
    userPieCharts.push(new BalanceChart(
      $('#transactions-chart1').get(0),
      'line',
      {
        labels: @json($transactions_by_month['labels']),
        datasets: @json($transactions_by_month['datasets'])
      },
      {
        title: {
          text: 'Transactions over time',
          fontFamily: '"Crete Round", "sans-serif"',
          display: false,
          position: 'top',
        },
      }
    ));
    userPieCharts.push(new BalanceChart(
      $('#users-accounts-chart1').get(0),
      'pie',
      {
        labels: @json($accounts_per_user['labels']),
        datasets: @json($accounts_per_user['datasets'])
      },
      {
        title: {
          text: 'Accounts per user',
          fontFamily: '"Crete Round", "sans-serif"',
          display: false,
          position: top
        }
      }
    ));
  </script>
@endpush

@section('title', 'Dashboard | Admin')

@section('content')

<div class="container pb-5">
  <div class="row">
    <div class="col-xs-12">
      <a href="{{ route('dashboard.update-balances') }}">Update Balances</a> | More commands to follow
    </div>
  </div>
  @if(Session::has('message'))
    <div class="row">
      <div class="col-xs-12 col-sm-12 alert {{ Session::get('alert-class', 'alert-info') }}">
        {{Session::get('message') }}
      </div>
    </div>
  @endif
  <div class="row">
    <div class="col-xs-12 col-md-4">
      <h1>Users</h1>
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
      <h1>Accounts</h1>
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
            <td>{{ number_format($accounts->count() / $users->count(),2) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="col-xs-12 col-md-4">
      <h1>Transactions</h1>
      <table class="table">
        <tbody>
          <tr>
            <td>Transactions Count</td>
            <td>{{ $transactions->count() }}</td>
          </tr>
          <tr>
            <td># Deposits</td>
            <td>{{ $transactions->filter(function($transaction) { return $transaction->type == 'deposit'; })->count() }}</td>
          </tr>
          <tr>
            <td># Withdrawals</td>
            <td>{{ $transactions->filter(function($transaction) { return $transaction->type == 'withdrawal'; })->count() }}</td>
          </tr>
          <tr>
            <td>Average # Transactions Per User</td>
            <td>{{ number_format( $transactions->count() / $users->count(), 2) }}</td>
          </tr>
          <tr>
            <td>Average # Deposits Per User</td>
            <td>{{
              number_format(
                $transactions->filter(function($transaction) { return $transaction->type == 'deposit'; })->count() / $users->count()
                ,2)
              }}</td>
          </tr>
          <tr>
            <td>Average # Withdrawals Per User</td>
            <td>{{
              number_format(
                $transactions->filter(function($transaction) { return $transaction->type == 'withdrawal'; })->count() / $users->count()
                ,2)
               }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div> {{-- row --}}

  <div class="row">
    <div class="col-xs-12 col-md-12">
      <h1>New Users Over The Past 12 Months</h1>
      <canvas id="users-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
  <div class="row">
    <div class="col-xs-12 col-md-12">
      <h1>Transactions Over The Past 12 Months</h1>
      <canvas id="transactions-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
  <div class="row">
    <div class="col-xs-6 col-md-6">
      <h1>Accounts Per User</h1>
      <canvas id="users-accounts-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
</div>
@endsection
