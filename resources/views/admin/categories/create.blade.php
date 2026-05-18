@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Добавить категорию</h1>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Название</label>
                <input type="text" name="name" class="form-control" required>

                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Изображение</label>
                <input type="file" name="image" class="form-control">
                <img src="{{ asset('images/no-image.png') }}" alt="Нет изображения" width="100" class="mt-2">
            </div>

            <button type="submit" class="btn btn-success">Сохранить</button>
        </form>
    </div>
@endsection
