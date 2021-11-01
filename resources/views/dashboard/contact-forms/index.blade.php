@extends('layouts.app')
@section('title', 'Contact Forms | Admin')
@section('content')
  <div class="container pb-5">
    <h1>Contact Requests</h1>
    <table class="table">
      <colgroup>
      <col style="width: 60%;" class="contact-form">
      <col style="width: 40%;" class="contact-meta">
      </colgroup>
      <thead>
        <tr>
          <th>Message</th>
          <th>Meta</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($forms as $form)
          <tr>
            <td>
              <div>
                <strong>Date:</strong> {{ $form->created_at }}
              </div>
              <div>
                <strong>From:</strong>
                @if ($form->user_id)
                  <a href="{{ route('dashboard.users.show', [ 'user' => $form->user_id ] )}}">
                @else
                  <a href="mailto:{{ $form->email }}">
                @endif
                  {{ $form->name }}
                </a>
              </div>
              <div>
                {{ $form->subject }}
              </div>
              <div>
                {!! nl2br($form->message) !!}
              </div>
            </td>
            <td>
              <div class="json">
                @if (Arr::has($form->metadata, 'referer')) {{-- Web --}}
                  <dl>
                    <dt>Referer:</dt>
                    <dd>{{ $form->metadata['referer'] ?? 'none' }}</dd>

                    <dt>User Agent:</dt>
                    <dd>{{ $form->metadata['user_agent'] }}</dd>
                    
                    @if (Arr::has($form->metadata, 'ip_address'))
                    <dt>IP Address:</dt>
                    <dd><a href="https://whatismyipaddress.com/ip/{{ $form->metadata['ip_address'] }}" target="_blank">{{ $form->metadata['ip_address'] }}</a></dd>
                    @endif
                  </dl>
                @elseif (Arr::has($form->metadata, 'app')) {{-- App --}}
                  <dl>
                    <dt><strong>App Version:</strong></dt>
                    <dd>{{ $form->metadata['app']['version']['version_number'] }} ({{ $form->metadata['app']['version']['version_code'] }})</dd>

                    <dt><strong>Device: </strong></dt>
                    <dd>{{ $form->metadata['device']['model'] }}</dd>

                    <dt><strong>OS: </strong></dt>
                    <Dd>{{ $form->metadata['device']['platform'] }} {{ $form->metadata['device']['version'] }}</dd>
                  </dl>

                  <span style="font-size:0.5rem;line-height:0.5rem;">@json($form->metadata, JSON_PRETTY_PRINT)</span>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
@push('js')
@endpush
@push('css')
@endpush
