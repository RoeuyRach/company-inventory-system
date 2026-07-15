<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Hanuman:wght@100;300;400;700;900&family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap"
        rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /* Seamless custom scrollbars for deep canvas matching */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(154, 154, 154, 0.3);
        border-radius: 9999px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(35, 204, 239, 0.5);
    }

    .sidebar-scrollbar::-webkit-scrollbar {
        width: 3px;
    }

    .sidebar-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 9999px;
    }

    /* Custom Khmer Typography Suite */
    .font-khmer {
        font-family: 'Kantumruy Pro', 'Hanuman', 'Figtree', sans-serif;
    }

    /* Optional: Slight adjustments to typography rendering rules */
    .font-khmer h1,
    .font-khmer h2,
    .font-khmer h3 {
        font-family: 'Kantumruy Pro', sans-serif;
        line-height: 1.6;
    }

    .font-khmer p,
    .font-khmer span,
    .font-khmer a {
        font-family: 'Hanuman', sans-serif;
        line-height: 1.7;
    }
    </style>
</head>

<body
    class="font-khmer antialiased bg-slate-900 selection:bg-cyan-500 selection:text-white overflow-hidden w-screen h-screen">

    <div class="w-full h-full bg-cover bg-center bg-no-repeat flex items-center justify-center p-0 md:p-4 lg:p-6">

        <!-- 💡 បានកែប្រែត្រង់ x-data ដើម្បីចងចាំស្ថានភាព Sidebar មិនឱ្យបើកវិញពេលប្តូរទំព័រ -->
        <div x-data="{ sidebarOpen: localStorage.getItem('sidebarState') === null ? true : localStorage.getItem('sidebarState') === 'true' }"
            class="w-full h-full md:rounded-2xl shadow-2xl overflow-hidden flex bg-[#f4f3ef] border border-white/10 backdrop-blur-xs">

            <aside :class="sidebarOpen ? 'w-[260px]' : 'w-[76px]'"
                class="relative overflow-hidden border-r border-white/10 transition-all duration-300 ease-in-out flex flex-col h-full shrink-0 z-30 select-none">

                <div class="absolute inset-0">
                    <img src="{{ asset('images/sidebar-bg.jpg') }}" class="w-full h-full object-cover"
                        alt="Sidebar Background">

                    <div class="absolute inset-0 bg-slate-900/75"></div>
                </div>

                <div class="relative z-10 flex flex-col h-full">

                    <div class="h-16 flex items-center justify-between px-4 border-b border-stone-800/40 shrink-0">
                        <div class="flex items-center gap-2.5 overflow-hidden whitespace-nowrap" x-show="sidebarOpen"
                            x-transition:enter="transition ease-out duration-200">

                            <div class="w-8 h-8 rounded-xl overflow-hidden flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/code_pilot.png') }}" class="w-full h-full object-contain"
                                    alt="Code Pilot Logo">
                            </div>

                            <span class="font-bold text-xs tracking-widest text-white uppercase">
                                Code <span class="text-cyan-400 font-black">Pilot</span>
                            </span>
                        </div>

                        <!-- 💡 ប៊ូតុងនេះនឹងរក្សាទុកស្ថានភាពទៅក្នុង localStorage រាល់ពេលដែលចុចបិទ/បើក -->
                        <button @click="sidebarOpen = !sidebarOpen; localStorage.setItem('sidebarState', sidebarOpen)"
                            class="p-2 rounded-lg text-stone-500 hover:text-white hover:bg-white/5 transition-all duration-200 focus:outline-hidden cursor-pointer"
                            :class="!sidebarOpen && 'mx-auto'">
                            <svg class="w-4 h-4 transition-transform duration-300" :class="!sidebarOpen && 'rotate-180'"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                            </svg>
                        </button>
                    </div>

                    <nav
                        class="flex-1 overflow-y-auto p-3 space-y-1 sidebar-scrollbar text-[13px] font-semibold text-stone-400">

                        <p x-show="sidebarOpen"
                            class="text-[10px] text-stone-500 font-bold tracking-wider px-3 pt-2 mb-1">
                            កន្លែងការងារចម្បង
                        </p>

                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4" />
                            </svg>
                            <span x-show="sidebarOpen">ផ្ទាំងគ្រប់គ្រង</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">ផ្ទាំងគ្រប់គ្រង</span>
                        </a>

                        <p x-show="sidebarOpen"
                            class="text-[10px] text-stone-500 font-bold tracking-wider px-3 pt-4 mb-1">
                            ប្របត្តិការទ្រព្យសកម្ម
                        </p>

                        <a href="{{ route('laptops.index') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('laptops.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('laptops.*') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span x-show="sidebarOpen">បញ្ជីឈ្មោះកុំព្យូទ័រ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">បញ្ជីឈ្មោះកុំព្យូទ័រ</span>
                        </a>

                        <a href="{{ route('maintenances.index') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('maintenances.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('maintenances.*') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            </svg>
                            <span x-show="sidebarOpen">ការថែទាំកុំព្យូទ័រ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">ការថែទាំកុំព្យូទ័រ</span>
                        </a>

                        <a href="{{ route('inventory.index') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('inventory.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('inventory.*') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span x-show="sidebarOpen">សារពើភ័ណ្ឌ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">សារពើភ័ណ្ឌ</span>
                        </a>

                        <p x-show="sidebarOpen"
                            class="text-[10px] text-stone-500 font-bold tracking-wider px-3 pt-4 mb-1">
                            ការបញ្ជូនទិន្នន័យ
                        </p>

                        <a href="{{ route('import.laptops.show') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('import.laptops.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('import.laptops.*') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span x-show="sidebarOpen">នាំចូលកុំព្យូទ័រ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">នាំចូលកុំព្យូទ័រ</span>
                        </a>

                        <a href="{{ route('import.inventory.show') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('import.inventory.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('import.inventory.*') ? 'text-cyan-400' : 'text-stone-400 group-hover:text-cyan-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span x-show="sidebarOpen">នាំចូលសារពើភ័ណ្ឌ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">នាំចូលសារពើភ័ណ្ឌ</span>
                        </a>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <p x-show="sidebarOpen"
                            class="text-[10px] text-purple-400/80 font-bold tracking-wider px-3 pt-4 mb-1">
                            មជ្ឈមណ្ឌលគ្រប់គ្រង
                        </p>

                        <a href="{{ route('reports.index') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('reports.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reports.*') ? 'text-purple-400' : 'text-stone-400 group-hover:text-purple-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span x-show="sidebarOpen">របាយការណ៍ប្រព័ន្ធ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">របាយការណ៍ប្រព័ន្ធ</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all font-bold tracking-wider group relative {{ request()->routeIs('users.*') ? 'bg-white/10 text-white shadow-inner' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-purple-400' : 'text-stone-400 group-hover:text-purple-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span x-show="sidebarOpen">ការគ្រប់គ្រងសិទ្ធិ</span>
                            <span x-show="!sidebarOpen"
                                class="absolute left-16 bg-stone-900 text-white text-[10px] px-2.5 py-1.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-40 pointer-events-none whitespace-nowrap shadow-xl">ការគ្រប់គ្រងសិទ្ធិ</span>
                        </a>
                        @endif

                    </nav>

                </div>

            </aside>

            <div class="flex-1 flex flex-col h-full overflow-hidden bg-[#f4f3ef]">

                <!-- Header Navigation Area -->
                <div
                    class="bg-white border-b border-stone-200/70 h-16 px-6 flex items-center justify-between shrink-0 z-20">
                    <div class="flex items-center gap-3">
                        <h2 class="font-medium text-2xl text-[#252422] tracking-tight uppercase hidden sm:block">
                            កន្លែងការងារផ្ទាំងគ្រប់គ្រង
                        </h2>
                    </div>

                    <div class="flex items-center gap-4">
                        <!-- Responsive Current Date Component -->
                        <div
                            class="text-[11px] font-semibold text-[#9a9a9a] bg-stone-50 border border-stone-200/60 px-3 py-2 rounded-xl hidden md:block select-none shadow-xs">
                            {{ now()->format('d M Y') }}
                        </div>

                        <!-- 👤 Professional Alpine.js Dropdown Component Structure -->
                        <div x-data="{ userMenuOpen: false }" class="relative">
                            <button @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false"
                                class="flex items-center gap-2.5 p-1.5 bg-stone-50 md:bg-transparent hover:bg-stone-50 border border-stone-200/40 md:border-transparent md:hover:border-stone-200/60 rounded-xl transition-all focus:outline-hidden cursor-pointer group">

                                <!-- Dynamic Avatar Frame with Initial Letters Fallback -->
                                <div
                                    class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-tr from-stone-200 to-stone-100 border border-stone-200 shadow-xs flex items-center justify-center font-bold text-stone-600 uppercase text-xs shrink-0 select-none relative">
                                    @if(auth()->check() && auth()->user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Avatar"
                                        class="w-full h-full object-cover">
                                    @else
                                    {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                                    @endif
                                    <!-- Online Status Badge Indicator -->
                                    <span
                                        class="absolute bottom-0 right-0 block h-2 w-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                </div>

                                <!-- Text Data Identifiers -->
                                <div class="hidden sm:block text-left max-w-[120px]">
                                    <div
                                        class="text-xs font-bold text-stone-800 tracking-wide truncate leading-tight group-hover:text-cyan-600 transition-colors">
                                        {{ auth()->user()->name ?? 'អ្នកប្រើប្រាស់' }}
                                    </div>
                                    <span
                                        class="text-[9px] font-black text-cyan-600 uppercase tracking-widest bg-cyan-50 border border-cyan-100/60 px-1 rounded mt-0.5 inline-block">
                                        {{ auth()->user()->role ?? 'ADMIN' }}
                                    </span>
                                </div>

                                <svg class="w-3 h-3 text-stone-400 transition-transform duration-200 ease-out shrink-0"
                                    :class="userMenuOpen && 'rotate-180'" fill="none" stroke="currentColor"
                                    stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Professional Account Command Dropdown -->
                            <div x-show="userMenuOpen" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-56 bg-white border border-stone-200/80 shadow-2xl rounded-xl py-1 z-50 overflow-hidden"
                                style="display: none;">

                                <!-- Dropdown Mini Profile Summary Card -->
                                <div class="px-4 py-3 border-b border-stone-100 bg-stone-50/50 flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-lg bg-gradient-to-tr from-cyan-500 to-emerald-400 shadow-sm flex items-center justify-center font-bold text-white uppercase text-sm shrink-0 select-none">
                                        {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="text-xs font-bold text-stone-800 truncate">
                                            {{ auth()->user()->name ?? 'អ្នកប្រើប្រាស់' }}</div>
                                        <div class="text-[10px] font-medium text-stone-400 truncate mt-0.5">
                                            {{ auth()->user()->email ?? 'user@codepilot.com' }}</div>
                                    </div>
                                </div>

                                <!-- Segment: Navigation & Settings Elements -->
                                <div class="p-1 border-b border-stone-100">
                                    <!-- Profile Settings Link -->
                                    <a href="{{ route('profile.edit') ?? '#' }}"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 text-xs text-stone-600 font-semibold hover:bg-stone-50 rounded-lg transition-colors group">
                                        <svg class="w-4 h-4 text-stone-400 group-hover:text-cyan-500 transition-colors shrink-0"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        កែប្រែប្រវត្តិរូប
                                    </a>

                                    <!-- Optional Settings Node Placeholder -->
                                    <a href="#"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 text-xs text-stone-600 font-semibold hover:bg-stone-50 rounded-lg transition-colors group">
                                        <svg class="w-4 h-4 text-stone-400 group-hover:text-cyan-500 transition-colors shrink-0"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                            </path>
                                        </svg>
                                        ការកំណត់ប្រព័ន្ធ
                                    </a>
                                </div>

                                <!-- Segment: Danger Zone/System Exit Actions -->
                                <div class="p-1">
                                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-3 py-2 text-xs text-rose-600 font-bold hover:bg-rose-50 rounded-lg flex items-center gap-2.5 transition-colors cursor-pointer group">
                                            <svg class="w-4 h-4 text-rose-400 group-hover:text-rose-600 transition-colors shrink-0"
                                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                                </path>
                                            </svg>
                                            logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto custom-scrollbar flex flex-col p-4 sm:p-6 lg:p-8">
                    @isset($header)
                    <div class="mb-6 pb-2 border-b border-stone-200/60 shrink-0">
                        {{ $header }}
                    </div>
                    @endisset

                    <main class="flex-1 h-full w-full">
                        {{ $slot }}
                    </main>
                </div>

            </div>

        </div>
    </div>

</body>

</html>