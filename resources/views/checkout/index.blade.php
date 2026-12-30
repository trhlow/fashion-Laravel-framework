@php($fields = [
    'receiver_name' => ['Họ và tên', $address?->receiver_name ?? auth()->user()->name, 'name'],
    'phone' => ['Số điện thoại', $address?->phone ?? auth()->user()->phone, 'tel'],
    'province' => ['Tỉnh / Thành phố', $address?->province, 'address-level1'],
    'ward' => ['Phường / Xã', $address?->ward, 'address-level2'],
    'address_line' => ['Địa chỉ cụ thể (số nhà, tên đường)', $address?->address_line, 'street-address'],
])
<x-layouts.app title="Thanh toán">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-8 sm:py-12">
        <a class="mb-6 inline-block text-sm text-muted hover:underline" href="{{ route('cart.index') }}">← Quay lại giỏ hàng</a>
        <h1 class="mb-8 font-heading text-3xl font-bold">Thanh toán và giao hàng</h1>

        @if ($removed)
            <p role="alert" class="mb-6 rounded-md bg-surface px-4 py-3 text-sm">Đã bỏ {{ $removed }} sản phẩm không còn bán khỏi giỏ hàng.</p>
        @endif
        @foreach (['order', 'checkout_token'] as $key)
            @error($key)
                <p role="alert" class="mb-6 rounded-md border border-red-700 px-4 py-3 text-sm text-red-700">{{ $message }}</p>
            @enderror
        @endforeach

        {{-- Khóa nút sau lần nhấn đầu; server vẫn chống đơn trùng bằng checkout_token --}}
        <form method="POST" action="{{ route('checkout.store') }}" novalidate class="grid items-start gap-8 lg:grid-cols-[1.4fr_1fr] lg:gap-12"
            onsubmit="this.querySelector('[type=submit]').disabled = true">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

            <div class="grid gap-5 sm:grid-cols-2">
                <h2 class="col-span-full font-heading text-xl font-bold">Địa chỉ nhận hàng</h2>
                @foreach ($fields as $name => [$label, $default, $autocomplete])
                    <div @class(['col-span-full' => $loop->last])>
                        <label for="{{ $name }}" class="mb-1 block text-sm font-bold">{{ $label }}</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $name === 'phone' ? 'tel' : 'text' }}" value="{{ old($name, $default) }}"
                            required autocomplete="{{ $autocomplete }}" class="h-12 w-full rounded-md border border-line px-4 focus:border-brand focus:outline-none">
                        @error($name) <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                @endforeach
                <div class="col-span-full">
                    <label for="note" class="mb-1 block text-sm font-bold">Ghi chú (tùy chọn)</label>
                    <textarea id="note" name="note" rows="3" maxlength="500" class="w-full rounded-md border border-line px-4 py-3 focus:border-brand focus:outline-none">{{ old('note') }}</textarea>
                    @error('note') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <h2 class="col-span-full font-heading text-xl font-bold">Phương thức thanh toán</h2>
                <label class="col-span-full flex items-center gap-3 rounded-lg border border-ink p-4">
                    <input type="radio" name="payment_method" value="cod" checked class="size-4 accent-brand"> Khi nhận hàng (COD)
                </label>
                @error('payment_method') <p role="alert" class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <section class="rounded-xl bg-surface p-5 sm:p-8">
                <h2 class="mb-4 font-heading text-xl font-bold">Tóm tắt đơn hàng</h2>
                <ul class="my-6 space-y-4 border-b border-line pb-4 text-sm">
                    @foreach ($items as $item)
                        <li class="flex items-center gap-3">
                            <img src="{{ $item['image'] }}" class="aspect-3/4 w-16 rounded object-cover" alt="">
                            <span class="flex-1"><strong>{{ $item['name'] }}</strong><br>{{ $item['color'] }} / {{ $item['size'] }} × {{ $item['quantity'] }}</span>
                            <x-money :value="$item['line_total']" />
                        </li>
                    @endforeach
                </ul>
                <x-order-summary :$subtotal :$discount :$shippingFee :$total />
                <div class="mt-6"><button type="submit" class="btn w-full">Xác nhận đặt hàng →</button></div>
            </section>
        </form>
    </div>
</x-layouts.app>
