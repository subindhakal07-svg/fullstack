@extends('layout')

@section('title', 'Register')

@section('content')
<main class="form-page">
  <section>
    <h2>Register</h2>
    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif
    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username" maxlength="50" value="{{ $typed }}">
      <input type="password" name="password" placeholder="Password">
      <button type="submit">Register</button>
    </form>
  </section>
</main>
@endsection
