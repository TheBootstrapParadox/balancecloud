@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Miss your old checkbook?</h5>
            <div class="row">
                <div class="col-sm-8">
                    <p class="card-text">Look. We can't all be millenials. We don't use our phone for everything. We don't use the hottest new app from our Credit Unions to pay for our 12oz. coffee sourced from fair trade vendors in South America. Or maybe we are, but we just happen to be hung up on the old-fashioned ways of life.</p>
                    <p class="card-text">We can't all be carrying our checkbooks around with us, though. Those things are kinda massive, what with our phones taking up the bulks of our pockets.</p>
                    <p class="card-text">Enter <strong>BalanceCloud</strong>.</p>
                    <p class="card-text">I made this app like five years ago when making web apps for phones was still cool. I called it "Balance Your Checkbook" at the time, and it was a mild hit. I guess I can't let go of the past, either.</p>
                    <p class="card-text"></p>
                </div>
                <div class="col-sm-4">
                    <a type="button" class="btn btn-raised btn-block btn-success text-white" href="https://app.balancecloud.app/#/signup">Sign up!</a>
                    <a type="button" class="btn btn-raised btn-block" href="https://app.balancecloud.app/#/login">Already signed up? Sign In!</a>
                </div>
        </div>
    </div>
</div>
@endsection
