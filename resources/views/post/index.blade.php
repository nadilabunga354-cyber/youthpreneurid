@extends('layouts.app')
@inject('Storage', 'Illuminate\Support\Facades\Storage')
@inject('Str', 'Illuminate\Support\Str')

@section('content')

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    /* Wrapper agar tidak full layar */
    .page-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    /* Section background */
    .services {
        background: #fff7ed;
        padding: 60px 30px;
        border-radius: 30px;
        margin-bottom: 60px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
    }

    /* Grid 3 card per baris */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        justify-items: center;
    }

    /* Card styling */
    .card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        width: 240px;
        min-height: 420px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        transition: .3s ease;
        position: relative;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 50px rgba(0,0,0,0.15);
    }

    .card img {
        width: 100%;
        height: 180px;
        border-radius: 16px;
        object-fit: cover;
        margin-bottom: 12px;
    }

    /* Foto kotak default */
    .h-56 {
        height: 140px !important;
        width: 140px !important;
        margin: 0 auto;
        background: #efefef;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Admin hover */
    .admin-actions {
        opacity: 0;
        transform: translateY(10px);
        transition: .3s ease;
        pointer-events: none;
    }

    .card:hover .admin-actions {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .price-text {
        color: #ff6b00 !important;
        font-weight: 800;
    }
</style>

<div class="page-wrapper">

    <h1 class="text-center text-4xl font-bold mb-10 text-gray-900">
        Katalog Layanan YouthpreneurID 🚀
    </h1>

    @if($posts->isEmpty())
        <div class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-200">
            <p class="text-gray-500 text-xl font-medium">
                Belum ada layanan yang tersedia
            </p>
        </div>
    @else

    <div class="services">
        <div class="services-grid">

            @foreach($posts as $post)
            <div class="card">

                <div class="h-56 bg-gray-100 overflow-hidden mx-auto" style="border-radius:16px;">
                    @if ($post->foto)
                        <img src="{{ asset('storage/' . $post->foto) }}" 
                            alt="{{ $post->layanan }}"
                            class="object-cover w-full h-full">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 text-sm">
                            <span class="text-4xl mb-2">📷</span>
                            Tidak ada foto
                        </div>
                    @endif
                </div>

                <h2 class="text-xl font-bold text-gray-900 mt-4 line-clamp-1">
                    {{ $post->layanan }}
                </h2>

                <p class="text-gray-500 text-sm leading-relaxed mt-2 line-clamp-2">
                    {{ Str::limit($post->deskripsi, 80) }}
                </p>

                <div class="flex items-center justify-between mt-4">
                    <p class="text-xl font-black text-orange-600">
                        Rp {{ number_format($post->harga, 0, ',', '.') }}
                    </p>
                    <span class="glass text-xs font-semibold text-orange-600 px-3 py-1 rounded-full">
                        POPULER
                    </span>
                </div>

                <div class="admin-actions absolute bottom-3 left-0 right-0 px-3 flex gap-3">

                    <a href="{{ route('posts.edit', $post->id) }}"
                        class="flex-1 text-center bg-blue-500 text-white px-3 py-2 rounded-full hover:bg-blue-600 transition">
                        ✏ Edit
                    </a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-500 text-white px-3 py-2 rounded-full hover:bg-red-600 transition"
                                onclick="return confirm('Yakin ingin hapus layanan ini?')">
                            🗑 Hapus
                        </button>
                    </form>

                </div>

            </div>
            @endforeach

        </div>
    </div>

    @endif

    <!-- BUTTON TAMBAH LAYANAN -->
    <div class="text-center mt-6">
        <a href="{{ route('posts.create') }}"
           class="inline-flex items-center bg-orange-600 text-white px-10 py-3 rounded-full font-bold text-lg shadow-md hover:bg-orange-700 transition">
            ➕ Tambah Layanan
        </a>
    </div>

</div>

@endsection