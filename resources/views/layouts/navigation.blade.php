@php
  // Compteur panier depuis la session
  $cartCount = collect(session('cart.items', []))->sum('quantity');
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex">
        <div class="shrink-0 flex items-center">
          <a href="{{ route('home') }}">
            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
          </a>
        </div>

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
          <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
            {{ __('Accueil') }}
          </x-nav-link>

          {{-- Menu public --}}
          <x-nav-link :href="route('menu')" :active="request()->routeIs('menu')">
            {{ __('Menu') }}
          </x-nav-link>

          @auth
            @if(method_exists(auth()->user(),'hasRole') && auth()->user()->hasRole('admin'))
              <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                {{ __('Dashboard admin') }}
              </x-nav-link>
            @endif
          @endauth
        </div>
      </div>

      {{-- Panier + compte --}}
      <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
        <a href="{{ route('cart.show') }}" class="relative inline-flex items-center px-3 py-2 border rounded-md text-sm bg-white hover:bg-gray-50">
          <span>Panier</span>
          <span id="cart-badge"
                class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[22px]">
            {{ $cartCount }}
          </span>
        </a>

        <x-dropdown align="right" width="48">
          <x-slot name="trigger">
            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
              <div>{{ auth()->check() ? (Auth::user()->name ?? 'Mon compte') : __('Compte') }}</div>
              <div class="ms-1">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </div>
            </button>
          </x-slot>

          <x-slot name="content">
            @guest
              @if (Route::has('login'))
                <x-dropdown-link :href="route('login')">{{ __('Se connecter') }}</x-dropdown-link>
              @endif
              @if (Route::has('register'))
                <x-dropdown-link :href="route('register')">{{ __('Créer un compte') }}</x-dropdown-link>
              @endif
            @else
              @if (Route::has('profile.edit'))
                <x-dropdown-link :href="route('profile.edit')">{{ __('Profil') }}</x-dropdown-link>
              @endif
              <form method="POST" action="{{ route('logout') }}">@csrf
                <x-dropdown-link :href="route('logout')"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  {{ __('Se déconnecter') }}
                </x-dropdown-link>
              </form>
            @endguest
          </x-slot>
        </x-dropdown>
      </div>

      {{-- Burger mobile --}}
      <div class="-me-2 flex items-center sm:hidden">
        <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
          <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
            <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16" />
            <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden"
                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  {{-- Menu responsive --}}
  <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm:hidden">
    <div class="pt-2 pb-3 space-y-1">
      <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
        {{ __('Accueil') }}
      </x-responsive-nav-link>
      <x-responsive-nav-link :href="route('menu')" :active="request()->routeIs('menu')">
        {{ __('Menu') }}
      </x-responsive-nav-link>
      <x-responsive-nav-link :href="route('cart.show')" :active="request()->routeIs('cart.show')">
        {{ __('Panier') }}
        <span class="ms-2 inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full min-w-[22px]">
          {{ $cartCount }}
        </span>
      </x-responsive-nav-link>
      <x-nav-link :href="route('client.orders.index')" :active="request()->routeIs('client.orders.index')">
       Mes commandes
      </x-nav-link>


      @auth
        @if(method_exists(auth()->user(),'hasRole') && auth()->user()->hasRole('admin'))
          <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
            {{ __('Dashboard admin') }}
          </x-responsive-nav-link>
        @endif
      @endauth
    </div>
  </div>
</nav>
