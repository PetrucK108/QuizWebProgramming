@extends('Layouts.app')

@section('content')
    <div class="mb-3" style="font-weight: 600; font-size: 1.1rem;">
        {{ $post->category ?? '' }}
    </div>
    <div class="card shadow-sm mb-4" style="border: none; background: #1a2340; border-radius: 20px;">
        <div class="card-body d-flex align-items-center" style="padding: 2rem;">
            <div style="flex: 1;">
                <h2 style="color: #fff; font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">
                    Apa itu <span style="color: #ff4c8b;">{{ $post->title }}</span>?<br>
                    Beserta Pengertian dan Cara Kerjanya
                </h2>
            </div>
            {{-- Optional: Tambahkan gambar jika ingin, contoh: --}}
            {{-- <img src="..." alt="..." style="height: 160px; border-radius: 12px;"> --}}
        </div>
    </div>
    <div class="mb-2" style="color: #888;">
        {{ \Carbon\Carbon::parse($post->date)->format('d M Y') }} | {{ $post->author }}
    </div>
    <div class="mb-4" style="font-size: 1.05rem; color: #222;">
        {!! nl2br(e($post->content)) !!}
    </div>
    <div class="mt-4">
        <a href="{{ url()->previous() }}" class="text-decoration-none">&larr; back</a>
    </div>
@endsection
