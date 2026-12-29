@if ($errors->any())
    <ul role="alert" class="mb-6 space-y-1 rounded-md border border-red-700 px-4 py-3 text-sm text-red-700">
        @foreach ($errors->all() as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
