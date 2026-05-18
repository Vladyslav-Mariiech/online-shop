@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="container">
        <!-- Хлебные крошки -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Категории</a></li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
        <div class="row mb-4">
            <div class="col-12">
                <h1>{{ $category->name }}</h1>
                @if($category->description)
                    <p class="lead">{{ $category->description }}</p>
                @endif
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5>Другие категории:</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($categories as $cat)
                                <a href="{{ route('categories.show', $cat) }}"
                                   class="btn {{ $cat->id == $category->id ? 'btn-primary' : 'btn-outline-primary' }} btn-sm">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                        <div class="card h-100">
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

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>

                                @if($product->description)
                                    <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                                @endif

                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-primary fs-5">{{ $product->formatted_price }}</strong>
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                            Подробнее
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12">
                    {{ $products->links() }}
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h4>В этой категории пока нет товаров</h4>
                        <p>Загляните в другие категории или вернитесь позже.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-primary">
                            Все категории
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
