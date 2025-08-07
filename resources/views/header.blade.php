<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">E-Com</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarScroll">
      <!-- Left-side links -->
      <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/myorder">Orders</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/cartlist">Add To Cart</a>
        </li>
      </ul>

      <!-- Right-side search + dropdown -->
      <div class="d-flex align-items-center gap-3">
        <!-- Search -->
        <form action="/search" class="d-flex me-3" role="search">
          <input class="form-control me-2 search-box" type="search" name="query" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>

        <!-- Dropdown or Login -->
        @if(Session::has('user'))
          <div class="dropdown">
            <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              {{ Session::get('user')['name'] }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/logout">Logout</a></li>
            </ul>
          </div>
        @else
          <a class="btn btn-outline-primary" href="/login">Login</a>
        @endif
      </div>
    </div>
  </div>
</nav>
