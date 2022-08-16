@extends('layouts.app')
@section('title', 'What\'s New | Admin')
@section('content')
  <div class="container pb-5">
    <div class="row">
      <h2>{{ $whatsNew->version }} ({{ $whatsNew->version_type }})</h2>
    </div>

    <div class="row">
      <p>
      @parsedown($whatsNew->updates)
      </p>
    </div>

    <div class="row">
      <button type="button" data-action="delete" class="btn btn-danger">
        <icon class="fas fa-trash"></icon>
        Delete this entry
      </button>
    </div>

  </div>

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

      $(document).on('keydown', ($evt) => {
        const { key, metaKey, ctrlKey } = $evt;
        if (key.toLowerCase() === 'delete' || (key.toLowerCase() === 'backspace' && (metaKey || ctrlKey))) {
          confirmAndDelete();
        }
      });
    });
  </script>
@endpush
