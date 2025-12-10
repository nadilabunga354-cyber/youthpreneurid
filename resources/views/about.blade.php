@extends('layouts.app')

@section('content')

<style>
    .about-hero {
        background: linear-gradient(to right, #f97316, #fb923c);
        color: white;
        padding: 80px 20px;
        border-radius: 30px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        margin-bottom: 80px;
    }

    .about-hero h1 {
        font-size: 48px;
        margin-bottom: 20px;
        font-weight: 800;
    }

    .about-hero p {
        font-size: 18px;
        max-width: 700px;
        margin: auto;
        opacity: .95;
        line-height: 1.7;
    }

    .about-content {
        max-width: 1100px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 60px;
        align-items: center;
        margin-bottom: 120px;
    }

    .about-content img {
        width: 100%;
        border-radius: 30px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .about-text h2 {
        font-size: 38px;
        margin-bottom: 20px;
        color: #111827;
    }

    .about-text p {
        font-size: 17px;
        color: #4b5563;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .values {
        background: #fff7ed;
        padding: 80px 20px;
        border-radius: 40px;
        max-width: 1100px;
        margin: auto auto 120px;
    }

    .values h2 {
        text-align: center;
        font-size: 40px;
        margin-bottom: 60px;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
    }

    .value-card {
        background: white;
        padding: 30px;
        border-radius: 28px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        text-align: center;
        transition: .3s ease;
    }

    .value-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
    }

    .value-card h3 {
        font-size: 22px;
        margin-bottom: 10px;
    }

    .value-card p {
        font-size: 15px;
        color: #4b5563;
    }
</style>

<!-- HERO -->
<div class="about-hero">
    <h1>Tentang YouthpreneurID</h1>
    <p>
        Platform digital yang mendukung dan mengembangkan potensi pemuda Indonesia
        agar menjadi wirausahawan yang mandiri, kreatif, dan berdaya saing.
    </p>
</div>

<!-- KONTEN UTAMA -->
<div class="about-content">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f">

    <div class="about-text">
        <h2>Siapa Kami?</h2>
        <p>
            YouthpreneurID adalah website layanan yang hadir untuk membantu generasi muda
            mengembangkan ide bisnis, keterampilan kewirausahaan, dan mentalitas sukses
            di dunia usaha.
        </p>

        <p>
            Kami menyediakan pelatihan, mentoring, komunitas, dan berbagai program strategis
            yang dirancang khusus untuk mendukung perjalanan wirausaha pemula hingga berkembang.
        </p>
    </div>
</div>

<!-- NILAI-NILAI KAMI -->
<div class="values">
    <h2>Nilai-Nilai Kami</h2>

    <div class="values-grid">
        <div class="value-card">
            <h3>Inovatif</h3>
            <p>Mendorong lahirnya ide-ide bisnis kreatif dan solutif.</p>
        </div>

        <div class="value-card">
            <h3>Kolaboratif</h3>
            <p>Membangun jaringan dan komunitas yang saling mendukung.</p>
        </div>

        <div class="value-card">
            <h3>Berdaya</h3>
            <p>Memberikan akses dan peluang agar pemuda bisa mandiri secara ekonomi.</p>
        </div>
    </div>
</div>

@endsection
