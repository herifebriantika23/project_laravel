<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Rexus Bookstore')</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
      rel="stylesheet"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sidebars.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}" />
  </head>

  <body>
    <div class="d-flex" style="min-height: 100vh;">
      
      <!-- Sidebar -->
      @include('partials.sidebar')

      <!-- Content -->
      <div id="contentWrapper" class="flex-grow-1 d-flex flex-column" style="margin-left: 250px;">

        <!-- Navbar -->
        @include('partials.navbar')

        <!-- Main Content -->
        <main>
          @yield('content')
        </main>

        <!-- Footer -->
        @include('partials.footer')
      </div>
    </div>

    <!-- Bootstrap & Custom JS -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('assets/js/sidebars.js') }}"></script>
  </body>
</html>

