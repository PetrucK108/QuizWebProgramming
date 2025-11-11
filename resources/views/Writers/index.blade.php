@extends('Layouts.app')

@section('content')
    <h1 class="mb-4">Writers</h1>

    <div class="row g-4">
        @foreach ($writers as $w)
            <div class="col-md-6">
                <a href="{{ route('writers.show', $w['name']) }}" class="text-decoration-none">
                    <div class="card h-100 shadow-sm" style="border: none; cursor: pointer;">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #1b1b18; font-weight: 600;">{{ $w['name'] }}</h5>
                            <p class="card-text text-muted">{{ $w['bio'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
