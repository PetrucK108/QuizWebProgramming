@extends('Layouts.app')

@section('content')
    <h1 class="mb-4">Categories</h1>

    @if (isset($nim))
        <div class="alert alert-info mb-4">Showing categories based on NIM: <strong>{{ $nim }}</strong></div>
    @endif

    <div class="row g-4">
        @foreach ($categories as $name => $meta)
            <div class="col-md-6">
                <a href="{{ route('posts.index', $meta['slug']) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm" style="border: none; cursor: pointer; transition: box-shadow 0.3s;">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #1b1b18; font-weight: 600;">{{ $name }}</h5>
                            <p class="card-text text-muted">Klik untuk melihat mata kuliah dan materi.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
