@extends('errors.layout')

@section('code', '401')
@section('label', 'Unauthorized')
@section('title', 'Perlu Login')
@section('eyebrow', 'Autentikasi Diperlukan')
@section('heading', 'Silakan masuk terlebih dahulu')
@section('message', 'Halaman ini membutuhkan sesi login yang aktif. Silakan masuk menggunakan akun Anda, lalu buka kembali halaman yang dituju.')

@section('actions')
    <a href="{{ route('login') }}" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-solid fa-right-to-bracket"></i>
        Masuk
    </a>
@endsection
