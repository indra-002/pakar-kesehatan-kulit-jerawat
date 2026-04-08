<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('username', 'ASC')->get();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:25|unique:users,username',
            'password' => 'required|string|min:4|confirmed',
            'role' => 'required|in:Admin',
        ]);

        User::create($request->only('username', 'password', 'role'));
        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus!');
    }
}
