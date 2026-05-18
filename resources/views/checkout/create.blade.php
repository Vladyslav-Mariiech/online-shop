@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <div class="container">
        <h1>Оформление заказа</h1>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Имя и фамилия</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Телефон</label>
                <input type="text" name="customer_phone" class="form-control">
            </div>

            <div class="mb-3">
                <label>Адрес</label>
                <textarea name="customer_address" class="form-control"></textarea>
            </div>

            {{-- Корзина --}}
            @foreach ($cart as $productId => $item)
                <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $productId }}">
                <input type="hidden" name="items[{{ $loop->index }}][quantity]" value="{{ $item['quantity'] }}">
            @endforeach

            <button type="submit" class="btn btn-primary">Подтвердить заказ</button>
        </form>

    </div>
@endsection
