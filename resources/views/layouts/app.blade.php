<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PropLeads') }} - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false, campaignsOpen: false }">

        <!-- Sidebar Overlay (mobile) -->
        <div x-show="sidebarOpen" x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 lg:hidden"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-white transform transition-transform duration-300 z-30
                      lg:relative lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 bg-slate-800 border-b border-slate-700">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="text-lg font-bold text-white">PropLeads</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Company Info -->
            @auth
            <div class="px-6 py-4 border-b border-slate-700">
                <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Company</p>
                <p class="text-sm text-white font-medium mt-1 truncate">{{ auth()->user()->company->name ?? 'N/A' }}</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-900 text-indigo-300 mt-1">
                    {{ auth()->user()->getRoleNames()->first() ?? 'user' }}
                </span>
            </div>
            @endauth

            <!-- Navigation -->
            <nav class="px-4 py-6 space-y-1 overflow-y-auto">
                <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold px-2 mb-3">Main Menu</p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200
                          {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Leads -->
                <a href="{{ route('leads.index') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200
                          {{ request()->routeIs('leads.*') && !request()->routeIs('leads.analytics') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-user-tie w-5 text-center"></i>
                    <span>Leads</span>
                </a>

                <!-- Properties -->
                <a href="{{ route('properties.index') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200
                          {{ request()->routeIs('properties.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-home w-5 text-center"></i>
                    <span>Properties</span>
                </a>

                <!-- Visits -->
                <a href="{{ route('visits.index') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200
                          {{ request()->routeIs('visits.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-calendar-check w-5 text-center"></i>
                    <span>Visits</span>
                </a>

                <!-- Campaign Management (with dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('campaigns.*') || request()->routeIs('templates.*') || request()->routeIs('segments.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200
                                   {{ request()->routeIs('campaigns.*') || request()->routeIs('templates.*') || request()->routeIs('segments.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-bullhorn w-5 text-center"></i>
                            <span>Marketing</span>
                        </div>
                        <i class="fas fa-chevron-down text-sm transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    
                    <div x-show="open" x-collapse class="mt-1 space-y-1 pl-11">
                        <a href="{{ route('campaigns.index') }}"
                           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                                  {{ request()->routeIs('campaigns.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fas fa-bullhorn mr-2 text-xs"></i> Campaigns
                        </a>
                        <a href="{{ route('templates.index') }}"
                           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                                  {{ request()->routeIs('templates.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fas fa-file-alt mr-2 text-xs"></i> Templates
                        </a>
                        <a href="{{ route('segments.index') }}"
                           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                                  {{ request()->routeIs('segments.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            <i class="fas fa-tags mr-2 text-xs"></i> Segments
                        </a>
                    </div>
                </div>

                <!-- Analytics Section with Dropdown -->
<div x-data="{ analyticsOpen: {{ request()->routeIs('analytics.*') ? 'true' : 'false' }} }">
    <!-- Main Analytics Link (acts as dropdown toggle) -->
    <button @click="analyticsOpen = !analyticsOpen" 
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200
                   {{ request()->routeIs('analytics.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
        <div class="flex items-center space-x-3">
            <i class="fas fa-chart-line w-5 text-center"></i>
            <span>Analytics</span>
        </div>
        <i class="fas fa-chevron-down text-sm transition-transform" :class="{ 'rotate-180': analyticsOpen }"></i>
    </button>
    
    <!-- Analytics Submenu -->
    <div x-show="analyticsOpen" x-collapse class="mt-1 space-y-1 pl-11">
        <!-- Overview Dashboard -->
        <a href="{{ route('analytics.index') }}"
           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                  {{ request()->routeIs('analytics.index') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-chart-pie mr-2 text-xs"></i> Overview
        </a>
        
        <!-- Lead Analytics -->
        <a href="{{ route('analytics.leads') }}"
           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                  {{ request()->routeIs('analytics.leads') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-users mr-2 text-xs"></i> Leads
        </a>
        
        <!-- Agent Performance -->
        <a href="{{ route('analytics.agents') }}"
           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                  {{ request()->routeIs('analytics.agents') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-user-tie mr-2 text-xs"></i> Agents
        </a>
        
        <!-- Coaching -->
        <a href="{{ route('analytics.coaching') }}"
           class="block px-3 py-2 text-sm rounded-lg transition-all duration-200
                  {{ request()->routeIs('analytics.coaching*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-chalkboard-teacher mr-2 text-xs"></i> Coaching
        </a>
    </div>
</div>
                <div class="pt-4">
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold px-2 mb-3">Account</p>

                    <!-- Profile -->
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200
                              {{ request()->routeIs('profile.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fas fa-user-cog w-5 text-center"></i>
                        <span>Profile</span>
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-red-900 hover:text-red-300 transition-all duration-200 text-left">
                            <i class="fas fa-sign-out-alt w-5 text-center"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-auto">

            <!-- Top Navbar -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center px-4 lg:px-6 sticky top-0 z-10 shadow-sm">
                <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700 mr-4">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                </div>

                @auth
                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="w-9 h-9 bg-indigo-600 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                </div>
                @endauth
            </header>

            <!-- Flash Messages -->
            <div class="px-4 lg:px-6 pt-4">
                @if(session('success'))
                    <div class="flex items-center p-4 mb-4 bg-green-50 border border-green-200 rounded-lg">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <p class="text-sm text-green-800">{{ session('success') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center p-4 mb-4 bg-red-50 border border-red-200 rounded-lg">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <p class="text-sm text-red-800">{{ session('error') }}</p>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 px-4 lg:px-6 pb-8">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Add this for collapsible animations -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('collapse', () => ({
                open: false,
                init() {
                    this.open = this.$el.dataset.open === 'true';
                }
            }));
        });
    </script>
</body>
</html>