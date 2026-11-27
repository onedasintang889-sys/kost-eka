<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Kelola akun pengguna, hanya untuk role owner
class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['daftar' => User::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'admin'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, null, true);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['username'].'@kosteka.local',
            'role' => $data['role'],
            'password' => $data['password'],
        ]);
        ActivityLog::catat('user_simpan', "User {$user->username} disimpan");

        return redirect()->route('users.index')->with('success', 'User berhasil disimpan');
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user->id, false);

        // Cegah owner menurunkan role-nya sendiri lalu terkunci dari menu ini
        if ($user->id === $request->user()->id && $data['role'] !== $user->role) {
            return back()->withInput()->withErrors(['role' => 'Tidak bisa mengubah role akun sendiri']);
        }

        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->email = $data['username'].'@kosteka.local';
        $user->role = $data['role'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();
        ActivityLog::catat('user_simpan', "User {$user->username} disimpan");

        return redirect()->route('users.index')->with('success', 'User berhasil disimpan');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak bisa hapus akun sendiri');
        }
        if (User::count() <= 1) {
            return back()->with('error', 'Minimal harus ada 1 user');
        }

        $username = $user->username;
        $user->delete();
        ActivityLog::catat('user_hapus', "User {$username} dihapus");

        return back()->with('success', 'User dihapus');
    }

    private function validasi(Request $request, ?int $id, bool $wajibPassword): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'regex:/^[a-zA-Z0-9_]{3,20}$/', Rule::unique('users', 'username')->ignore($id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => [$wajibPassword ? 'required' : 'nullable', 'string', 'min:6'],
        ], [
            'username.regex' => 'Username 3-20 karakter (huruf, angka, _)',
            'username.unique' => 'Username sudah dipakai',
            'password.required' => 'Password minimal 6 karakter',
            'password.min' => 'Password minimal 6 karakter',
        ]);
    }
}
