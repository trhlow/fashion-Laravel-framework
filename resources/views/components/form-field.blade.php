@props(['name', 'label', 'type' => 'text', 'value' => null])
@php($error = $errors->first($name))

<div>
    <label for="{{ $name }}" class="sr-only">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" placeholder="{{ $label }}"
            @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
            @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->class([
                'h-13 w-full rounded-md border bg-white px-4 text-base placeholder:text-muted focus:border-brand focus:ring-3 focus:ring-brand/10 focus:outline-none sm:h-14 sm:px-5',
                'pr-14 sm:pr-14' => $type === 'password',
                'border-red-700' => $error,
                'border-line' => ! $error,
            ]) }}>
        @if ($type === 'password')
            <button hidden type="button" data-password-toggle aria-controls="{{ $name }}" aria-pressed="false"
                aria-label="Hiện {{ mb_strtolower($label) }}" class="group absolute inset-y-0 right-1 w-12 cursor-pointer rounded-md text-ink hover:text-brand">
                <svg aria-hidden="true" class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M2 12Q12 -4 22 12Q12 28 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                    <path class="hidden group-aria-pressed:block" d="M3 3l18 18"/>
                </svg>
            </button>
        @endif
    </div>
    @if ($error)
        <p id="{{ $name }}-error" role="alert" class="mt-2 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
