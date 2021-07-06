<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ isset($page_class) ? $page_class : "full-screen"}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- <link rel="stylesheet" href="https://unpkg.com/bootstrap-material-design@4.1.1/dist/css/bootstrap-material-design.min.css" integrity="sha384-wXznGJNEXNG1NFsbm0ugrLFMQPWswR3lds2VeinahP8N0zJw9VWSopbjv2x7WCvX" crossorigin="anonymous"> --}}
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <title>@yield('title', 'Balance Your Checkbook like the old days!') | {{ config('app.name', 'Site') }}</title>
    <link href="{{ asset('/css/app.css') }}" rel="stylesheet">
    @stack('css')
</head>
<body class="{{ isset($page_class) ? $page_class : "home"}}">
    <div id="app">
        @include('layouts.navbar')
        <main class="py-5 mb-5">
            @yield('content')
        </main>
    </div>
    @include('layouts.footer')
    <script src="https://www.gstatic.com/firebasejs/8.2.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.2.1/firebase-analytics.js"></script>
    <script>var firebaseConfig = {apiKey: "AIzaSyDuyj6yp6Tq5ng50P1VApogO_ZCNKC-yxQ",authDomain: "balance-your-checkbook.firebaseapp.com",databaseURL: "https://balance-your-checkbook.firebaseio.com",projectId: "balance-your-checkbook",storageBucket: "balance-your-checkbook.appspot.com",messagingSenderId: "650692486659",appId: "1:650692486659:web:98aa60a31ba09d59371036",measurementId: "G-N6VH4TLNFC"};firebase.initializeApp(firebaseConfig);firebase.analytics();</script>
    {{-- <script data-ad-client="ca-pub-0429292532295045" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script> --}}
    <script src="{{ asset('/js/app.js') }}"></script>
    <script data-ad-client="ca-pub-0429292532295045" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    @stack('js')
</body>
</html>
