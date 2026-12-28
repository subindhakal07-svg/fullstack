@extends('layout')

@section('title', 'Student Learning Resource Platform')

@section('content')
<div class="page-layout">
<main>
      <section id="about">
        <h2>About Us</h2>
        <p>Herald College was founded in 1999. We provide a high standard of education in Nepal.
           Students can earn a UK degree from the University of Wolverhampton while studying in Nepal.
           We are located in Naxal, Kathmandu.</p>
      </section>

      <section id="courses">
        <h2>Our Courses</h2>
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search" value="{{ $search }}">
          <select name="filter">
            <option value="">All</option>
            @foreach ($levels as $option)
              <option {{ $option === $filter ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>
        <div class="card-group">
          @forelse ($rows as $resource)
            @include('partials.resource-card', ['resource' => $resource])
          @empty
            <p>No resources match your search.</p>
          @endforelse
        </div>
        <p class="pages">
          @for ($i = 1; $i <= $totalPages; $i++)
            <a href="index.php?{{ http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]) }}">{{ $i }}</a>
          @endfor
        </p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a> - HTML and CSS guides</li>
          <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a> - web tutorials</li>
          <li><a href="https://www.freecodecamp.org" target="_blank">freeCodeCamp</a> - free coding lessons</li>
        </ul>
      </section>

      <section id="media">
        <h2>Multimedia</h2>
        <figure>
          <img src="https://picsum.photos/id/1/800/400" alt="Student studying on a laptop">
          <figcaption>Students learn best with practice and the right resources.</figcaption>
        </figure>

        <h3>Video</h3>
        <video controls>
          <source src="wowww.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>

        <h3>Study Music</h3>
        <audio controls>
          <source src="be-my-baby.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </section>
    </main>
<aside>
      <h2>Announcements</h2>
      <ul>
        <li>Week 5 workshop is due soon</li>
        <li>Library open until 6 PM</li>
        <li>New coding club starts Friday</li>
      </ul>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </aside>
</div>
@endsection
