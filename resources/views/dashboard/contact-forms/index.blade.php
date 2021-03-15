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
                  <div>
                    <strong>Referer:</strong>
                    {{ $form->meta['referer'] ?? 'none' }}
                  </div>
                  <div>
                    <strong>User Agent:</strong>
                    {{ $form->meta['user_agent'] }}
                  </div>
                @elseif (Arr::has($form->metadata, 'app')) {{-- App --}}
                  <div>
                    <strong>App Version:</strong> {{ $form->meta['app']['version']['version_number'] }} ({{ $form->meta['app']['version']['version_code'] }})
                  </div>
                  <div>
                    <strong>Device: </strong> {{ $form->meta['device']['model'] }}
                  </div>
                  <div>
                    <strong>OS: </strong> {{ $form->meta['device']['platform'] }} {{ $form->meta['device']['version'] }}
                  </div>
                  <span style="font-size:0.5rem;line-height:0.5rem;">@json($form->meta, JSON_PRETTY_PRINT)</span>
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
