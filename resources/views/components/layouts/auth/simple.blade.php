<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[rgb(211,229,243)] antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-md flex-col gap-4">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-1" wire:navigate>
                    <x-hanndy-wordmark class="text-3xl" />
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Trabajo de construcción cerca de ti</span>
                </a>

                {{-- Tarjeta con borde superior coral, como en el mockup --}}
                <div class="flex flex-col gap-6 rounded-xl border-t-[6px] border-hanndy-coral bg-hanndy-fondo p-6 shadow-md sm:p-8 dark:bg-zinc-900">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
