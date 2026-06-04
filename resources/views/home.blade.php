@extends('layouts.template')

@section('styles')
    <style>
        body {
            margin: 0;
            padding: 0;
        }

        .hover-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .hover-card:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
@endsection

@section('content')
    <div class="container mt-3">
        <div class="card">
            <div class="card-header bg-primary text-white hover-card">
                <h3>Aplikasi Geospasial CRUD</h3>
            </div>

            <div class="card-body">
                <p>Aplikasi ini dibuat untuk memenuhi tugas mata kuliah Praktikum Pemrograman Geospasial Web Lanjut. Aplikasi ini menampilkan peta interaktif yang menunjukkan objek dengan geometri titik, garis, dan area yang dapat ditambah, ditampilkan, diubah, dan dihapus. Aplikasi ini dikembangkan dengan menggunakan Laravel dan PostgreSQL - PostGIS.</p>

            </div>
        </div>


        <div class="row mt-4">
            <div class="col-3">
                <div class="card border-primary hover-card">
                    <div class="card-header text-center">
                        <h3>Jumlah Point</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $points_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card border-success hover-card">
                    <div class="card-header text-center">
                        <h3>Jumlah Polyline</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $polylines_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card border-danger hover-card">
                    <div class="card-header text-center">
                        <h3>Jumlah Polygon</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $polygons_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card border-warning hover-card">
                    <div class="card-header text-center">
                        <h3>Jumlah User</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $users_count }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection