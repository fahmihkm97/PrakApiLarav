@extends('layouts.app')

@section('content')
<style>
    .article-container {
        max-width: 800px; margin: 40px auto; background: white; padding: 50px;
        border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #f3f4f6;
    }
    .article-title { font-size: 36px; font-weight: 900; color: #111827; margin-bottom: 10px; }
    .article-meta { display: flex; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb; }
    .author-avatar {
        width: 40px; height: 40px; background-color: #e0e7ff; color: #4338ca;
        border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px;
    }
    .article-content { font-size: 1.125rem; line-height: 1.8; color: #374151; margin-bottom: 40px; white-space: pre-line; }
    .btn-back { display: inline-flex; align-items: center; text-decoration: none; color: #6b7280; font-weight: 600; }
    .btn-back:hover { color: #111827; }

    /* --- PERBAIKAN POSISI TOMBOL DETAIL --- */
    .action-container {
        border-top: 1px solid #e5e7eb; padding-top: 20px; 
        display: flex; justify-content: flex-end; align-items: center; gap: 10px;
    }
    
    /* Class 'btn-action' dipakai oleh <a> dan <button> agar identik */
    .btn-action {
        padding: 0 20px; 
        height: 42px; /* Paksa tinggi pixel sama persis */
        border-radius: 6px; 
        font-weight: 600; 
        text-decoration: none; 
        font-size: 14px;
        display: inline-flex; /* KUNCI: Flexbox di dalam tombol */
        align-items: center;  /* Teks rata tengah vertikal */
        justify-content: center;
        border: 1px solid transparent; 
        cursor: pointer;
        font-family: inherit;
        box-sizing: border-box;
    }

    .btn-edit { background: #fffbeb; color: #d97706; border-color: #fcd34d; }
    .btn-edit:hover { background: #fcd34d; color: #78350f; }
    
    .btn-delete { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
    .btn-delete:hover { background: #fee2e2; color: #991b1b; }
    
    /* Form hanya sebagai wrapper */
    .form-wrapper { display: flex; margin: 0; }
</style>

<div class="article-container">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('posts.index') }}" class="btn-back"> &larr; Kembali ke Daftar </a>
    </div>

    <h1 class="article-title">{{ $post->title }}</h1>
    
    <div class="article-meta">
        <div class="author-avatar">{{ substr($post->user->name ?? 'A', 0, 1) }}</div>
        <div>
            <div style="font-weight: 700; color: #111827;">{{ $post->user->name ?? 'Anonim' }}</div>
            <div style="font-size: 14px; color: #6b7280;">Diposting {{ $post->created_at->format('d M Y, H:i') }}</div>
        </div>
    </div>

    <div class="article-content">{{ $post->content }}</div>

    @auth
        @if(Auth::id() == $post->user_id || Auth::user()->is_admin)
            <div class="action-container">
                {{-- Link Edit --}}
                <a href="{{ route('posts.edit', $post) }}" class="btn-action btn-edit">
                    Edit Post
                </a>

                {{-- Form Delete --}}
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="form-wrapper">
                    @csrf
                    @method('DELETE')
                    {{-- Tombol Delete --}}
                    <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus?')">
                        Hapus Post
                    </button>
                </form>
            </div>
        @endif
    @endauth
</div>
@endsection