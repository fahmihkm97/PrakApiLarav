@extends('layouts.app')

@section('content')
<div style="max-width: 700px; margin: 60px auto; padding: 0 20px; font-family: 'Inter', sans-serif;">

    {{-- KARTU UTAMA --}}
    <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 20px; padding: 60px 40px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01); text-align: center;">

        {{-- Label Kecil --}}
        <div style="margin-bottom: 25px;">
            <span style="background-color: #eff6ff; color: #3b82f6; padding: 8px 16px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px;">
                Informasi
            </span>
        </div>

        {{-- Judul Besar --}}
        <h1 style="font-size: 36px; font-weight: 900; color: #111827; margin: 0 0 20px 0; letter-spacing: -1px;">
            Tentang Kami
        </h1>

        {{-- Deskripsi Singkat --}}
        <p style="font-size: 18px; color: #6b7280; line-height: 1.6; margin: 0 auto 40px auto; max-width: 450px;">
            Aplikasi ini dikembangkan sebagai bagian dari tugas praktikum Mata Kuliah Rekayasa Web (Laravel 12).
        </p>

        {{-- KARTU DATA MAHASISWA --}}
        <div style="background: #f9fafb; border: 1px solid #f3f4f6; border-radius: 16px; padding: 30px; display: inline-block; min-width: 320px; text-align: left; margin-bottom: 50px; position: relative;">
            
            {{-- Hiasan Dot (Opsional) --}}
            <div style="position: absolute; top: 20px; right: 20px; width: 10px; height: 10px; background: #10b981; border-radius: 50%;"></div>

            <div style="margin-bottom: 20px;">
                <p style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #9ca3af; margin: 0 0 8px 0; letter-spacing: 1px;">
                    Nama
                </p>
                <p style="font-size: 24px; font-weight: 800; color: #1f2937; margin: 0;">
                    Fahmi Hakim
                </p>
            </div>

            <div style="height: 1px; background-color: #e5e7eb; margin: 20px 0;"></div>

            <div>
                <p style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #9ca3af; margin: 0 0 8px 0; letter-spacing: 1px;">
                    Nim
                </p>
                <div style="background: #e0e7ff; color: #4338ca; display: inline-block; padding: 8px 12px; border-radius: 8px; font-family: monospace; font-size: 18px; font-weight: 700;">
                    G.211.23.0019
                </div>
            </div>
        </div>
        <br>

        {{-- Tombol Kembali --}}
        <a href="{{ url('/') }}" 
           style="display: inline-block; background-color: #111827; color: #ffffff; padding: 14px 40px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 15px; transition: background 0.3s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            Kembali ke Beranda
        </a>

    </div>
</div>
@endsection