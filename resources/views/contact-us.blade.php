@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
    <div class="container my-5" style="height: 100vh">
        <div class="row">
            <div class="col-xs-12">
                <h2>Contact Us</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 order-xs-1 order-md-12 col-md-4">
                <img src="{{ asset('/images/contact.jpg') }}" />
            </div>
            <div class="col-xs-12 order-xs-12 order-md-1 col-md-8">
                <p>Need help? Have an idea for a new feature? Contact us.</p>
                <p class="small">Please note that we're just a two-man outfit right now and this project is headed by one
                    person, so responses may be delayed.</p>
                @if (isset($status))
                    <div class="alert alert-{{ $status['type'] }}" role="alert">
                        {{ $status['message'] }}
                    </div>
                @endif
                <form id="contact-form" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="name">Your name</label>
                        <input name="name" type="text" class="form-control" id="name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input name="email" type="email" class="form-control" id="email">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select name="subject" class="form-control" id="subject">
                            <option>Just saying hi</option>
                            <option>I need help!</option>
                            <option>I have a feature request</option>
                            <option>I have a bug to report</option>
                            <option>I'd like to buy you a beer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" class="form-control" id="messages" rows="6"></textarea>
                    </div>

                    @if (!env('APP_DEBUG'))
                        <button type="submit" data-sitekey="6LdHKLYbAAAAAHHb1SQeeJKNF68XrKAhvINmTVER"
                            data-callback="onSubmit" data-action="submit" class="g-recaptcha btn btn-primary">Send</button>
                    @else
                        <button type="submit" type="submit" class="g-recaptcha btn btn-primary">Send</button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <style>
        .site-name {
            color: #214821;
        }
    </style>
@endsection
@if (!env('APP_DEBUG'))
    @push('js')
        <script src="https://www.google.com/recaptcha/api.js"></script>
        <script>
            function onSubmit(token) {
                const form = document.getElementById("contact-form");
                const h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'generated';
                h.value = new Date().getTime();
                form.appendChild(h);
                form.submit();
            }
        </script>
    @endpush
@endif
