@props(['value'])
<span {{ $attributes->class('whitespace-nowrap') }}>{{ number_format($value, 0, ',', '.') }} đ</span>
