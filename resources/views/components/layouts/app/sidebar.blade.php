<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-gradient-to-br dark:from-[#152032] dark:to-[#507382]">
        <flux:sidebar sticky stashable class="!w-[22rem] border-e border-[#507382]/30 bg-gradient-to-b from-[#152032] to-[#507382]">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-4 rtl:space-x-reverse mb-10 px-6 py-5 rounded-3xl transition-all duration-300 hover:bg-white/5 hover:scale-[1.03]" wire:navigate>
                <x-app-logo class="scale-110" />
            </a>

            <p class="sidebar-heading px-6 mb-3 text-zinc-200 uppercase tracking-[0.5em] text-sm">Platform</p>
            <flux:navlist variant="outline" class="px-6">
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" class="sidebar-link" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="layout-grid" :href="route('departments.index')" :current="request()->routeIs('departments.index') || request()->routeIs('departments.store') || request()->routeIs('departments.update')" class="sidebar-link" wire:navigate>{{ __('Departments') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <p class="sidebar-heading px-6 mb-3 mt-6 text-zinc-200 uppercase tracking-[0.5em] text-sm">Trash</p>
            <flux:navlist variant="outline" class="px-6">
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="trash" :href="route('employees.trash')" :current="request()->routeIs('employees.trash') || request()->routeIs('employees.restore') || request()->routeIs('employees.force-delete')" class="sidebar-link" wire:navigate>{{ __('Employees Trash') }}</flux:navlist.item>
                    <flux:navlist.item icon="trash" :href="route('departments.trash')" :current="request()->routeIs('departments.trash') || request()->routeIs('departments.restore') || request()->routeIs('departments.force-delete')" class="sidebar-link" wire:navigate>{{ __('Departments Trash') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <flux:navlist variant="outline" class="px-5">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank" class="sidebar-link">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank" class="sidebar-link">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist>

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block px-5" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                    class="transition-all duration-300 hover:scale-105 hover:shadow-lg rounded-2xl px-4 py-3 text-lg"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                    class="text-lg"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        <style>
            /* Smooth transitions for all interactive elements */
            * {
                transition-property: transform, background-color, border-color, color, opacity, box-shadow;
                transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            /* Sidebar background override */
            [data-flux-sidebar] {
                background: linear-gradient(to bottom, #152032, #507382) !important;
                width: 22rem !important;
                min-width: 22rem !important;
            }
            
            .sidebar-heading {
                font-size: 1.05rem;
                letter-spacing: 0.6em;
                color: rgba(228, 228, 231, 0.9) !important;
            }
            
            .sidebar-link {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                font-size: 1.35rem !important;
                font-weight: 600 !important;
                padding: 1.15rem 1.5rem !important;
                border-radius: 1.5rem !important;
                letter-spacing: 0.05em !important;
                color: rgba(255, 255, 255, 0.9) !important;
                background-color: transparent !important;
            }
            
            .sidebar-link:hover,
            .sidebar-link[aria-current="page"],
            .sidebar-link[data-current="true"] {
                transform: scale(1.03) !important;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5) !important;
                background: linear-gradient(135deg, rgba(21, 32, 50, 0.8), rgba(80, 115, 130, 0.8)) !important;
                background-color: rgba(80, 115, 130, 0.3) !important;
                border: 1px solid rgba(80, 115, 130, 0.5) !important;
            }
            
            .sidebar-link[aria-current="page"],
            .sidebar-link[data-current="true"] {
                background: linear-gradient(135deg, rgba(80, 115, 130, 0.4), rgba(21, 32, 50, 0.4)) !important;
                border: 1px solid rgba(80, 115, 130, 0.6) !important;
            }
            
            .sidebar-link svg {
                width: 1.5rem !important;
                height: 1.5rem !important;
                color: rgba(255, 255, 255, 0.9) !important;
            }
            
            /* Override Flux component default hover/active styles */
            [data-flux-sidebar] button[class*="sidebar-link"],
            [data-flux-sidebar] a[class*="sidebar-link"],
            [data-flux-sidebar] [role="menuitem"][class*="sidebar-link"] {
                background-color: transparent !important;
            }
            
            [data-flux-sidebar] button[class*="sidebar-link"]:hover,
            [data-flux-sidebar] a[class*="sidebar-link"]:hover,
            [data-flux-sidebar] [role="menuitem"][class*="sidebar-link"]:hover,
            [data-flux-sidebar] button[class*="sidebar-link"][aria-current="page"],
            [data-flux-sidebar] a[class*="sidebar-link"][aria-current="page"],
            [data-flux-sidebar] [role="menuitem"][class*="sidebar-link"][aria-current="page"] {
                background: linear-gradient(135deg, rgba(80, 115, 130, 0.3), rgba(21, 32, 50, 0.3)) !important;
                background-color: rgba(80, 115, 130, 0.3) !important;
                color: rgba(255, 255, 255, 1) !important;
            }
            
            /* Target Flux navlist items directly */
            [data-flux-sidebar] [data-flux-navlist-item] {
                background-color: transparent !important;
            }
            
            [data-flux-sidebar] [data-flux-navlist-item]:hover,
            [data-flux-sidebar] [data-flux-navlist-item][aria-current="page"],
            [data-flux-sidebar] [data-flux-navlist-item][data-current="true"] {
                background: linear-gradient(135deg, rgba(80, 115, 130, 0.3), rgba(21, 32, 50, 0.3)) !important;
                background-color: rgba(80, 115, 130, 0.3) !important;
            }
            
            /* Prevent white backgrounds on any sidebar interactive element */
            [data-flux-sidebar] *:hover {
                background-color: transparent !important;
            }
            
            [data-flux-sidebar] .sidebar-link:hover,
            [data-flux-sidebar] [class*="navlist-item"]:hover {
                background: linear-gradient(135deg, rgba(80, 115, 130, 0.3), rgba(21, 32, 50, 0.3)) !important;
            }
            
            /* Smooth input focus transitions */
            input, textarea, select {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }
            
            input:focus, textarea:focus, select:focus {
                transform: scale(1.01);
            }
        </style>

        @fluxScripts
    </body>
</html>
