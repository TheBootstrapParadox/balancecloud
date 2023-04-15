@extends('layouts.app')
@php
$page_class = "full-screen splash";
@endphp
@section('content')
<div class="container-fluid my-1 py-5">
    <h3>Your password has been reset.</h3>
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
