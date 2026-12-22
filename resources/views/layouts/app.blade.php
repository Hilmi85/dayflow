<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Dayflow') }}</title>

        @include('layouts.theme-init')

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="min-h-screen bg-canvas font-sans text-ink antialiased"
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
    >
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-lg focus:bg-surface focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-accent focus:shadow-lg">
            Skip to content
        </a>

        <!-- Mobile sidebar overlay -->
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"
            aria-hidden="true"
        ></div>

        <!-- Sidebar -->
        @include('layouts.navigation')

        <div class="lg:pl-64">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-surface/85 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button
                    type="button"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-surface-muted text-ink-muted transition hover:bg-surface-subtle hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:ring-offset-surface lg:hidden"
                    @click="sidebarOpen = true"
                    aria-label="Open navigation"
                    aria-controls="sidebar"
                    aria-expanded="false"
                    x-bind:aria-expanded="sidebarOpen.toString()"
                >
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <div class="min-w-0 flex-1">
                    @if (isset($header))
                        {{ $header }}
                    @else
                        <span class="truncate text-sm font-semibold tracking-tight text-ink">
                            {{ trim(explode(' · ', $title ?? 'Dashboard')[0]) }}
                        </span>
                    @endif
                </div>

                <x-theme-toggle />

                <x-dropdown align="right" width="56" contentClasses="py-1">
                    <x-slot name="trigger">
                        <button
                            type="button"
                            class="flex items-center gap-2.5 rounded-full bg-surface-muted p-1 pe-2 text-start transition hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                            aria-label="Account menu"
                            aria-haspopup="menu"
                            :aria-expanded="open"
                        >
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-accent-soft text-sm font-semibold text-accent-soft-ink">
                                {{ Auth::user()->initials() }}
                            </span>
                            <span class="hidden min-w-0 flex-col sm:flex">
                                <span class="truncate text-sm font-medium leading-tight text-ink">{{ Auth::user()->name }}</span>
                                <span class="truncate text-xs leading-tight text-ink-muted">{{ Auth::user()->email }}</span>
                            </span>
                            <x-icon name="chevron-down" class="h-4 w-4 text-ink-muted" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="gap-2.5">
                            <x-icon name="user-round" class="h-4 w-4" />
                            {{ __('Profile & settings') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    class="gap-2.5"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <x-icon name="log-out" class="h-4 w-4" />
                                {{ __('Log out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </header>

            <!-- Page Content -->
            <main id="main-content" class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                {{ $slot }}
            </main>

            <footer class="mx-auto w-full max-w-7xl px-4 pb-6 text-center text-xs text-ink-muted sm:px-6 lg:px-8">
                @2026 Credit | <span class="font-medium text-ink-muted">Ilham Hilmi Hilmawan</span>
            </footer>
        </div>

        <x-flash />
    </body>
</html>
