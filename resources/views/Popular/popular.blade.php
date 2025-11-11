@extends('Layouts.app')

@section('content')
    <h2 class="mb-4" style="font-weight:700;">Popular</h2>

    @foreach ($popularPosts as $post)
        <div class="card mb-4 shadow-sm border-0" style="background: #f8f9fa;">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 text-center">
                    <img src="{{ $post->image ?? 'https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=400&q=80' }}"
                        alt="{{ $post->title }}" class="img-fluid rounded-start" style="height:120px;object-fit:cover;">
                </div>
                <div class="col-md-9">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1">
                            Apa itu {{ $post->title }}?
                        </h5>
                        <div class="mb-2" style="font-size:0.95rem;color:#888;">
                            {{ \Carbon\Carbon::parse($post->date)->format('d M Y') }} | {{ $post->author }}
                        </div>
                        <p class="card-text mb-2" style="font-size:1rem;">{{ $post->excerpt }}</p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-dark btn-sm px-4">read more…</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center align-items-center mt-4 mb-2" style="font-size:1rem;">
        Page
        @for ($i = 1; $i <= $totalPages; $i++)
            <a href="{{ route('popular', ['page' => $i]) }}"
                class="mx-1 {{ $page == $i ? 'fw-bold text-dark' : 'text-primary' }}"
                style="text-decoration: none;">{{ $i }}</a>
        @endfor
    </div>
@endsection
