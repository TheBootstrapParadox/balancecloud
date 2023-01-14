@extends('mail.html.main-layout')

@section('content')
<div>
  <p>Hello BalanceCloud Team,</p>

  <p>
    A new user has signed up for BalanceCloud!
  </p>

  <p>
    <strong>Name: </strong> {{ $user->name }} <br/>
    <strong>Username: </strong> {{ $user->username }} <br/>
@if($user->email)
    <strong>Email: </strong> {{ $user->email }} <br/>
@else
    <strong>No Email</strong><br/>
@endif
  </p>

  <p>
    &nbsp;
  </p>

  <p>
    Love,
  </p>
  <p>
    The BalanceCloud Team
  </p>
</div>
@endsection

{{-- @section('footer')@endsection --}}
