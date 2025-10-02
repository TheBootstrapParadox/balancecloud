@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
    <div class="my-16 mx-auto min-w-xl lg:max-w-[80%]" style="height: 100vh">
        <h1 class="mb-8 text-2xl text-primary font-bold">Contact Us</h1>
        <div class="flex lg:gap-16 sm:gap-4 xs:gap-2">
            <div>
                <p>Need help? Have an idea for a new feature? Contact us.</p>
                <p class="small">Please note that we're just a two-man outfit right now and this project is headed by
                    one
                    person, so responses may be delayed.</p>
                @if (isset($status))
                <div class="border-info text-info bg-info border-negative bg-negative text-negative hidden bg-success border-success text-success"></div>
                    <div class="my-2 p-4 border border-{{ $status['type'] }} text-{{ $status['type'] }} rounded-md">
                        {{ $status['message'] }}
                    </div>
                @endif
                <form id="contact-form" method="post" class="flex flex-col gap-2 items-center">
                    @csrf
                    {{-- <div class="my-4 flex gap-2 items-center"> --}}
                        <input name="name" type="text" placeholder="Your name" class="p-1 border border-info rounded-sm w-full">
                    {{-- </div> --}}
                    {{-- <div class="my-4 flex gap-2"> --}}
                        <input name="email" type="email" placeholder="Your e-mail address" class="p-1 border border-info rounded-sm w-full">
                    {{-- </div> --}}
                    {{-- <div class="my-4 flex gap-2"> --}}
                        <select name="subject" placeholder="Choose a subject" class="p-1 border border-info rounded-sm w-full">
                            <option>Just saying hi</option>
                            <option>I need help!</option>
                            <option>I have a feature request</option>
                            <option>I have a bug to report</option>
                            <option>I'd like to buy you a beer</option>
                        </select>
                    {{-- </div> --}}
                    {{-- <div class="my-4 flex gap-2"> --}}
                        <textarea name="message" placeholder="Message" class="p-1 flex-grow=1 resize-none border border-info rounded-md w-full" rows="6"></textarea>
                    {{-- </div> --}}

                    @if (!env('APP_DEBUG'))
                        <button type="submit" data-sitekey="6LdHKLYbAAAAAHHb1SQeeJKNF68XrKAhvINmTVER" data-callback="onSubmit"
                            data-action="submit" class="g-recaptcha cta-button">Send</button>
                    @else
                        <button type="submit" type="submit" class="g-recaptcha cta-button">Send</button>
                    @endif
                </form>
            </div>
            <img src="{{ asset('/images/contact.jpg') }}" class="mb-4 hidden lg:block object-cover" />
        </div>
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
