@extends('layouts.app')

@php
$page_class = "dashboard";
$now = now();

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
  ->filter(function($item) use ($now) {
    return $item->created_at->addYear() >= $now;
  })
  ->groupBy(function($item) {
    return $item->created_at->format('m/Y');
  })
  ->each(function ($items, $key) use (&$transactions_by_month) {
    array_push($transactions_by_month['labels'], $key);
    array_push($transactions_by_month['datasets'][0]['data'], $items->count());
  });

$transactions_per_day = [
  'labels' => [],
  'datasets' => [
    [
      'label' => 'Day',
      'data' => [],
      'backgroundColor' => '#3ac9'
    ]
  ]
];

$transactions->sortBy('created_at')
  ->filter(function($item) {
    return ($item->created_at > now()->subtract(30,'days'));
  })->groupBy(function($item) {
    return $item->created_at->format('m/d/y');
  })->each(function($items, $key) use (&$transactions_per_day) {
      array_push($transactions_per_day['labels'], $key);
      array_push($transactions_per_day['datasets'][0]['data'], $items->count());
  });

$users_using_per_day = [
  'labels' => [],
  'datasets' => [
    [
      'label' => 'Day',
      'data' => [],
      'backgroundColor' => '#33a3'
    ]
  ]
];
$transactions->sortBy('created_at')
  ->filter(function($item) {
    return ($item->created_at > now()->subtract(30,'days')) && $item->account;
  })->groupBy(function($item) {
    return $item->created_at->format('m/d/y');
  })->each(function($items, $key) use (&$users_using_per_day) {
    $users = [];
    $user_transactions = $items->map(function($item) use (&$users) {
      $owner_id = $item->account->owner_id;
      if ( ! isset($users[$owner_id]) ) {
        $users[$owner_id] = 1;
      } else {
        $users[$owner_id] ++;
      }
      return $users;
    });

    $user_count = sizeof( $user_transactions->toArray()[$user_transactions->count() - 1] );

    array_push($users_using_per_day['labels'], $key);
    array_push($users_using_per_day['datasets'][0]['data'], $user_count);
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
  ->filter(function($item) use ($now) {
    return $item->created_at->addYear() >= $now;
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

$transaction_types = [
  'labels' => [],
  'datasets' => [
    [
      'label' => 'Deposits',
      'data' => [],
      'backgroundColor' => '#3cc'
    ],
    [
      'label' => 'Withdrawals',
      'data' => [],
      'backgroundColor' => '#93c'
    ]
  ]
];

$transactions->sortBy('created_at')
  ->filter(function($item) use ($now) {
    return $item->created_at->addYear() >= $now;
  })
  ->groupBy(function($item) {
    return $item->created_at->format('m/Y');
  })->each(function ($items, $key) use (&$transaction_types) {
    array_push($transaction_types['labels'], $key);
    array_push($transaction_types['datasets'][0]['data'], $items->filter(function($item){return $item->type=='deposit';})->count());
    array_push($transaction_types['datasets'][1]['data'], $items->filter(function($item){return $item->type=='withdrawal';})->count());
  });

@endphp

@push('js')
  <script src="{{ asset('/js/admin.js')}}"></script>
  {{-- <script src="{{ asset('/js/dashboards.js')}}"></script> --}}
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
      $('#transactions-chart2').get(0),
      'line',
      {
        labels: @json($transactions_per_day['labels']),
        datasets: @json($transactions_per_day['datasets'])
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
      $('#transactions-chart3').get(0),
      'line',
      {
        labels: @json($users_using_per_day['labels']),
        datasets: @json($users_using_per_day['datasets'])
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
    userPieCharts.push(new BalanceChart(
      $("#transactions-types1").get(0),
      'bar',
      {
        labels: @json($transaction_types['labels']),
        datasets: @json($transaction_types['datasets'])
      },
      {
        title: {
          text: 'Transaction Types',
          fontFamily: '"Crete Round", "sans-serif"',
          display: false,
          position: top
        },
        scales: {
          xAxes: [{
            stacked: true
          }],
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
    <div class="col-xs-12 col-lg-6">
      <h3>New Users Over The Past 12 Months</h3>
      <canvas id="users-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
    <div class="col-xs-12 col-lg-6">
      <h3>Transactions Over The Past 12 Months</h3>
      <canvas id="transactions-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
  <div class="row">
    <div class="col-xs-12 col-lg-6">
      <h3>Transactions Per Day (Past 30 days)</h3>
      <canvas id="transactions-chart2" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
    <div class="col-xs-12 col-lg-6">
      <h3>Users Using Per Day (Past 30 days)</h3>
      <canvas id="transactions-chart3" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
  <div class="row">
    <div class="col-xs-6 col-lg-6">
      <h3>Accounts Per User</h3>
      <canvas id="users-accounts-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
    <div class="col-xs-6 col-lg-6">
      <h3>Transaction Types</h3>
      <canvas id="transactions-types1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
</div>
@endsection
