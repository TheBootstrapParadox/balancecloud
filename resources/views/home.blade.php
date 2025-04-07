@extends('layouts.app')

@section('content')
<div class="container" style="height: 75vh;">
    <div class="row justify-content-center">
        <div class="col-md-8 py-5">
            <p class="flex justify-content-center">
                <img src="{{ asset('/images/balancecloud.png') }}" alt="Logo" class="img-fluid" />
                Click on <strong>Launch App</strong> above to launch BalanceCloud.
            </p>
        </div>
    </div>
</div>
@endsection
@push('js')
<script src="https://www.google.com/recaptcha/api.js"></script>
@endpush
