@extends('Layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-md-2 text-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($author) }}&background=1a2340&color=fff&size=100"
                alt="{{ $author }}" class="rounded-circle mb-2" style="width: 100px; height: 100px;">
        </div>
        <div class="col-md-10 d-flex flex-column justify-content-center">
            <h2 class="fw-bold mb-1">{{ $author }}</h2>
            <div class="text-muted">Spesialis {{ $posts->first()->category ?? '' }}</div>
        </div>
    </div>

    <h4 class="mb-3">Artikel yang ditulis:</h4>
    <div class="row g-4">
        @foreach ($posts as $post)
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Apa itu <span class="text-primary">{{ $post->title }}</span>?<br>
                            Beserta Pengertian dan Cara Kerjanya
                        </h5>
                        <div class="mb-2 text-muted" style="font-size: 0.95rem;">
                            {{ \Carbon\Carbon::parse($post->date)->format('d M Y') }} | {{ $post->category }}
                        </div>
                        <p class="card-text">{{ $post->excerpt }}</p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-outline-primary btn-sm mt-2">read
                            more…</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
