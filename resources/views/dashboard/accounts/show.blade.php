@extends('layouts.app')
@section('title', 'Accounts | Admin')
@section('content')
  <div class="container pb-5">
    <div class="row">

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
      {{ $account->transactions->links() }}
    </div>
  </div>
@endsection
@push('js')
@endpush
