@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Dashboard Pimpinan</h1>
            <p>Selamat datang, {{ Auth::user()->name }}</p>
            
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Lihat Jadwal</h5>
                            <p class="card-text">Lihat jadwal kegiatan</p>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-primary">Lihat Jadwal</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Lihat Kegiatan</h5>
                            <p class="card-text">Lihat data kegiatan</p>
                            <a href="{{ route('kegiatan.index') }}" class="btn btn-primary">Lihat Kegiatan</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Lihat Menu Harian</h5>
                            <p class="card-text">Lihat menu harian</p>
                            <a href="{{ route('menu-harian.index') }}" class="btn btn-primary">Lihat Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection