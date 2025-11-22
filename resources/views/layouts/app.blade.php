<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  

  <title>{{ config('app.name', 'Laravel') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Assets -->
  @vite(['resources/css/app.css','resources/js/app.js'])
  @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-100">
  <div class="min-h-screen">
    @include('layouts.navigation')

    {{-- Header optionnel (si <x-app-layout>) --}}
    @isset($header)
      <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
          {{ $header }}
        </div>
      </header>
    @endisset

    {{-- Flash messages --}}
    @if(session('ok'))
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">
          {{ session('ok') }}
        </div>
      </div>
    @endif
    @if($errors->any())
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md">
          <ul class="list-disc ms-5">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <!-- Page Content -->
    <main class="py-6">
      @isset($slot)
        {{ $slot }}          {{-- mode <x-app-layout> --}}
      @else
        @yield('content')    {{-- mode @extends/@section --}}
      @endisset
    </main>
  </div>

  @stack('scripts')
</body>
</html>
