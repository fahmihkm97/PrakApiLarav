@extends('layouts.app')

@section('content')
{{-- Menggunakan style yang sama agar konsisten --}}
<style>
    .modern-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        padding: 40px;
        max-width: 800px;
        margin: 40px auto;
        border: 1px solid #f3f4f6;
    }
    .form-label { display: block; font-weight: 600; color: #374151; margin-bottom: 8px; }
    .form-input {
        width: 100%; padding: 12px 16px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; box-sizing: border-box;
    }
    .form-input:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }
    .btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; font-size: 0.95rem; }
    .btn-warning { background-color: #f59e0b; color: white; }
    .btn-warning:hover { background-color: #d97706; }
    .btn-secondary { background-color: #f3f4f6; color: #4b5563; margin-right: 10px; }
    .error-box { background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 16px; border-radius: 8px; margin-bottom: 24px; }
</style>

<div class="modern-card">
    <div style="border-bottom: 1px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 800; color: #111827; margin: 0;">Edit Post ✏️</h1>
        <p style="color: #6b7280; margin-top: 5px;">Perbarui konten: <b>{{ $post->title }}</b></p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 24px;">
            <label for="title" class="form-label">Judul Post</label>
            <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required 
                   class="form-input">
        </div>

        <div style="margin-bottom: 30px;">
            <label for="content" class="form-label">Isi Konten</label>
            <textarea id="content" name="content" rows="10" required 
                      class="form-input">{{ old('content', $post->content) }}</textarea>
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-warning">
                Perbarui Post
            </button>
        </div>
    </form>
</div>
@endsection