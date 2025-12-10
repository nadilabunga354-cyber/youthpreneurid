@extends('layouts.app')

@section('content')

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    .page-wrapper {
        max-width: 700px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .card-edit {
        background: #ffffff;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        border: 1px solid #f1f1f1;
    }

    label {
        font-weight: 600;
        margin-bottom: 8px;
        display: inline-block;
        color: #444;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"],
    select {
        width: 100%;
        padding: 12px 15px;
        border-radius: 12px;
        border: 1px solid #ccc;
        font-size: 15px;
        outline: none;
        transition: 0.25s;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 5px rgba(255,107,0,0.3);
    }

    .btn-save {
        background-color: #ff6b00;
        padding: 12px 28px;
        border-radius: 30px;
        color: white;
        font-weight: 700;
        font-size: 17px;
        transition: .25s;
    }

    .btn-save:hover {
        background-color: #e45f00;
    }

    .btn-back {
        background: #e5e7eb;
        padding: 12px 28px;
        border-radius: 30px;
        font-weight: 600;
        margin-right: 10px;
        transition: .25s;
    }

    .btn-back:hover {
        background: #d5d6db;
    }

    .preview-img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 14px;
        margin-top: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
</style>

<div class="page-wrapper">

    <h1 class="text-3xl font-extrabold mb-8 text-gray-800">
        ✏ Edit Layanan
    </h1>

    <div class="card-edit">

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Nama layanan -->
            <div class="mb-6">
                <label>Nama Layanan</label>
                <input type="text" name="layanan" value="{{ $post->layanan }}" required>
            </div>

            <!-- Harga -->
            <div class="mb-6">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="{{ $post->harga }}" required>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" required>{{ $post->deskripsi }}</textarea>
            </div>

            <!-- Foto -->
            <div class="mb-6">
                <label>Foto Layanan</label>
                <input type="file" name="foto">

                @if ($post->foto)
                    <p class="mt-2 text-sm text-gray-500">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $post->foto) }}" class="preview-img">
                @endif
            </div>

            <!-- Button -->
            <div class="mt-8 flex items-center">
                <a href="{{ route('posts.index') }}" class="btn-back">← Kembali</a>

                <button type="submit" class="btn-save">
                    💾 Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection