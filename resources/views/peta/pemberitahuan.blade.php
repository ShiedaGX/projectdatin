@extends('layouts.app')

@section('title', 'Pembaruan Sistem')
@section('heading', 'Pembaruan Sistem')
@section('subheading', 'Integrasi fitur peta transportasi')

@section('content')
<div style="max-width:680px;margin:60px auto;padding:36px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;text-align:center;">
    <div style="font-size:40px;color:#2563eb;">&#9432;</div>

    <h2>Pemberitahuan Pembaruan Sistem</h2>

    <p style="color:#64748b;line-height:1.8;margin:20px 0 28px;">
        Fitur Peta Jaringan Transportasi telah diintegrasikan
        ke dalam Peta Konektivitas untuk mempermudah analisis
        spasial dan konektivitas transportasi dalam satu halaman.
        Silakan gunakan Peta Konektivitas untuk melanjutkan.
    </p>

    <a href="{{ route('peta.index') }}"
       style="display:inline-block;background:#2563eb;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:600;">
        Buka Peta Konektivitas
    </a>
</div>
@endsection
