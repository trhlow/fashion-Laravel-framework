<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        return view('admin.users.index', [
            'users' => User::query()
                ->withCount('orders')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    // Chỉ khóa/mở khóa tài khoản khách hàng; người dùng bị khóa thì bị đăng xuất ở request kế tiếp (EnsureUserIsActive).
    public function update(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 403, 'Không thể khóa tài khoản quản trị viên.');

        $data = $request->validate(['is_active' => ['required', 'boolean']]);

        $user->forceFill(['is_active' => $data['is_active']])->save();

        $message = $user->is_active ? "Đã mở khóa tài khoản {$user->email}." : "Đã khóa tài khoản {$user->email}.";

        return back()->with('status', $message);
    }
}
