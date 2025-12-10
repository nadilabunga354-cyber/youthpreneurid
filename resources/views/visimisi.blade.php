@extends('layouts.app')

@section('content')

<style>
    .vm-hero {
        background: linear-gradient(to right, #fb923c, #f97316);
        color: white;
        padding: 80px 20px;
        border-radius: 30px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        margin-bottom: 80px;
    }

    .vm-hero h1 {
        font-size: 48px;
        margin-bottom: 20px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .vm-hero p {
        max-width: 700px;
        margin: auto;
        font-size: 18px;
        line-height: 1.7;
        opacity: .95;
    }

    .vm-content {
        max-width: 1100px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 60px;
        margin-bottom: 120px;
    }

    .vm-card {
        background: white;
        padding: 40px;
        border-radius: 30px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        transition: .3s ease;
    }

    .vm-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 70px rgba(0,0,0,0.15);
    }

    .vm-card h2 {
        font-size: 32px;
        margin-bottom: 15px;
        color: #111827;
    }

    .vm-card p, 
    .vm-card li {
        font-size: 16px;
        color: #4b5563;
        line-height: 1.7;
    }

    .vm-card ul {
        padding-left: 20px;
        margin-top: 10px;
    }

    .vm-card li {
        margin-bottom: 12px;
    }
</style>

<!-- HERO -->
<div class="vm-hero">
    <h1>Visi & Misi YouthpreneurID</h1>
    <p>
        Menjadi platform utama dalam mendukung pengembangan wirausaha muda yang inovatif,
        kreatif, dan berdaya saing global.
    </p>
</div>

<!-- KONTEN -->
<div class="vm-content">

    <!-- VISI -->
    <div class="vm-card">
        <h2>Visi</h2>
        <p>
            Menjadi platform layanan digital terpercaya yang melahirkan generasi
            wirausaha muda yang mandiri, kreatif, dan mampu bersaing di era digital.
        </p>
    </div>

    <!-- MISI -->
    <div class="vm-card">
        <h2>Misi</h2>
        <ul>
            <li>Menyediakan pelatihan kewirausahaan yang inovatif dan aplikatif</li>
            <li>Mendukung pemuda dalam mengembangkan ide bisnis yang berkelanjutan</li>
            <li>Membangun komunitas pengusaha muda yang kolaboratif</li>
            <li>Memberikan akses mentoring dan pendampingan bisnis</li>
        </ul>
    </div>

</div>

@endsection
