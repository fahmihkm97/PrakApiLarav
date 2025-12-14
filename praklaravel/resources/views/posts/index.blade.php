@extends('layouts.app')

@section('content')
<style>
    /* Styling Container */
    .page-container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
    
    .page-header {
        margin: 40px 0 20px 0; 
        display: flex; justify-content: space-between; align-items: center;
    }
    
    /* Kartu Post */
    .post-card {
        background: white; border-radius: 12px; padding: 25px; margin-bottom: 20px;
        border: 1px solid #f3f4f6; box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .post-card:hover {
        transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); border-color: #e5e7eb;
    }
    
    /* Typography */
    .post-title { font-size: 22px; font-weight: 700; color: #111827; margin: 0 0 10px 0; }
    .post-meta { font-size: 0.875rem; color: #6b7280; margin-bottom: 15px; display: block; }
    
    /* Tombol Create */
    .btn-create {
        background-color: #4f46e5; color: white; padding: 10px 20px; 
        border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
    }
    .btn-create:hover { background-color: #4338ca; }

    /* --- PERBAIKAN POSISI LINK EDIT & HAPUS --- */
    .action-group {
        border-top: 1px solid #f3f4f6; padding-top: 15px; 
        display: flex; align-items: center; /* KUNCI 1: Flexbox agar sejajar vertikal */
    }

    .action-link {
        font-size: 14px; font-weight: 600; text-decoration: none; 
        display: inline-flex; align-items: center; /* Pastikan icon/teks rata */
    }
    
    .link-view { color: #4f46e5; margin-right: 15px; }
    .link-edit { color: #f59e0b; }
    
    .separator { color: #e5e7eb; margin: 0 10px; font-size: 14px; }

    /* Reset total untuk tombol delete agar sama persis dengan link text */
    .btn-delete { 
        background: none; 
        border: none; 
        color: #ef4444; 
        font-weight: 600; 
        font-size: 14px; 
        cursor: pointer; 
        padding: 0;
        margin: 0;
        font-family: inherit; /* Warisi font halaman */
        line-height: inherit; /* Warisi tinggi baris */
        vertical-align: baseline; /* Sejajar garis teks */
    }
    .btn-delete:hover { text-decoration: underline; }
    
    /* Form wrapper harus inline agar tidak membuat baris baru */
    .form-inline { display: inline; margin: 0; padding: 0; }
</style>

<div class="page-container">
    
    <div class="page-header">
        <div>
            <h1 style="font-size: 32px; font-weight: 800; color: #111827; margin: 0;">Post Terbaru </h1>
            <p style="color: #6b7280; margin: 5px 0 0 0;">Temukan tulisan terbaru dari komunitas.</p>
        </div>
        @auth
            <a href="{{ route('posts.create') }}" class="btn-create">
                + Tambah Post
            </a>
        @endauth
    </div>

    @foreach ($posts as $post)
        <div class="post-card">
            <h3 class="post-title">{{ $post->title }}</h3>
            <small class="post-meta">
                Ditulis oleh <span style="font-weight: 600; color: #374151;">{{ $post->user->name ?? 'Anonim' }}</span> 
                &bull; {{ $post->created_at->diffForHumans() }}
            </small>
            
            <p style="color: #4b5563; line-height: 1.6; margin-bottom: 20px;">
                {{ Str::limit($post->content, 180) }}
            </p>
            
            <div class="action-group">
                <a href="{{ route('posts.show', $post) }}" class="action-link link-view">Baca Selengkapnya &rarr;</a>

                @auth
                    @if(Auth::id() == $post->user_id || Auth::user()->is_admin)
                        <span class="separator">|</span>
                        
                        <a href="{{ route('posts.edit', $post) }}" class="action-link link-edit">Edit</a>
                        
                        <span class="separator"></span> {{-- Spasi kecil --}}

                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="form-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Hapus postingan ini?')">
                                Hapus
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    @endforeach

    @if($posts->isEmpty())
        <div style="text-align: center; padding: 60px; background: white; border-radius: 12px; color: #9ca3af; border: 2px dashed #e5e7eb;">
            <p>Belum ada postingan. Jadilah yang pertama menulis!</p>
        </div>
    @endif
</div>
@endsection