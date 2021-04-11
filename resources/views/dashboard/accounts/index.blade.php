@extends('layouts.app')
@section('title', 'Accounts | Admin')
@section('content')
  <div class="container pb-5">
    <div class="row">
      <table class="table">
        <colgroup>
          <col width="30%" />
          <col width="10%" />
          <col width="40%" />
          <col width="20%" />
        </colgroup>
        <thead>
          <tr>
            <th>Account Name</th>
            <th>Accont Type</th>
            <th>Balance</th>
            <th>Owner</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($accounts as $account)
            <tr>
              <td>
                <a href="{{ route('dashboard.accounts.show', ['account' => $account->id]) }}">
                  {{ $account->name }}
                </a>
              </td>
              <td>{{ $account->accountType->name}}</td>
              <td>
                Current: ${{ number_format($account->balance->amount ?? 0, 2) }}
                @if (($account->balance->future_amount ?? 0) != ($account->balance->amount ?? 0))
                  <br />
                  Future: ${{ number_format($account->balance->future_amount ?? 0, 2) }}
                @endif
              </td>
              <td>
                @if ($account->owner)
                  <a href="{{ route('dashboard.users.show',['user'=>$account->owner->id])}}">
                    {{ $account->owner->username }}
                  </a>
                @else
                  <span style="color: red;">
                    (Deleted User)
                  </span>
                @endif
              </td>
            </tr>
          @endforeach
      </table>
      {{ $accounts->links() }}
    </div>
  </div>
@endsection
@push('js')
@endpush
