<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // READ
    public function index()
    {
        $posts = Post::all();
        return view('post.index', compact('posts'));
    }

    // CREATE page
    public function create()
    {
        return view('post.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'layanan'   => 'required|max:150|unique:posts,layanan',
            'deskripsi' => 'required',
            'harga'     => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp|max:5120',
        ]);

        $data = [
            'layanan'   => $request->layanan,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
        ];

        // Upload foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('uploads', 'public');
        }

        Post::create($data);

        return back()->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    // EDIT page
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('post.edit', compact('post'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'layanan'   => 'required|max:150|unique:posts,layanan,' . $id,
            'deskripsi' => 'required',
            'harga'     => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $post = Post::findOrFail($id);

        $data = [
            'layanan'   => $request->layanan,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
        ];

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('uploads', 'public');
        }

        $post->update($data);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    // DELETE
    public function destroy($id)
    {
        Post::findOrFail($id)->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
