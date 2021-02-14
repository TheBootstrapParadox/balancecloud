@extends('mail.html.main-layout')

@section('content')
<div>
  <p>Hello {{ $user->name }},</p>

  <p>
    Thank you for providing your email address upon sign up. Your email will be used in the event you forgot your password, so that you can reset it and get back into BalanceCloud.
    In accordance with our privacy policy, your personal information will not be sold or given to any third party. If you ever wish to delete your BalanceCloud data and remove our account, please do not hesitate to contact us.
  </p>

  <p>
    When signing in, while using either the mobile app or the <a href="https://app.balancecloud.app" target="_blank">>website</a>, remember to use your username and not email.
  </p>

  <p>
    <strong>Username: </strong> {{ $user->username }} <br/>
    <strong>Password: </strong> (the password you had supplied during signup)
  </p>

  <p>
    We hope you love using BalanceCloud. Tell your friends. Or don't. It can be our little secret.
  </p>

  <p>
    &nbsp;
  </p>

  <p>
    Best regards,
  </p>
  <p>
    The BalanceCloud Team
  </p>
</div>
@endsection
