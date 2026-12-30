{{-- Ảnh mẫu nền sáng, chừa sẵn chỗ cho chữ: bên trái (máy tính), phía trên (điện thoại). --}}
@php
    $slides = $banners->isEmpty() ? [
        [
            'photo' => '01', 'button' => 'Khám phá ngay', 'url' => route('products.index'),
            'text' => 'Sơ mi thoáng nhẹ, áo khoác gọn gàng. Phối một lần, mặc đẹp cả tuần.',
            'lines' => ['Mặc đẹp' => 'art-serif', 'mỗi ngày' => 'art-script text-brand'],
        ],
        [
            'photo' => '02', 'button' => 'Xem đồ denim', 'url' => route('products.index', ['q' => 'denim']),
            'text' => 'Áo khoác và chân váy denim, dễ mặc và càng phối càng ra cá tính.',
            'lines' => ['Denim' => 'art-poster', 'từ đầu đến chân' => 'art-script art-stitch text-[#a3541c]'],
        ],
        [
            'photo' => '03', 'button' => 'Xem phụ kiện', 'url' => route('products.index', ['category' => 'phu-kien']),
            'text' => 'Một chiếc túi, một chiếc mũ, một chiếc thắt lưng. Vậy là trọn bộ trang phục.',
            'lines' => ['Điểm nhấn' => 'art-italic', 'vừa đủ' => 'art-ruled'],
        ],
    ] : $banners->map(fn ($banner) => [
        'image' => Storage::disk('public')->url($banner->image), 'text' => null,
        'lines' => ['Mặc đẹp' => 'art-serif', 'mỗi ngày' => 'art-script'],
        'button' => 'Khám phá ngay', 'url' => $banner->link ?: route('products.index'),
    ])->all();
@endphp
<x-layouts.app title="Trang chủ">
    {{-- Font chữ nghệ thuật chỉ dùng cho hero. Mỗi font chia 2 file: dấu tiếng Việt và chữ Latin. --}}
    <style>
        @foreach ([
            ['Playfair Display', 'normal', 600, 'playfair/PlayfairDisplay_600'],
            ['Playfair Display', 'italic', 500, 'playfair/PlayfairDisplay_500Italic'],
            ['Great Vibes', 'normal', 400, 'great-vibes/GreatVibes_400'],
            ['Anton', 'normal', 400, 'anton/Anton_400'],
        ] as [$family, $style, $weight, $file])
            @foreach ([
                'vietnamese' => 'U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB',
                'latin' => 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD',
            ] as $subset => $range)
                @@font-face { font-family: '{{ $family }}'; font-style: {{ $style }}; font-weight: {{ $weight }}; font-display: swap; src: url('{{ asset("fonts/{$file}_{$subset}.woff2") }}') format('woff2'); unicode-range: {{ $range }}; }
            @endforeach
        @endforeach
    </style>
    <section class="relative grid overflow-hidden bg-surface" data-slider aria-roledescription="carousel" aria-label="Bộ sưu tập">
        @foreach ($slides as $slide)
            @php($custom = isset($slide['image']))
            <div data-slide-item @if (! $loop->first) inert @endif class="hero-slide {{ $custom ? 'text-white' : '' }}">
                <picture>
                    @unless ($custom)
                        <source media="(max-width: 1023px)" srcset="{{ asset("images/hero/{$slide['photo']}-mobile.webp") }}">
                    @endunless
                    <img class="hero-photo" src="{{ $custom ? $slide['image'] : asset("images/hero/{$slide['photo']}-desktop.webp") }}" alt="" @if (! $loop->first) loading="lazy" @endif>
                </picture>
                <div @class(['absolute inset-0', 'bg-linear-to-r from-black/55 to-transparent' => $custom])>
                    <div class="site-container h-full">
                        <div class="flex h-full flex-col items-start justify-between py-6 pl-2 sm:py-10 sm:pl-6 lg:justify-center lg:gap-9 lg:pl-10 xl:gap-11 xl:pl-20">
                            <div class="lg:max-w-[42%]">
                                <{{ $loop->first ? 'h1' : 'h2' }} class="art-title">
                                    @foreach ($slide['lines'] as $line => $style)
                                        <span class="{{ $style }}">{{ $line }}</span>
                                    @endforeach
                                </{{ $loop->first ? 'h1' : 'h2' }}>
                                @if ($slide['text'])<p class="mt-7 hidden max-w-xs leading-[1.75] text-pretty lg:block xl:mt-9 xl:max-w-sm xl:text-lg">{{ $slide['text'] }}</p>@endif
                            </div>
                            <a class="hero-cta group" href="{{ $slide['url'] }}">
                                {{ $slide['button'] }}
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                    class="size-5 motion-safe:transition-transform motion-safe:group-hover:translate-x-1">
                                    <path d="M3 12h18m-7-7 7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        @if (count($slides) > 1)
            <button type="button" data-slide-next aria-label="Ảnh tiếp theo"
                class="absolute right-4 bottom-6 grid size-12 cursor-pointer place-items-center rounded-full bg-white/40 backdrop-blur-sm transition hover:bg-white/90 focus-visible:bg-white/90 focus-visible:outline-2 focus-visible:outline-brand sm:bottom-10 lg:right-6 lg:bottom-6">
                <img src="{{ asset('images/icons/down.svg') }}" alt="" class="size-6 -rotate-90">
            </button>
        @endif
    </section>
    @if ($categories->isNotEmpty())
        <x-category-gallery :$categories />
    @endif
    <div class="site-container">
        @foreach ($groups as $heading=>[$products,$filters])
            <x-product-row :$products :$heading :$filters />
        @endforeach
    </div>

    @if ($looks->count() >= 2)
        <section aria-label="Gợi ý phối đồ VORA" class="lookbook relative mb-8 overflow-clip bg-surface">
            <div class="lookbook-track">
                {{-- Hai dãy giống nhau để điểm kết thúc khớp với điểm bắt đầu. --}}
                @foreach ([false, true] as $copy)
                    <div class="flex" @if ($copy) aria-hidden="true" @endif>
                        @foreach ($looks as $look)
                            <a href="{{ route('products.show', $look['slug']) }}" @if ($copy) tabindex="-1" @endif
                                class="block shrink-0 focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-brand">
                                <img src="{{ $look['image'] }}" alt="{{ $look['name'] }}" loading="lazy"
                                    class="aspect-square w-full object-cover object-bottom">
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
