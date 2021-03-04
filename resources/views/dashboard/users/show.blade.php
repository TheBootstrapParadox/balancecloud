@extends('layouts.app')
@section('title', $user->username . ' | Users | Admin')
@section('content')
<div class="container pb-5">
<div class="row">
  <table class="table">
    <tbody>
      <tr>
        <th>Name</th>
        <td>{{ $user->name }}</td>
      </tr>
      <tr>
        <th>Username</th>
        <td>{{ $user->username }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $user->email }}</td>
      </tr>
      <tr>
        <th>Accounts</th>
        <td>{{ $user->accounts->count() }}</td>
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
      <tr>
        <th>Total Transactions</th>
        <td>
          {{
            $user->accounts
              ->map(function($a) { return $a->transactions->count(); })
              ->sum(function ($a) { return $a; })
          }}
        </td>
      </tr>
      <tr>
        <th>IP Logs</th>
        <td>
          @php $ips = $user->ipLogs->groupBy('ip')->map(function($value, $key) { return $key; }); @endphp
          @if ($ips->count() > 0)
            These are all the different IPs the user connected through!
            @foreach ($ips as $ip)
              <div><a href="https://ipgeolocation.io/ip-location/{{ $ip }}" target="_blank">{{ $ip }}</a></div>
            @endforeach
          @endif
        </td>
      </tr>
    </tbody>
  </table>
@if ($user->userPreferences->count() > 0)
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
@endif

@foreach($user->accounts as $account)
  <h2>{{ $account->name}} ({{ $account->accountType->name }})</h2>
  <table class="table">
    <colgroup>
      <col style="width: 20%;" class="transaction-date">
      <col style="width: 50%;" class="transaction-name">
      <col style="width: 10%;" class="transaction-deposit">
      <col style="width: 10%;" class="transaction-withdrawal">
      <col style="width: 15%;" class="transaction-cleared">
    </colgroup>
    <thead>
      <tr>
        <th>
          Balance:
        </th>
        <th>
          Current: ${{ number_format($account->balance->amount ?? 0, 2) }}
          @if (($account->balance->future_amount ?? 0) != ($account->balance->amount ?? 0))
            <br />
            Future: ${{ number_format($account->balance->future_amount ?? 0, 2) }}
          @endif

        </th>
        </tr>
        <tr>
          <th>Date Posted</th>
          <th>Name</th>
          <th>Deposit</th>
          <th>Withdrawal</th>
          <th>Cleared</th>
        </tr>
    </thead>
    <tbody>
      @foreach ($account->transactions->sortByDesc('transaction_date') as $transaction)
        <tr>
          <td>
            {{ $transaction->transactionDateString }}
          </td>
          <td>
            {{ $transaction->transactionName->name ?? $transaction->name }}
          </td>
          <td>
            @if ($transaction->type == 'deposit')
              ${{ number_format($transaction->amount, 2) }}
            @endif
          </td>
          <td>
            @if ($transaction->type != 'deposit')
              ${{ number_format($transaction->amount, 2) }}
            @endif
          </td>
          <td>
            @if ($transaction->cleared) (Cleared) @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endforeach

  <button type="button" data-action="delete" class="btn btn-danger">
    <icon class="fas fa-trash"></icon>
    Delete this user
  </button>
</div>
</div>
@endsection

@push('js')
  <script>
  // (($)=>{
    $(document).ready(function() {
      $('[data-action="delete"]').on('click', () => {
        const response = confirm("Are you sure? This action cannot be undone");
        if (response == true) {
          axios.delete(`{{ route('dashboard.users.destroy', ['user' => $user]) }}`)
          .then(() => {
            window.history.go(-1);
          })
          .catch((error) => {
            alert("An error occurred whilst trying to complete this action.");
            console.log(error);
          })
          {{--
          // $('[data-action="delete"]').attr('disabled','disabled').html(`<form action="{{ route('dashboard.users.destroy', ['user' => $user]) }}" method="delete"><icon class="fas fa-track" />Deleting&hellip;</form>`).find('form').submit();
          // window.location = `{{ route('dashboard.users.destroy', ['user' => $user]) }}`;

          --}}
        }
      })
    });
  // })($)
  </script>
@endpush
