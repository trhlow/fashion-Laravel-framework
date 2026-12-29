@props(['title'])

<x-layouts.app :title="$title">
    <x-storefront />

    <dialog open data-auth-dialog aria-labelledby="auth-title"
        class="fixed inset-0 m-auto w-[min(600px,calc(100%-2.5rem))] max-w-none overflow-visible rounded-2xl bg-white text-black shadow-2xl">
        <a href="{{ url('/') }}" data-auth-close aria-label="Đóng cửa sổ"
            class="absolute -top-3 -right-3 z-10 grid size-11 place-items-center rounded-full border border-white bg-black text-white shadow-lg hover:bg-zinc-800 sm:-top-4 sm:-right-4 sm:size-12">
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </a>
        <div class="max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain rounded-2xl px-4 py-7 sm:px-8 sm:py-9">
            <header class="mb-6">
                <img src="{{ asset('images/brand/logo.png') }}" alt="{{ config('app.name') }}" width="108" height="36" class="mb-4">
                <h1 id="auth-title" class="font-heading text-2xl font-bold tracking-tight sm:text-3xl">{{ $title }}</h1>
            </header>
            {{ $slot }}
            <p class="mt-5 text-sm text-muted">{{ $switch }}</p>
        </div>
    </dialog>
</x-layouts.app>
