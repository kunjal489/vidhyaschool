<!-- Header -->
<header class="main-header clearfix" role="header">
  <div class="logo">
    <a href="{{ route('home') }}"><em>Grad</em> School</a>
  </div>

  <a href="#menu" class="menu-link">
    <i class="fa fa-bars"></i>
  </a>

  <nav id="menu" class="main-nav" role="navigation">
    <ul class="main-menu">

      <li>
        <a href="{{ route('home') }}"
           class="{{ request()->routeIs('home') ? 'active' : '' }}">
          Home
        </a>
      </li>

      <li class="has-submenu">
        <a href="{{ route('about') }}"
           class="{{ request()->routeIs('about') ? 'active' : '' }}">
          About Us
        </a>
        <ul class="sub-menu">
        </ul>
      </li>

      <li>
        <a href="{{ route('courses') }}"
           class="{{ request()->routeIs('courses') ? 'active' : '' }}">
          Courses
        </a>
      </li>

      <li>
        <a href="{{ route('career') }}"
           class="{{ request()->routeIs('career') ? 'active' : '' }}">
          Career
        </a>
      </li>

     <li>
    <a href="{{ route('gallary') }}"
       class="{{ request()->routeIs('gallary') ? 'active' : '' }}">
        Gallary
    </a>
</li>


      <li>
        <a href="{{ route('contact') }}"
           class="{{ request()->routeIs('contact') ? 'active' : '' }}">
          Contact
        </a>
      </li>

    </ul>
  </nav>
</header>
