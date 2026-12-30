<form action="{{ route('products.index') }}" class="relative" data-search="{{ route('products.suggest') }}">
    <input type="search" name="q" maxlength="120" autocomplete="off" aria-label="Tìm sản phẩm" placeholder="Tìm kiếm" class="h-11 w-full rounded-md bg-surface pr-10 pl-3 text-sm font-normal">
    <button class="absolute top-0 right-0 grid size-11 cursor-pointer place-items-center"><img class="size-5" src="{{ asset('images/icons/search.svg') }}" alt="Tìm"></button>
    <div class="absolute right-0 z-30 mt-1 w-full rounded-lg bg-white shadow-lg empty:hidden lg:w-80" data-results></div>
</form>
