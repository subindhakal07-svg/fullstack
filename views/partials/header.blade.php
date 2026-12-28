<header class="site-header" id="head">
    <div>
      <h1>Herald College Kathmandu</h1>
      <p>"Your Daily Academic & Coding Companion"</p>
    </div>
    <img class="logo"
         src="https://heraldcollege.edu.np/images/footer/footer-logo-dark.svg"
         alt="Herald College Kathmandu logo">
  </header>
<nav>
    <ul class="nav-links">
      <li><a href="index.php#about">About</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Media</a></li>
      <li><a href="index.php#contact">Contact</a></li>
      <li><a href="add.php">Add Course</a></li>
      @if ($username)
        <li><span>{{ $username }}</span></li>
        <li><a href="logout.php">Logout</a></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
