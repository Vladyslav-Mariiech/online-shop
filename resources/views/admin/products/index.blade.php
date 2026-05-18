@extends('layouts.admin')

@section('content')
    <h1>Список продуктов</h1>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Добавить товар</a>

    @if($products->count())
        <table border="1" cellpadding="10">
            <thead>
            <tr>
                <th>ID</th>
                <th>Photo</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        @if($product->image_url && file_exists(public_path('storage/product/' . $product->image_url)))
                            <img src="{{ asset('storage/product/' . $product->image_url) }}" alt="Нет фото" width="80">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="Нет фото" width="80">
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->category->name ?? 'Без категории' }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}">Редактировать</a> |
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Удалить продукт?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p>Продуктов пока нет.</p>
    @endif
@endsection
