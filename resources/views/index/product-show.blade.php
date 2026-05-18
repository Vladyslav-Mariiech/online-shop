@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container">
        <!-- Хлебные крошки -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Категории</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <!-- Карточка товара -->
        <div class="row mb-5">
            <div class="col-md-6">
                @if($product->image_url && file_exists(public_path('storage/product/' . $product->image_url)))
                    <img src="{{ asset('storage/product/' . $product->image_url) }}"
                         class="card-img-top"
                         alt="{{ $product->name }}"
                         style="height: 200px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-muted">Нет фото</span>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <h1>{{ $product->name }}</h1>

                <div class="mb-3">
                    <span class="badge bg-secondary">{{ $product->category->name }}</span>
                </div>

                <div class="mb-4">
                    <h2 class="text-primary">{{ $product->formatted_price }}</h2>
                </div>

                @if($product->description)
                    <div class="mb-4">
                        <h5>Описание:</h5>
                        <p>{{ $product->description }}</p>
                    </div>
                @endif

                <div class="d-grid gap-2 d-md-flex">
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg me-md-2">
                            Добавить в корзину
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
