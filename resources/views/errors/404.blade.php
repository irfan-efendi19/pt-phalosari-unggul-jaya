@extends('errors.layout')

@section('code', '404')
@section('label', 'Not Found')
@section('title', 'Halaman Tidak Ditemukan')
@section('eyebrow', 'Halaman Tidak Ditemukan')
@section('heading', 'Halaman yang Anda cari tidak tersedia')
@section('message', 'Alamat yang Anda buka mungkin sudah dipindahkan, dihapus, atau salah ketik. Silakan periksa kembali tautannya, atau lanjutkan menjelajah melalui tautan cepat di bawah ini.')

@section('actions')
    <a href="{{ route('products.index') }}" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-solid fa-drumstick-bite"></i>
        Lihat Produk
    </a>
@endsection
