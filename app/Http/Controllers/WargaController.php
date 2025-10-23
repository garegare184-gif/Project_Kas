<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class WargaController extends Controller
{
    public function index()
    {
        $wargas = User::where('role', 'warga')->get();
        return view('admin.warga.index', compact('wargas'));
    }

    public function create()
    {
        return view('admin.warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'alamat' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $password = $request->password ?? 'warga123';

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'password' => Hash::make($password),
            'role' => 'warga',
        ]);

        return redirect()->route('warga.index')->with('success', 'Warga berhasil ditambahkan!');
    }

    public function show($id)
    {
        $warga = User::findOrFail($id);
        return view('admin.warga.show', compact('warga'));
    }

    public function edit($id)
    {
        $warga = User::findOrFail($id);
        return view('admin.warga.edit', compact('warga'));
    }

    public function update(Request $request, $id)
    {
        $warga = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$id,
            'email' => 'required|email|unique:users,email,'.$id,
            'alamat' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only('name', 'username', 'email', 'alamat');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $warga->update($data);

        return redirect()->route('warga.index')->with('success', 'Warga berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $warga = User::findOrFail($id);
        $warga->delete();
        return redirect()->route('warga.index')->with('success', 'Warga berhasil dihapus!');
    }
    
}
