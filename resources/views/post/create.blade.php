@extends('layouts.app')

@section('content')

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #f7f7f7;
        padding: 40px 0;
    }

    .page-wrapper {
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
    }

    .card-create {
        background: #ffffff;
        padding: 35px;
        border-radius: 22px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
        text-align: center;
        color: #111827;
    }

    p.subtitle {
        text-align: center;
        margin-bottom: 25px;
        color: #6b7280;
        font-size: 15px;
    }

    label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #374151;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 14px 16px;
        border-radius: 14px;
        background: white;
        font-size: 15px;
        border: 1px solid #d1d5db;
        transition: .25s ease;
    }

    input:focus,
    textarea:focus {
        border-color: #fb923c;
        box-shadow: 0 0 0 3px rgba(251,146,60,0.25);
        outline: none;
    }

    .file-box {
        border: 2px dashed #fcd9b6;
        background: #fff7ed;
        padding: 25px;
        border-radius: 14px;
        text-align: center;
        color: #a16207;
    }

    .btn-save {
        background: #ff6b00;
        padding: 13px 28px;
        width: 100%;
        border-radius: 999px;
        color: white;
        border: none;
        font-weight: 700;
        font-size: 17px;
        margin-top: 20px;
        transition: .25s;
        box-shadow: 0 6px 18px rgba(255,107,0,0.35);
    }

    .btn-save:hover {
        background: #e45f00;
        transform: translateY(-2px);
    }

    .alert-error,
    .alert-success {
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .alert-error {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #047857;
    }
</style>

<div class="page-wrapper">
    <div class="card-create">

        <h1>Tambah Layanan</h1>
        <p class="subtitle">Masukkan informasi layanan baru dengan lengkap.</p>

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label>Nama Layanan</label>
                <input type="text" name="layanan" value="{{ old('layanan') }}">
            </div>

            <div class="mb-5">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-5">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ old('harga') }}">
            </div>

            <div class="mb-5">
                <label>Foto</label>
                <div class="file-box">
                    <input type="file" name="foto">
                </div>
            </div>

            <button type="submit" class="btn-save">Simpan Layanan</button>
        </form>

    </div>
</div>

@endsection