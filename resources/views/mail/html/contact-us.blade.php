@extends('mail.html.main-layout')

@section('content')
  <style>
    th {
      text-align: left;
    }
  </style>
  <p>
    A message has arrived via the Contact Form, either on the web or from the mobile app.
  </p>

  <table>
    <tr>
      <th class="key">Name</th>
      <td class="value">{{ $contact->name }}</td>
    </tr>
    <tr>
      <th class="key">Email</th>
      <td class="value">{{ $contact->email }}</td>
    </tr>
    <tr>
      <th class="key">Subject</th>
      <td class="value">{{ $contact->subject }}</td>
    </tr>
    <tr>
      <th colspan="2">Message</th>
    </tr>
    <tr>
      <td colspan="2">{!! nl2br($contact->message) !!}</td>
    </tr>
@if ($contact->meta !== null)
    <tr>
      <th colspan="2">Meta</th>
    </tr>
    <tr>
      <td colspan="2">
        <span style="font-family:monospace;white-space:pre;font-size:10pt;">
@json($meta, JSON_PRETTY_PRINT)
        </span>
      </td>
    </tr>
@endif
  </table>
@endsection
