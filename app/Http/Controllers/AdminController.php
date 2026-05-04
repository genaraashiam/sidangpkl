<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // 🔥 INDEX
    public function index()
    {
        $admin = Admin::all();
        return view('home.admin.index', compact('admin'));
    }

    // 🔥 CREATE
    public function create()
    {
        return view('home.admin.create');
    }

    // 🔥 STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'nama_admin' => $request->nama_admin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil ditambahkan');
    }

    // 🔥 EDIT
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('home.admin.edit', compact('admin'));
    }

    // 🔥 UPDATE (EMAIL TIDAK DIUBAH ❗)
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama_admin' => 'required',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'nama_admin' => $request->nama_admin,
        ];

        // kalau password diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil diupdate');
    }

    // 🔥 DELETE
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil dihapus');
    }
}