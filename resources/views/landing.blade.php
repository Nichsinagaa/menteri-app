@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="card card-soft overflow-hidden mb-4">
    <div class="p-5 text-center text-white"
         style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
        <i class="bi bi-bank2 display-3"></i>
        <h1 class="display-5 fw-bold mt-3">Aplikasi Data Menteri Indonesia</h1>
        <p class="lead opacity-75">
            Praktikum Cloud Computing: Laravel di AWS dengan Nginx, PHP, dan MySQL.
        </p>
        <a href="{{ route('menteri.index') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold mt-2">
            Lihat Data Menteri <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-soft h-100 text-center p-4">
            <i class="bi bi-people-fill fs-1 text-primary"></i>
            <h2 class="fw-bold mt-2">{{ $total }}</h2>
            <p class="text-secondary mb-0">Menteri dalam basis data</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-soft h-100 text-center p-4">
            <i class="bi bi-cloud-check-fill fs-1 text-success"></i>
            <h5 class="fw-bold mt-2">Berjalan di Cloud</h5>
            <p class="text-secondary mb-0">Di-deploy ke server AWS/VPS</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-soft h-100 text-center p-4">
            <i class="bi bi-git fs-1 text-danger"></i>
            <h5 class="fw-bold mt-2">Alur Git</h5>
            <p class="text-secondary mb-0">Update lewat push dan pull</p>
        </div>
    </div>
</div>
@endsection