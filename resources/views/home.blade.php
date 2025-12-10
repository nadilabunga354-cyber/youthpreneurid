@extends('layouts.app')

@section('content')

<style>
    .hero {
        position: relative;
        height: 520px;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0,0,0,0.2);
        margin-bottom: 100px;
    }

    .hero img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom right, rgba(0,0,0,.85), rgba(0,0,0,.5));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
    }

    .badge {
        background: rgba(249,115,22,.2);
        color: #f97316;
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .hero h1 {
        color: white;
        font-size: 52px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .hero p {
        color: #f1f1f1;
        font-size: 18px;
        max-width: 600px;
        margin-bottom: 35px;
    }

    .btn-main {
        background: #f97316;
        color: white;
        padding: 16px 40px;
        border-radius: 999px;
        text-decoration: none;
        font-weight: bold;
        box-shadow: 0 20px 40px rgba(249,115,22,.4);
        transition: .3s ease;
    }

    .btn-main:hover {
        background: #ea580c;
        transform: scale(1.05);
    }

    .about {
        max-width: 1100px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(300px,1fr));
        gap: 70px;
        align-items: center;
        margin-bottom: 120px;
    }

    .about img {
        width: 100%;
        border-radius: 36px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .about h2 {
        font-size: 44px;
        margin-bottom: 25px;
        color: #111827;
    }

    .about p {
        font-size: 18px;
        color: #4b5563;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .services {
        background: #fff7ed;
        padding: 100px 30px;
        border-radius: 40px;
        margin-bottom: 120px;
    }

    .services-grid {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
        gap: 40px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 28px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        transition: .3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 70px rgba(0,0,0,0.15);
    }

    .card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 22px;
        margin-bottom: 20px;
    }

    .card h3 {
        font-size: 22px;
        margin-bottom: 10px;
    }

    .card p {
        color: #4b5563;
        font-size: 15px;
    }

    .cta {
        margin: 0 20px 120px;
        height: 420px;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0,0,0,0.2);
        position: relative;
    }

    .cta img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cta-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,.7);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .subscribe {
        max-width: 900px;
        margin: auto;
        text-align: center;
        margin-bottom: 120px;
    }

    .subscribe h3 {
        font-size: 38px;
        margin-bottom: 20px;
    }

    .subscribe p {
        color: #4b5563;
        margin-bottom: 30px;
        font-size: 17px;
    }

    .subscribe form {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .subscribe input {
        border: 2px solid #fed7aa;
        padding: 16px 25px;
        border-radius: 999px;
        width: 260px;
        font-size: 16px;
    }
</style>

<!-- HERO -->
<div class="hero">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f">
    <div class="hero-overlay">
        <div class="badge">Platform Wirausaha Muda</div>
        <h1>Bangun Masa Depan<br>Lewat Wirausaha Muda</h1>
        <p>
            YouthpreneurID membantu pemuda Indonesia mengembangkan ide bisnis, keterampilan,
            dan mentalitas wirausaha.
        </p>
        <a href="/posts" class="btn-main">Jelajahi Layanan</a>
    </div>
</div>

<!-- ABOUT -->
<div class="about">
    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df">

    <div>
        <h2>Tentang YouthpreneurID</h2>
        <p>
            YouthpreneurID adalah platform digital yang mendukung generasi muda untuk membangun usaha mandiri,
            meningkatkan kreativitas, serta menciptakan peluang kerja baru.
        </p>
        <a href="/about" style="color:#f97316;font-weight:bold;">Pelajari Lebih Lanjut →</a>
    </div>
</div>

<!-- SERVICES -->
<div class="services">
    <h2 style="text-align:center;font-size:44px;margin-bottom:60px;">Program & Layanan</h2>

    <div class="services-grid">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692">
            <h3>Pelatihan Bisnis</h3>
            <p>Program belajar intensif untuk membangun pola pikir wirausaha.</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216">
            <h3>Mentoring Startup</h3>
            <p>Pendampingan langsung dari mentor bisnis dan praktisi startup.</p>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1556761175-129418cb2dfe">
            <h3>Konsultasi Usaha</h3>
            <p>Solusi konsultasi untuk pengembangan dan perbaikan bisnis.</p>
        </div>

    </div>
</div>

<!-- CTA -->
<div class="cta">
    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978">
    <div class="cta-overlay">
        <a href="/visi-misi" class="btn-main">Lihat Visi & Misi</a>
    </div>
</div>

<!-- SUBSCRIBE -->
<div class="subscribe">
    <h3>Gabung Komunitas Youthpreneur</h3>
    <p>Dapatkan update program dan peluang usaha langsung ke email Anda.</p>

    <form>
        <input type="email" placeholder="Masukkan email Anda">
        <a href="#" class="btn-main">Daftar</a>
    </form>
</div>

@endsection
