<div id="sidebar"
     class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark position-fixed top-0 start-0 vh-100">

    <!-- Brand / Logo -->
    <a href="{{ url('/') }}" class="d-flex align-items-center justify-content-start text-white text-decoration-none">
        <img src="{{ asset('assets/brand/logo.png') }}" alt="Logo" width="38" height="38" class="me-2">
        <span class="fs-5 fw-bold">Rexus Bookstore</span>
    </a>

    <hr>

    <!-- Navigation -->
    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" 
               class="nav-link d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active' : 'text-white' }}">
                <div class="d-flex align-items-center justify-content-center me-3">
                    <i class="bi bi-speedometer2 fs-5"></i>
                </div>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('books.index') }}" 
               class="nav-link d-flex align-items-center {{ request()->routeIs('books.*') ? 'active' : 'text-white' }}">
                <div class="d-flex align-items-center justify-content-center me-3">
                    <i class="bi bi-book fs-5"></i>
                </div>
                <span>Books</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('categories.index') }}" 
               class="nav-link d-flex align-items-center {{ request()->routeIs('categories.*') ? 'active' : 'text-white' }}">
                <div class="d-flex align-items-center justify-content-center me-3">
                    <i class="bi bi-grid-1x2 fs-5"></i>
                </div>
                <span>Categories</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('publishers.index') }}" 
               class="nav-link d-flex align-items-center {{ request()->routeIs('publishers.*') ? 'active' : 'text-white' }}">
                <div class="d-flex align-items-center justify-content-center me-3">
                    <i class="bi bi-journal-text fs-5"></i>
                </div>
                <span>Publishers</span>
            </a>
        </li>

    </ul>

    <hr>

    <!-- Footer -->
    <div class="text-center small">
        <div class="text-white-50">Logged in as:</div>
        <strong>Admin</strong>
    </div>
</div>
