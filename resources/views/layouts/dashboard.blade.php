<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <title>@yield('title', 'Dashboard')</title>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="{{ asset('assets/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
  <!-- Google Material Symbols -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet" />
  <!-- Flatpickr Date Picker -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  
  @stack('styles')
  
  <style>
    body {
      font-family: 'Open Sans', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }

    .main-content {
      background: transparent !important;
    }

    .content-wrapper {
      background: transparent;
      min-height: calc(100vh - 2rem);
      padding-bottom: 2rem;
    }

    /* Smooth Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(0, 0, 0, 0.05);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    /* Page animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .content-wrapper > * {
      animation: fadeInUp 0.6s ease-out;
    }

    /* Remove default dark background */
    .min-height-300 {
      display: none;
    }

    /* Better card shadows */
    .card {
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08) !important;
      border: none !important;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12) !important;
    }

    /* Footer improvements */
    .footer {
      background: transparent !important;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
      margin-top: 2rem;
    }
  </style>
  <style>
    /* Notification dropdown fixes */
    .main-content {
      position: relative;
      z-index: 1;
    }
    
    .navbar {
      position: relative;
      z-index: 1040;
    }
    
    .dropdown-menu {
      z-index: 1060 !important;
    }
  </style>
</head>

<body class="g-sidenav-show">

  @include('partials.sidebar')

  <main class="main-content position-relative border-radius-lg">
    @include('partials.navbar')

    <div class="container-fluid content-wrapper">
      @yield('content')
    </div>

    @include('partials.footer')
  </main>

  @include('partials.scripts')
</body>

</html>
