@extends('layout')

@section('title', $heading)

@section('content')
<main class="form-page">
  <section>
    <h2>{{ $heading }}</h2>
    @foreach ($errors as $error)
      <p class="errors">{{ $error }}</p>
    @endforeach
    <form method="post" enctype="multipart/form-data" class="course-form">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" maxlength="150" value="{{ $title }}">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="500">{{ $description }}</textarea>
      <label for="level">Level</label>
      <select id="level" name="level">
        @foreach ($levels as $option)
          <option {{ $option === $level ? 'selected' : '' }}>{{ $option }}</option>
        @endforeach
      </select>
      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
      <button type="submit">{{ $button }}</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
@endsection
