@extends('layout')

@section('title', 'Delete Course')

@section('content')
<main class="form-page">
  <section>
    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif
    <p>Are you sure you want to delete <strong>{{ $title }}</strong>?</p>
    <form method="post" class="course-form">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
@endsection
