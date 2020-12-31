<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ isset($page_class) ? $page_class : "full-screen"}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <link rel="stylesheet" href="https://unpkg.com/bootstrap-material-design@4.1.1/dist/css/bootstrap-material-design.min.css" integrity="sha384-wXznGJNEXNG1NFsbm0ugrLFMQPWswR3lds2VeinahP8N0zJw9VWSopbjv2x7WCvX" crossorigin="anonymous"> --}}
{{--
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
--}}
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('/js/app.js') }}" defer></script>

    <!-- Styles -->
    <link href="{{ asset('/css/app.css') }}" rel="stylesheet">

    <!-- Ad Mob -->
    <script data-ad-client="ca-pub-0429292532295045" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
</head>
<body class="{{ isset($page_class) ? $page_class : "home"}}">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light" style="background-color:#fff;">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                {{-- <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a> --}}
                                <a class="nav-link" href="https://app.balancecloud.app/#/signin">{{ __('Sign In') }}</a>
                            </li>
                            <li class="nav-item">
                                @if (Route::has('register'))
                                    {{-- <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a> --}}
                                    <a class="nav-link" href="https://app.balancecloud.app/#/signup">{{ __('Sign Up') }}</a>
                                @endif
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-5 mb-5">
            @yield('content')
        </main>
    </div>
    <footer class="footer">
        <div class="container">
            <span class="text-muted">
              <a href="{{ route('terms')}}">Terms &amp; Conditions</a>
              |
              <a href="{{ route('privacy')}}">Privacy Policy</a>
              |
              Copyright &copy; {{ date('Y') }}, BalanceCloud.
            </span>
        </div>
    </footer>
    <script src="https://www.gstatic.com/firebasejs/8.2.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.2.1/firebase-analytics.js"></script>
    <script>var firebaseConfig = {apiKey: "AIzaSyDuyj6yp6Tq5ng50P1VApogO_ZCNKC-yxQ",authDomain: "balance-your-checkbook.firebaseapp.com",databaseURL: "https://balance-your-checkbook.firebaseio.com",projectId: "balance-your-checkbook",storageBucket: "balance-your-checkbook.appspot.com",messagingSenderId: "650692486659",appId: "1:650692486659:web:98aa60a31ba09d59371036",measurementId: "G-N6VH4TLNFC"};firebase.initializeApp(firebaseConfig);firebase.analytics();</script>
  </body>
</html>
