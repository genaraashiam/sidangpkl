<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\Kategori;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    // 🔥 INDEX + SEARCH
    public function index(Request $request)
    {
        $search = $request->search;

        $template = Template::with(['kategori', 'admin'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama_template', 'like', "%$search%")
                      ->orWhereHas('kategori', function ($q) use ($search) {
                          $q->where('nama_kategori', 'like', "%$search%");
                      });
            })
            ->latest()
            ->get();

        return view('home.template.index', compact('template'));
    }

    // 🔥 CREATE
    public function create()
    {
        $kategori = Kategori::all();
        $admin = Admin::all();

        return view('home.template.create', compact('kategori', 'admin'));
    }

    // 🔥 STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required',
            'doctype' => 'required',
            'gambar' => 'required|image',
            'id_kategori' => 'required',
            'id_admin' => 'required',
            'link_canva' => 'required',
        ]);

        // upload gambar
        $gambar = time().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('image'), $gambar);

        Template::create([
            'nama_template' => $request->nama_template,
            'doctype' => $request->doctype,
            'gambar' => $gambar,
            'id_kategori' => $request->id_kategori,
            'id_admin' => $request->id_admin,
            'link_canva' => $request->link_canva,
            'tanggal_upload' => Carbon::now(),
        ]);

        return redirect()->route('template.index')
            ->with('success','Data berhasil ditambahkan');
    }

    // 🔥 SHOW
    public function show($id)
    {
        $template = Template::with(['kategori','admin'])->findOrFail($id);
        return view('home.template.show', compact('template'));
    }

    // 🔥 EDIT
    public function edit($id)
    {
        $template = Template::findOrFail($id);
        $kategori = Kategori::all();
        $admin = Admin::all();

        return view('home.template.edit', compact('template', 'kategori', 'admin'));
    }

    // 🔥 UPDATE
    public function update(Request $request, $id)
    {
        $template = Template::findOrFail($id);

        $request->validate([
            'nama_template' => 'required',
            'doctype' => 'required',
            'id_kategori' => 'required',
            'id_admin' => 'required',
            'link_canva' => 'required',
        ]);

        // cek upload gambar baru
        if ($request->hasFile('gambar')) {
            $gambar = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('image'), $gambar);
        } else {
            $gambar = $template->gambar;
        }

        $template->update([
            'nama_template' => $request->nama_template,
            'doctype' => $request->doctype,
            'gambar' => $gambar,
            'id_kategori' => $request->id_kategori,
            'id_admin' => $request->id_admin,
            'link_canva' => $request->link_canva,
        ]);

        return redirect()->route('template.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // 🔥 DELETE
    public function destroy($id)
    {
        $template = Template::findOrFail($id);
        $template->delete();

        return redirect()->route('template.index')
            ->with('success','Data berhasil dihapus');
    }
}