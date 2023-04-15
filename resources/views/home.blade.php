@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p>
                      You are logged in!
                    </p>
                    <p>
                      If you are looking for the mobile web app, please <a href="https://app.balancecloud.app/" target="_blank">click here</a>.
                    </p>
                    <p>
                      <strong>Warning</strong>: You may have to log in again.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script src="https://www.google.com/recaptcha/api.js"></script>
@endpush
