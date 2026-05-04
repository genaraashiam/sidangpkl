<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\TemplateController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AdminController;

use App\Models\Template;
use App\Models\Kategori;
use App\Models\Admin;


// ================= HOME (BIAR LANGSUNG KE LOGIN) =================
Route::get('/', function () {
    return redirect()->route('login');
});


// ================= LOGIN =================

// FORM LOGIN
Route::get('/login', function () {
    return view('layouts.login');
})->name('login');


// PROSES LOGIN
Route::post('/login', function (Request $request) {

    $admin = Admin::where('email', $request->email)->first();

    if ($admin && Hash::check($request->password, $admin->password)) {

        Session::put('admin', $admin->id);
        Session::put('nama_admin', $admin->nama_admin);

        return redirect('/dashboard');
    }

    return back()->with('error', 'Email atau password salah');
});


// LOGOUT
Route::get('/logout', function () {
    Session::flush();
    return redirect('/login')->with('success', 'Berhasil logout');
});


// ================= DASHBOARD =================
Route::get('/dashboard', function () {

    if (!Session::get('admin')) {
        return redirect('/login');
    }

    $totalTemplate = Template::count();
    $totalKategori = Kategori::count();
    $totalAdmin = Admin::count();

    $templateTerbaru = Template::latest()->take(5)->get();

    $kategoriTerbanyak = Kategori::withCount('templates')
        ->orderBy('templates_count', 'desc')
        ->take(5)
        ->get();

    return view('home.dashboard', compact(
        'totalTemplate',
        'totalKategori',
        'totalAdmin',
        'templateTerbaru',
        'kategoriTerbanyak'
    ));
});


// ================= TEMPLATE =================
Route::get('/template', [TemplateController::class, 'index'])->name('template.index');
Route::get('/template/create', [TemplateController::class, 'create'])->name('template.create');
Route::post('/template/store', [TemplateController::class, 'store'])->name('template.store');
Route::get('/template/{id}', [TemplateController::class, 'show'])->name('template.show');
Route::get('/template/edit/{id}', [TemplateController::class, 'edit'])->name('template.edit');
Route::post('/template/update/{id}', [TemplateController::class, 'update'])->name('template.update');
Route::get('/template/hapus/{id}', [TemplateController::class, 'destroy'])->name('template.destroy');


// ================= KATEGORI =================
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::post('/kategori/update/{id}', [KategoriController::class, 'update'])->name('kategori.update');
Route::get('/kategori/hapus/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');


// ================= ADMIN =================
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::get('/admin/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
