@extends('layouts.master')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-6">404</h1>
        <p class="lead">Maaf, halaman yang Anda minta tidak ditemukan.</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
@endsection
