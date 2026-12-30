{{-- Tạm dùng layout khách; đổi sang layout admin khi Dinh bàn giao --}}
<x-layouts.app title="Quản lý người dùng">
    <div class="site-container py-10">
        <a href="{{ route('admin.dashboard') }}" class="font-bold text-brand hover:underline">← Quản trị</a>
        <h1 class="mt-4 mb-6 font-heading text-3xl font-bold">Quản lý người dùng</h1>

        <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="mb-6 flex gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Tên, email hoặc số điện thoại" aria-label="Tìm người dùng"
                class="h-11 w-full max-w-sm rounded-md border border-line px-3">
            <button type="submit" class="h-11 cursor-pointer rounded-md border border-ink px-4 text-sm font-bold">Tìm</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-ink">
                    <tr>
                        @foreach (['Họ tên', 'Email', 'Số điện thoại', 'Vai trò', 'Số đơn', 'Ngày đăng ký', 'Trạng thái', 'Thao tác'] as $heading)
                            <th scope="col" class="px-3 py-3 whitespace-nowrap">{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-3 py-3 font-bold">{{ $user->name }}</td>
                            <td class="px-3 py-3">{{ $user->email }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $user->phone ?? '—' }}</td>
                            <td class="px-3 py-3">{{ $user->isAdmin() ? 'Quản trị viên' : 'Khách hàng' }}</td>
                            <td class="px-3 py-3">{{ $user->orders_count }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span @class(['font-bold', 'text-red-700' => ! $user->is_active])>{{ $user->is_active ? 'Đang hoạt động' : 'Đã khóa' }}</span>
                            </td>
                            <td class="px-3 py-3">
                                @unless ($user->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                        <button type="submit" class="cursor-pointer rounded-md border border-ink px-3 py-2 font-bold whitespace-nowrap hover:bg-surface">
                                            {{ $user->is_active ? 'Khóa' : 'Mở khóa' }}<span class="sr-only"> {{ $user->email }}</span>
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-3 py-8 text-center text-muted">Không tìm thấy người dùng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $users->links() }}</div>
    </div>
</x-layouts.app>
