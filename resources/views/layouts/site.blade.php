<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @hasSection('description')
  <meta name="description" content="@yield('description')">
  @endif
  <title>@yield('title') - غرضك قريب</title>
  <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">

  <link rel="preload" href="{{ asset('assets/fonts/tajawal-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">

  {{-- ملفات CSS المشتركة --}}
  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/layout.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  @stack('styles')
</head>
<body>

  @section('header')
    @include('partials.header')
  @show

  @yield('content')

  @include('partials.footer')

  @stack('modals')

  <div @class(['toast', 'toast--error' => session('toast_type') === 'error']) id="toast" role="status" aria-live="polite" data-message="{{ session('toast') }}" hidden></div>

  @stack('libraries')
  <script defer src="{{ asset('assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
