<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'orderCount' => $request->user()->orders()->count(),
        ]);
    }

    public function update(ProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    public function password(PasswordUpdateRequest $request)
    {
        $request->user()->update(['password' => $request->input('password')]);
        $request->session()->regenerate();

        return back()->with('success', 'Đã đổi mật khẩu.');
    }
}
