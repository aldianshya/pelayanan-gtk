<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'sekolah')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'sekolah',
            'password' => Hash::make($request->password),
        ]);

        return redirect('/admin/users')->with('success', 'Akun sekolah berhasil dibuat!');
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/admin/users')->with('success', 'Akun sekolah diperbarui!');
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return back()->with('success', 'Akun sekolah dihapus!');
    }
}
