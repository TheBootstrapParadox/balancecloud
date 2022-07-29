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

$user->transactions->sortBy('created_at')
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

$user->transactions->sortBy('created_at')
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

@section('title', $user->username . ' | Users | Admin')
@section('content')
<div class="container pb-5">
  <div class="row">
    <table class="table">
    <tbody>
      <tr>
        <th>Name</th>
        <td>{{ $user->name ?? '(not provided)'}}</td>
      </tr>
      <tr>
        <th>Username</th>
        <td>{{ $user->username }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $user->email ?? '(not provided)' }}</td>
      </tr>
      <tr>
        <th># of Accounts</th>
        <td>{{ $user->accounts->count() }}</td>
      </tr>
      <tr>
        <th># of Transactions</th>
        <td>{{ $user->transactions->count() }}</td>
      </tr>
      @if ($user->transactions->count() > 0)
      <tr>
        <th>Latest Transaction</th>
        <td>{{ $user->transactions[0]->created_at }}</td>
      </tr>
      <tr>
        <th>Total Balance</th>
        <td>
          ${{
            $user->accounts
              ->map(function($a) { return $a->balance->amount ?? 0; })
              ->sum(function ($a) { return $a; })
          }}
        </td>
      </tr>
      @endif
      @php $ips = $user->ipLogs->groupBy('ipAddress.ip')->map(function($ip_logs, $key) { return $ip_logs->count(); }); @endphp
      @if ($ips->count() > 0)
      <tr>
        <th>User connects from</th>
        <td>
            These are all the different IPs the user connected through!
            @foreach ($ips as $ip => $count)
              <div><a href="https://ipgeolocation.io/ip-location/{{ $ip }}" target="_blank" title="{{ $count }} total hits recorded (API, web, etc)">{{ $ip }}</a></div>
            @endforeach
        </td>
      </tr>
      @endif
    </tbody>
  </table>
  </div>
@if ($user->userPreferences->count() > 0)
  <div class="row">
    <h2>User Preferences</h2>
    <table class="table">
      <colgroup>
        <col width="20%">
        <col width="80%">
      </colgroup>
      <thead>
        <th>Key</th>
        <th>Value</th>
      </thead>
      <tbody>
        @foreach ($user->userPreferences as $pref)
          <tr>
            <td>{{ $pref->key }}</td>
            <td>{{ $pref->value }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif

@if (sizeof($user->accounts) != 0)
  <div class="row">
    <h2>Accounts</h2>
    <table class="table">
      <colgroup>
        <col width="40%">
        <col width="40%">
        <col width="20%">
      </colgroup>
      <thead>
        <tr>
          <th>Account Name</th>
          <th>Account Type</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody>
        @foreach($user->accounts as $account)
        <tr>
          <td><a href="{{ route('dashboard.accounts.show', ['account' => $account->id]) }}">{{ $account->name }}</a></td>
          <td>{{ $account->accountType->name }}</td>
          <td>
            Current: ${{ number_format($account->balance->amount ?? 0, 2) }}
            @if (($account->balance->future_amount ?? 0) != ($account->balance->amount ?? 0))
              <br />
              Future: ${{ number_format($account->balance->future_amount ?? 0, 2) }}
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif

@if (sizeof($user->transactions) != 0)
  <div class="row">
    <div class="col-xs-12 col-lg-6">
      <h3>Transactions Over The Past 12 Months</h3>
      <canvas id="transactions-chart1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
    <div class="col-xs-6 col-lg-6">
      <h3>Transaction Types</h3>
      <canvas id="transactions-types1" style="width:100%;height:240px;background-color:#ffffff;"></canvas>
    </div>
  </div> {{-- row --}}
@endif

    <div class="row">
    <button type="button" data-action="delete" class="btn btn-danger">
      <icon class="fas fa-trash"></icon>
      Delete this user
    </button>
  </div>
</div>
@endsection

@push('js')
  <script>
    function confirmAndDelete () {
      const response = confirm("Are you sure? This action cannot be undone");
      if (response == true) {
        axios.delete(`{{ route('dashboard.users.destroy', ['user' => $user]) }}`)
        .then(() => {
          setTimeout(() => window.history.back(), 0);
        })
        .catch((error) => {
          alert("An error occurred whilst trying to complete this action.");
          console.log(error);
        })
      }
    }
    $(document).ready(function() {
      $('[data-action="delete"]').on('click', confirmAndDelete);

      $(document).on('keydown', ($evt) => {
        const { key, metaKey, ctrlKey } = $evt;
        if (key.toLowerCase() === 'delete' || (key.toLowerCase() === 'backspace' && (metaKey || ctrlKey))) {
          confirmAndDelete();
        }
      });
    });
  </script>
@endpush
