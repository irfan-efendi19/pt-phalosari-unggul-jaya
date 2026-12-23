@extends('errors.layout')

@section('code', '503')
@section('label', 'Service Unavailable')
@section('title', 'Sedang Dalam Pemeliharaan')
@section('eyebrow', 'Pemeliharaan Terjadwal')
@section('heading', 'Situs sedang dalam pemeliharaan')
@section('message', 'Kami sedang melakukan peningkatan layanan agar pengalaman Anda semakin baik. Situs akan segera kembali normal. Untuk kebutuhan mendesak, silakan hubungi tim sales kami langsung.')

@section('actions')
    <a href="{{ route('contact') }}" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-regular fa-envelope"></i>
        Hubungi Kami
    </a>
@endsection
