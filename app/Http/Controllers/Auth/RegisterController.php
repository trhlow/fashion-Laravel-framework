<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        // Mật khẩu được băm nhờ cast 'hashed' trong model User.
        $user = User::create($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('status', 'Đăng ký thành công.');
    }
}
