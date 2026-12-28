@extends('layout')

@section('title', 'Login')

@section('content')
<main class="form-page">
  <section>
    <h2>Login</h2>
    @if ($error)
      <p class="errors">{{ $error }}</p>
    @endif
    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username" maxlength="50" value="{{ $typed }}">
      <input type="password" name="password" placeholder="Password">
      <button type="submit">Login</button>
    </form>
  </section>
</main>
@endsection
