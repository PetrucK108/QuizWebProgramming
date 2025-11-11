@extends('Layouts.app')

@section('content')
    <div class="text-center my-5">
        <h1 style="font-weight: 700; font-size: 2rem;">Welcome To EduFun!</h1>
    </div>

    <div class="container mt-5">
        <h2 class="mb-4 text-center">Artikel Terbaru</h2>
        @php
            $filteredPosts = $posts->whereIn('category_slug', ['interactive-multimedia', 'software-engineering']);
        @endphp
        @if ($filteredPosts->isEmpty())
            <div class="alert alert-warning text-center">Belum ada artikel pada kategori ini.</div>
        @else
            <div class="row justify-content-center">
                @foreach ($filteredPosts as $post)
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm h-100" style="border: none;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text text-muted">{{ \Carbon\Carbon::parse($post->date)->format('d M Y') }} |
                                    {{ $post->author }}</p>
                                <p class="card-text">{{ $post->excerpt }}</p>
                                <a href="{{ route('posts.show', $post->slug) }}" class="read-more-btn">read more…</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
