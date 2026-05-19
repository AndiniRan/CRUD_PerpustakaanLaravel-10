<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('user.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,petugas,anggota',
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return redirect()->route('user.index')->with('success', 'Role user berhasil diupdate');
    }

        public function destroy($id)
    {
        $user = User::findOrFail($id);

        // biar admin ga bisa hapus diri sendiri
        if($user->id == auth()->id()){
            return back()->with('error', 'Tidak bisa hapus akun sendiri');
        }

        $user->delete();

        return redirect()->route('user.index')
                ->with('success', 'User berhasil dihapus');
    }
}