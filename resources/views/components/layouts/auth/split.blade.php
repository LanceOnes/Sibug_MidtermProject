@props([
    'welcomeText' => 'Welcome Back!',
    'welcomeDescription' => 'Sign in to continue to your account',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased bg-gradient-to-br from-[#152032] via-[#2a3d52] to-[#507382]">
        <div class="relative grid min-h-screen flex-col items-center justify-center lg:max-w-none lg:grid-cols-2 overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMiI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
            
            <!-- Left Side - Branding Section -->
            <div class="relative hidden h-full flex-col p-12 text-white lg:flex bg-gradient-to-br from-[#152032] via-[#1e2a3a] to-[#2a3d52]">
                <!-- Subtle Background Elements -->
                <div class="absolute inset-0 overflow-hidden">
                    <!-- Large gradient orbs -->
                    <div class="absolute -top-32 -right-32 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute top-1/2 -left-32 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-32 right-1/4 w-80 h-80 bg-violet-500/5 rounded-full blur-3xl"></div>
                    
                    <!-- Grid pattern overlay -->
                    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
                </div>

                <!-- Logo and Branding -->
                <div class="relative z-20 mb-12">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group" wire:navigate>
                        <div class="p-2 rounded-xl bg-white/5 backdrop-blur-sm group-hover:bg-white/10 transition-all duration-300">
                            <x-app-logo-icon class="h-8 w-8 fill-current text-white" />
                        </div>
                        <span class="text-2xl font-bold text-white">EmployeeHub</span>
                    </a>
                </div>

                <!-- Welcome Content -->
                <div class="relative z-20 mt-auto space-y-6">
                    <h1 class="text-5xl font-bold text-white leading-tight">{{ $welcomeText }}</h1>
                    <p class="text-lg text-zinc-300 leading-relaxed">{{ $welcomeDescription }}</p>
                    
                    <!-- Feature highlights -->
                    <div class="flex flex-col gap-4 mt-8 pt-8 border-t border-white/10">
                        <div class="flex items-center gap-3 text-zinc-300">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm">Secure & Reliable</span>
                        </div>
                        <div class="flex items-center gap-3 text-zinc-300">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span class="text-sm">Fast & Efficient</span>
                        </div>
                        <div class="flex items-center gap-3 text-zinc-300">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <span class="text-sm">Easy to Manage</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Form Section -->
            <div class="w-full lg:p-8 relative z-10">
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[450px]">
                    <!-- Mobile Logo -->
                    <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden mb-4" wire:navigate>
                        <div class="p-2 rounded-xl bg-white/10 backdrop-blur-sm">
                            <x-app-logo-icon class="size-9 fill-current text-white" />
                        </div>
                        <span class="text-white font-semibold text-lg">{{ config('app.name', 'EmployeeHub') }}</span>
                    </a>

                    <!-- Form Container -->
                    <div class="bg-white/95 dark:bg-[#152032]/95 backdrop-blur-xl rounded-2xl shadow-2xl p-8 border border-white/20 dark:border-[#507382]/30 transition-all duration-300 hover:shadow-3xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
