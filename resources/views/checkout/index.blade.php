{{-- View tạm của bước 4.1; thay bằng giao diện của Dinh khi có (wireframe 06) --}}
@php($fields = [
    'receiver_name' => ['Họ và tên', $address?->receiver_name ?? auth()->user()->name, 'name'],
    'phone' => ['Số điện thoại', $address?->phone ?? auth()->user()->phone, 'tel'],
    'province' => ['Tỉnh / Thành phố', $address?->province, 'address-level1'],
    'ward' => ['Phường / Xã', $address?->ward, 'address-level2'],
    'address_line' => ['Địa chỉ cụ thể (số nhà, tên đường)', $address?->address_line, 'street-address'],
])
<x-layouts.app title="Thanh toán">
    <div class="site-container py-10">
        <h1 class="mb-6 font-heading text-3xl font-bold">Thanh toán và giao hàng</h1>

        @if ($removed)
            <p role="alert" class="mb-6 rounded-md bg-surface px-4 py-3 text-sm">Đã bỏ {{ $removed }} sản phẩm không còn bán khỏi giỏ hàng.</p>
        @endif
        @foreach (['order', 'checkout_token'] as $key)
            @error($key)
                <p role="alert" class="mb-6 rounded-md border border-red-700 px-4 py-3 text-sm text-red-700">{{ $message }}</p>
            @enderror
        @endforeach

        {{-- Khóa nút sau lần nhấn đầu; server vẫn chống đơn trùng bằng checkout_token --}}
        <form method="POST" action="{{ route('checkout.store') }}" novalidate class="grid gap-10 lg:grid-cols-[1fr_24rem]"
            onsubmit="this.querySelector('[type=submit]').disabled = true">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

            <div class="space-y-5">
                <h2 class="font-heading text-xl font-bold">Địa chỉ nhận hàng</h2>
                @foreach ($fields as $name => [$label, $default, $autocomplete])
                    <div>
                        <label for="{{ $name }}" class="mb-1 block text-sm font-bold">{{ $label }}</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $name === 'phone' ? 'tel' : 'text' }}" value="{{ old($name, $default) }}"
                            required autocomplete="{{ $autocomplete }}" class="h-12 w-full rounded-md border border-line px-4 focus:border-brand focus:outline-none">
                        @error($name) <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                @endforeach
                <div>
                    <label for="note" class="mb-1 block text-sm font-bold">Ghi chú (tùy chọn)</label>
                    <textarea id="note" name="note" rows="3" maxlength="500" class="w-full rounded-md border border-line px-4 py-3 focus:border-brand focus:outline-none">{{ old('note') }}</textarea>
                    @error('note') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <h2 class="font-heading text-xl font-bold">Phương thức thanh toán</h2>
                <label class="flex items-center gap-3">
                    <input type="radio" name="payment_method" value="cod" checked class="size-4 accent-brand"> Khi nhận hàng (COD)
                </label>
                @error('payment_method') <p role="alert" class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <section class="h-fit rounded-md border border-line p-6">
                <h2 class="mb-4 font-heading text-xl font-bold">Tóm tắt đơn hàng</h2>
                <ul class="mb-4 space-y-2 border-b border-line pb-4 text-sm">
                    @foreach ($items as $item)
                        <li class="flex justify-between gap-4">
                            <span>{{ $item['quantity'] }} × {{ $item['name'] }} / {{ $item['color'] }} / {{ $item['size'] }}</span>
                            <x-money :value="$item['line_total']" />
                        </li>
                    @endforeach
                </ul>
                <x-order-summary :$subtotal :$discount :$shippingFee :$total />
                <div class="mt-6"><x-submit-button>Xác nhận đặt hàng</x-submit-button></div>
            </section>
        </form>
    </div>
</x-layouts.app>
