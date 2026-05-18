@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1>Категории товаров</h1>
            </div>
        </div>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('categories.show', $category) }}" class="text-decoration-none">
                                    {{ $category->name }}
                                </a>
                            </h5>

                            @if($category->description)
                                <p class="card-text">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
