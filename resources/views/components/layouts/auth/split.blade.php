@props([
    'welcomeText' => 'Welcome Back!',
    'welcomeDescription' => 'Sign in to continue to your account',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased bg-gradient-to-br from-[#152032] to-[#507382]">
        <div class="relative grid min-h-screen flex-col items-center justify-center lg:max-w-none lg:grid-cols-2">
            
            <div class="relative hidden h-full flex-col p-10 text-white lg:flex bg-gradient-to-br from-[#152032] to-[#507382]">
                
                <div class="absolute inset-0 overflow-hidden">
                    <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
                    <div class="absolute top-60 -left-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-40 right-20 w-72 h-72 bg-violet-500/10 rounded-full blur-3xl"></div>
                    
                    
                    <svg class="absolute top-20 left-10 w-64 h-64 opacity-20" viewBox="0 0 200 200" fill="none">
                        <path d="M50 50 Q100 20 150 50 T250 50" stroke="currentColor" stroke-width="2" fill="none" opacity="0.3"/>
                        <path d="M30 100 Q80 70 130 100 T230 100" stroke="currentColor" stroke-width="2" fill="none" opacity="0.2"/>
                        <path d="M70 150 Q120 120 170 150 T270 150" stroke="currentColor" stroke-width="2" fill="none" opacity="0.25"/>
                    </svg>
                    <svg class="absolute bottom-20 right-10 w-80 h-80 opacity-15" viewBox="0 0 200 200" fill="none">
                        <path d="M100 30 Q130 80 100 130 T100 230" stroke="currentColor" stroke-width="2" fill="none" opacity="0.3"/>
                        <path d="M150 50 Q180 100 150 150 T150 250" stroke="currentColor" stroke-width="2" fill="none" opacity="0.2"/>
                    </svg>
                </div>

               
                <div class="relative z-20">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 mb-8" wire:navigate>
                        <x-app-logo-icon class="h-8 w-8 fill-current text-white" />
                        <span class="text-2xl font-bold text-white">EmployeeHub</span>
                    </a>
                </div>

             
                <div class="relative z-20 mt-auto">
                    <h1 class="text-5xl font-bold text-white mb-4">{{ $welcomeText }}</h1>
                    <p class="text-xl text-zinc-300">{{ $welcomeDescription }}</p>
                </div>
            </div>

           
            <div class="w-full lg:p-8">
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[450px]">
                   
                    <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden" wire:navigate>
                        <span class="flex h-9 w-9 items-center justify-center rounded-md">
                            <x-app-logo-icon class="size-9 fill-current text-white" />
                        </span>
                        <span class="text-white font-semibold">{{ config('app.name', 'EmployeeHub') }}</span>
                    </a>

                   
                    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl p-8 border border-zinc-200 dark:border-zinc-800">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
