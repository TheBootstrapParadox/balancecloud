@extends('layouts.app')
@section('title', 'What\'s New | Admin')
@section('content')
<form action="{{ route('dashboard.whats-new.update', $whatsNew->id) }}" method="POST">
  @method('PUT')
  @csrf
  <div class="container pb-5">
    <div class="form-group">
      <label for="version">Version Number</label>
      <input type="text" class="form-control" id="version" name="version" value="{{ $whatsNew->version }}">
    </div>

    <div class="form-group">
      <div class="form-check form-check-inline">
        <input type="radio" class="form-check-input" name="version_type" id="server-check" value="server">
        <label class="form-check-label" for="server-check">Server</label>
      </div>
      <div class="form-check form-check-inline">
        <input type="radio" class="form-check-input" name="version_type" id="client-check" value="client">
        <label class="form-check-label" for="client-check">Client</label>
      </div>
      <div class="form-check form-check-inline">
        <input type="radio" class="form-check-input" name="version_type" id="both-check" value="both">
        <label class="form-check-label" for="both-check">Both</label>
      </div>
    </div>

    <div class="form-group">
      <label for="updates">Updates</label>
      <textarea class="form-control" name="updates" id="updates">{{ $whatsNew->updates}}</textarea>
    </div>

    <div class="btn-group">
      <button type="button" data-action="delete" class="btn btn-danger">
        <icon class="fas fa-trash"></icon>
        Delete
      </button>
      <button type="submit" class="btn btn-primary">
        <icon class="fas fa-check"></icon>
        Save
      </button>
    </div>
  </div>
</form>
@endsection
@push('js')
  <script>
    function confirmAndDelete () {
      const response = confirm("Are you sure? This action cannot be undone");
      if (response == true) {
        axios.delete(`{{ route('dashboard.whats-new.destroy', ['whats_new' => $whatsNew]) }}`)
        .then(() => {
          setTimeout(() => window.history.back(), 0);
        })
        .catch((error) => {
          alert("An error occurred whilst trying to complete this action.");
          console.log(error);
        })
      }
    }
    $(document).ready(function() {
      $('[data-action="delete"]').on('click', confirmAndDelete);
    });
  </script>
@endpush