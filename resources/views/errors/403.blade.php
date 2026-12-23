@extends('errors.layout')

@section('code', '403')
@section('label', 'Forbidden')
@section('title', 'Akses Ditolak')
@section('eyebrow', 'Akses Dibatasi')
@section('heading', 'Anda tidak memiliki akses ke halaman ini')
@section('message', 'Halaman ini hanya dapat dibuka oleh pengguna dengan hak akses tertentu. Jika Anda merasa seharusnya memiliki akses, silakan hubungi administrator situs melalui kanal resmi kami.')

@section('actions')
    <a href="{{ route('contact') }}" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
        <i class="fa-regular fa-envelope"></i>
        Hubungi Admin
    </a>
@endsection
