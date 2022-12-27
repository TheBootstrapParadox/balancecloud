@extends('layouts.app')
@section('title', 'What\'s New | Admin')
@section('content')
  <div class="container pb-5">
    <h1>What's New?!</h1>
    <table class="table">
      <colgroup>
      <col style="width: 10%" class="version-name">
      <col style="width: 10%;" class="version-type">
      <col style="width: 80%;" class="version-description">
      </colgroup>
      <thead>
        <tr>
          <th>Version</th>
          <th>Type</th>
          <th>Description</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($whatsNew as $item)
          <tr>
            <td>
              <strong>
                <a href="{{ route('dashboard.whats-new.edit', ['whats_new' => $item->id]) }}">
                  {{ $item->version }}
                </a>
              </strong>
              <br />
              <em>
                {{ $item->created_at->format('M d, Y') }}
              </em>
            </td>
            <td>
              {{ $item->version_type }}
            </td>
            <td>
              @parsedown($item->updates)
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
