@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Редактировать категорию</h1>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Название</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>

                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Изображение</label>
                <input type="file" name="image" class="form-control">

                @if($category->image_url)
                    <img src="{{ asset('storage/category/' . $category->image_url) }}" alt="{{ $category->name }}" width="100" class="mt-2">
                @else
                    <img src="{{ asset('images/no-image.png') }}" alt="Нет изображения" width="100" class="mt-2">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Обновить</button>
        </form>
    </div>
@endsection
