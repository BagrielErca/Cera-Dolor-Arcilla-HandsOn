<nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Bloggers</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('website.index') ? 'active' : '' }}" href="{{ route('website.index') }}">User</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('blogs.index') ? 'active' : '' }}" href="{{ route('blogs.index') }}">Blogs</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('blogs.create') ? 'active' : '' }}" href="{{ route('blogs.create') }}">New Blog</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('trash.index') ? 'active' : '' }}" href="{{ route('trash.index') }}">Trash</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
