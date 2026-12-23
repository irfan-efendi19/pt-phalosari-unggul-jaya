@extends('errors.layout')

@section('code', '500')
@section('label', 'Server Error')
@section('title', 'Kesalahan Server')
@section('eyebrow', 'Kendala Teknis')
@section('heading', 'Terjadi kesalahan pada server kami')
@section('message', 'Permintaan Anda tidak dapat kami proses karena kendala teknis. Tim kami sudah menerima laporan otomatis dan akan segera menanganinya. Silakan coba beberapa saat lagi.')

@section('actions')
    <a href="{{ route('contact') }}" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-regular fa-envelope"></i>
        Laporkan Kendala
    </a>
@endsection
