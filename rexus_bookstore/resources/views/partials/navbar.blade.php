<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container-fluid">

    <!-- Sidebar Toggle Button -->
    <button class="btn btn-dark me-3" type="button"
      data-bs-toggle="collapse" data-bs-target="#sidebar" aria-controls="sidebar"
      aria-expanded="true" aria-label="Toggle sidebar">
      <i class="bi bi-list fs-4"></i>
    </button>

    <div class="d-flex align-items-center ms-auto">
      <!-- Search Form -->
      <form class="d-none d-md-flex me-3">
        <div class="input-group">
          <input class="form-control" type="text" placeholder="Search..." />
          <button class="btn btn-primary" type="button">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>

      <!-- User Dropdown -->
      <ul class="navbar-nav mb-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown"
            role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-5"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><hr class="dropdown-divider" /></li>
            <li><a class="dropdown-item text-danger" href="/">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>

  </div>
</nav>