@extends('layouts.app')
@php
$page_class = "full-screen splash";
@endphp
@section('content')
<div class="container-fluid my-1 py-5">
  <h3>Miss your old checkbook?</h3>
  <div class="row">
      <div class="col-sm-12">
          <p>
            Look. We can't all be millenials. We don't use our phone
            for everything. We don't use the hottest new app from our
            Credit Unions to pay for our 12oz. coffee sourced from
            fair trade vendors in South America. Or maybe we are, but
            we just happen to be hung up on the old-fashioned ways of life.
          </p>
          <p>
            We can't all be carrying our checkbooks around with us,
            though. Those things are kinda massive, what with our
            phones taking up the bulks of our pockets.
          </p>

          <h3>Enter BalanceCloud</h3>

          <p>
            I made this app like five years ago when making web apps
            for phones was still cool. I called it "Balance Your
            Checkbook" at the time, and it was a mild hit. I guess I
            can't let go of the past, either. This evolution of
            "Balance Your Checkbook" allows users to sync their
            balance data across devices, whether they're using their
            iPad or iPhone, or even signing in on the web. I try to
            keep a unified experience across all devices.
          </p>
          <p>
            Use of the app is free, though it is ad-supported so I can keep the
            lights on, so to speak.
          </p>
          <p>
            Give it a spin on your mobile device. Download the app or sign up (for a limited time) at
            <a href="https://app.balancecloud.app/?#/signup" target="_blank">app.balancecloud.app</a>!
            There's no cost to you.
          </p>
          <p class="small">
            * Standard data rates may apply; see your mobile carrier for more
            details.
          </p>
      </div>
    </div>
    <div class="row badge-link my-3">
      <div class="col-xs-12 col-md-6 col-lg-4 offset-lg-2">
          {{-- <a type="button" class="btn btn-raised btn-block btn-success text-white" href="https://app.balancecloud.app/#/signup">Sign up!</a> --}}
          {{-- <a type="button" class="btn btn-raised btn-block" href="https://app.balancecloud.app/#/login">Already signed up? Sign In!</a> --}}

          <a target="_blank" href="https://apps.apple.com/us/app/balancecloud/id1553796949?itsct=apps_box&amp;itscg=30200" style="display: inline-block; text-align: center; overflow: hidden; border-radius: 13px; width: 100%; height: 83px;">
            <img src="https://tools.applemediaservices.com/api/badges/download-on-the-app-store/black/en-US?size=250x83&amp;releaseDate=1428883200&h=369f05c12c27792ca4f1236730083019" alt="Download on the App Store" style="border-radius: 13px; width: 250px; height: 83px;">
          </a>
      </div>
      <div class="col-xs-12 col-md-6 col-lg-4 ">
          <a target="_blank" href="https://play.google.com/store/apps/details?id=app.balancecloud&pcampaignid=pcampaignidMKT-Other-global-all-co-prtnr-py-PartBadge-Mar2515-1" style="text-align:center; display: inline-block; overflow: hidden; width: 100%;">
            <img style="width: 275px;" alt="Get it on Google Play" src="https://play.google.com/intl/en_us/badges/static/images/badges/en_badge_web_generic.png"/>
          </a>
      </div>
  </div>
</div>
@endsection
@push('js')
<script src="https://www.google.com/recaptcha/api.js"></script>
@endpush
