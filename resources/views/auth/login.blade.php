@php
$has_dashboard = request()->has('dashboard');
@endphp
@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<main class="d-flex align-items-center justify-content-center bg-light" style="min-height: {{ $has_dashboard ? '70' : '80' }}vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-body p-5">
@if($has_dashboard)
                        <div class="text-center mb-4">
                            <img src="{{ asset('/images/balancecloud.png') }}" alt="BalanceCloud" class="mb-3" height="80">
                            <h2 class="font-weight-bold">Sign in to your account</h2>
                            <p class="text-muted">Track your finances with complete privacy</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success mb-4">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input id="username" type="text" name="username" value="{{ old('username') }}"
                                    class="form-control @error('username') is-invalid @enderror" required autofocus>

                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" required>

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group d-flex justify-content-between align-items-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                    <label class="custom-control-label" for="remember">Remember me</label>
                                </div>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: var(--secondary-color);">
                                        Forgot your password?
                                    </a>
                                @endif
                            </div>

                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-block btn-primary" style="background-color: var(--primary-color);">
                                    Sign in
                                </button>
                            </div>
                        </form>
@else
                        <div class="text-center mb-4">
                            <img src="{{ asset('/images/balancecloud.png') }}" alt="BalanceCloud" class="mb-3" height="80">
                            <h2 class="font-weight-bold">BalanceCloud</h2>
                            <p class="text-muted">Track your finances with complete privacy at <a href="https://app.balancecloud.app" style="color: var(--secondary-color);">app.balancecloud.app</a></p>
                        </div>
@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
{{-- @push('js')
<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
  function onSubmit(token) {
    document.getElementById("login").submit();
  }
</script>
@endpush --}}
