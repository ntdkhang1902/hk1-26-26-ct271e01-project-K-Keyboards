<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $users = User::withCount('orders')
            ->when($q, fn ($w) => $w->where(fn ($s) => $s->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")))
            ->when($request->query('status') === 'locked', fn ($w) => $w->where('is_locked', true))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function toggleLock(Request $request, User $user)
    {
        if ($user->id === $request->user()->id || $user->isAdmin()) {
            return back()->with('error', 'Không thể khóa tài khoản quản trị viên.');
        }

        $user->forceFill(['is_locked' => ! $user->is_locked])->save();

        if ($user->is_locked) {
            // Dang xuat moi phien dang hoat dong cua tai khoan (session luu trong CSDL)
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
            }
        }

        return back()->with('success', ($user->is_locked ? 'Đã khóa' : 'Đã mở khóa').' tài khoản '.$user->email.'.');
    }
}
