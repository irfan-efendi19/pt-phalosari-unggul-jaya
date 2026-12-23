@extends('errors.layout')

@section('code', '429')
@section('label', 'Too Many Requests')
@section('title', 'Terlalu Banyak Permintaan')
@section('eyebrow', 'Permintaan Dibatasi')
@section('heading', 'Terlalu banyak permintaan dalam waktu singkat')
@section('message', 'Demi keamanan, kami membatasi jumlah permintaan dari satu perangkat. Mohon tunggu sekitar satu menit, lalu coba kembali.')

@section('actions')
    <button type="button" onclick="location.reload()" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-solid fa-rotate-right"></i>
        Coba Lagi
    </button>
@endsection
