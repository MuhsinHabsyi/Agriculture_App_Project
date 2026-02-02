<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 flex">

        <aside class="w-64 bg-white border-r border-gray-100 hidden md:flex flex-col">
            <div class="h-16 flex items-center justify-center border-b border-gray-100">
                <span class="text-gray-400 text-xs font-semibold">MENU</span>
            </div>

            <nav class="p-4 space-y-2 flex-1">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Dashboard
                </a>
                <a href="{{ route('fields.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('fields.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Fields Management
                </a>
                <a href="{{ route('activities.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('activities.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Daily Activities
                </a>
                <a href="{{ route('materials.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('materials.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Stok Bahan Baku
                </a>
                <a href="{{ route('rice.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('rice.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Gudang Beras
                </a>

                @if(Auth::user()->role === 'owner')
                <!-- <div class="pt-4 pb-1">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        Keuangan & Stok
                    </p>
                </div> -->

                <a href="{{ route('costs.index') }}" class="flex items-center px-4 py-2 text-sm font-medium rounded-md group {{ request()->routeIs('costs.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    Operational Costs
                </a>
                @endif
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-h-screen">

            <header class="bg-white border-b border-gray-100 h-16 flex items-center justify-between px-6 sticky top-0 z-50">

                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            Rancaoray Agriculture Management System
                        </h2>
                    </a>

                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ Auth::user()->role === 'owner' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>

                <div class="flex items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>

</html>