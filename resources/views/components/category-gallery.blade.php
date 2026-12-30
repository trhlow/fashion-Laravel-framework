@props(['categories'])
@php
    $captions = [
        'nam' => 'Sơ mi, áo khoác và denim',
        'nu' => 'Từ váy midi đến blazer',
        'phu-kien' => 'Túi, mũ và thắt lưng',
    ];
@endphp

<nav aria-label="Danh mục thời trang" class="category-gallery relative mt-9 sm:mt-14">
    <div class="relative mx-auto max-w-7xl">
        <div class="category-cards" id="category-cards">
            @foreach ($categories as $category)
                @php($caption = $captions[$category->slug] ?? null)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                    class="category-card group relative isolate flex items-end overflow-hidden rounded-3xl bg-ink text-white focus-visible:outline-4 focus-visible:-outline-offset-4 focus-visible:outline-brand">
                    <img src="{{ $caption ? asset('images/categories/'.$category->slug.'.webp') : asset('images/brand/placeholder.svg') }}"
                        alt="" width="587" height="887" loading="lazy"
                        class="absolute inset-0 -z-20 size-full object-cover object-top motion-safe:transition-transform motion-safe:duration-700 group-hover:scale-[1.035]">
                    <div class="absolute inset-0 -z-10 bg-linear-to-t from-black/85 via-black/55 via-35% to-transparent to-65%"></div>
                    <div class="w-full p-6 text-center md:p-4 lg:p-7 xl:p-9">
                        <h2>{{ $category->name }}</h2>
                        @if ($caption)
                            <p class="mt-2 text-sm text-white/95 lg:text-base">{{ $caption }}</p>
                        @endif
                        <span class="mt-5 inline-flex min-h-12 items-center gap-4 rounded-sm border border-current px-6 text-sm font-bold tracking-wide uppercase transition-colors group-hover:bg-white/15 lg:mt-6">
                            Khám phá
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                                <path d="M4 12h16m-7-7 7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
        @foreach ([-1 => 'Danh mục trước', 1 => 'Danh mục tiếp theo'] as $direction => $label)
            <button type="button" hidden data-category-step="{{ $direction }}" aria-controls="category-cards" aria-label="{{ $label }}"
                class="absolute top-1/2 grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-ink/80 text-white hover:bg-ink {{ $direction === 1 ? 'right-2' : 'left-2' }}">
                <img src="{{ asset('images/icons/down.svg') }}" alt="" class="size-5 invert {{ $direction === 1 ? '-rotate-90' : 'rotate-90' }}">
            </button>
        @endforeach
    </div>
</nav>
