@extends('layouts.app')

@section('content')
    <h2>Selamat Datang di Dashboard</h2>
    <p>Halo, {{ Auth::user()->name }}!</p>
@endsection
