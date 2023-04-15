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
              {{-- <li class="nav-item">
                  <a class="nav-link" href="{{ route('home') }}">Home</a>
              </li> --}}
              @if(Auth::check())
                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('multiple-transactions.index') }}">Add multiple transactions</a>
                </li> --}}
              @endif
              {{-- @role('admin')
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.users.index') }}">Users</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.accounts.index') }}">Accounts</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.transactions.index') }}">Transactions</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.whats-new.index') }}">What's New</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('dashboard.contact-forms.index') }}">Contact Requests</a>
                </li>
              @else --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact-us') }}">Contact Us</a>
                </li>
              {{-- @endrole --}}
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ml-auto">
                <!-- Authentication Links -->
                @guest
                    <li class="nav-item">
                        {{-- <a class="nav-link" href="{{ route('login') }}">{{ __('Sign In') }}</a> --}}
                        <a class="nav-link" href="https://app.balancecloud.app/#/signin">{{ __('Sign In') }}</a>
                    </li>
                    <li class="nav-item">
                        @if (Route::has('register'))
                            {{-- <a class="nav-link" href="{{ route('register') }}">{{ __('Sign Up') }}</a> --}}
                            <a class="nav-link" href="https://app.balancecloud.app/#/signup">{{ __('Sign Up') }}</a>
                        @endif
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name ?? Auth::user()->username }} <span class="caret"></span>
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
