@extends('errors.layout')

@section('code', '419')
@section('label', 'Page Expired')
@section('title', 'Sesi Kedaluwarsa')
@section('eyebrow', 'Sesi Berakhir')
@section('heading', 'Sesi Anda telah berakhir')
@section('message', 'Halaman terlalu lama dibiarkan terbuka sehingga token keamanan tidak lagi valid. Muat ulang halaman lalu kirimkan formulir Anda kembali.')

@section('actions')
    <button type="button" onclick="location.reload()" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-solid fa-rotate-right"></i>
        Muat Ulang
    </button>
@endsection
