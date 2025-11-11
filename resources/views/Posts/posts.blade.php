@extends('Layouts.app')

@section('content')
    <h1 class="mb-4">Posts in {{ ucfirst(str_replace('-', ' ', $category)) }}</h1>

    @if ($posts->isEmpty())
        <div class="alert alert-warning">No posts found for this category.</div>
    @else
        <div>
            @foreach ($posts as $post)
                <div class="card shadow-sm mb-3" style="border: none;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text text-muted">{{ \Carbon\Carbon::parse($post->date)->format('d M Y') }} |
                            {{ $post->author }}</p>
                        <p class="card-text">{{ $post->excerpt }}</p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="read-more-btn">read more…</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
