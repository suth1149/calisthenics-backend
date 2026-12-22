<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $search = $request->query('search');

        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,pt,user',
        ]);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Bạn không thể tự hạ cấp vai trò của chính mình.']);
        }

        $user->update([
            'role' => $request->input('role'),
        ]);

        return back()->with('success', 'Đã cập nhật vai trò người dùng thành ' . strtoupper($user->role) . '.');
    }

    public function toggleActive(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Bạn không thể tự khóa tài khoản của chính mình.']);
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $statusText = $user->is_active ? 'mở khóa' : 'tạm khóa';

        return back()->with('success', "Đã {$statusText} tài khoản {$user->email}.");
    }
}