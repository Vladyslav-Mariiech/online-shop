@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Заказ #{{ $order->id }}</h1>

        <p><strong>Имя:</strong> {{ $order->customer_name }}</p>
        <p><strong>Телефон:</strong> {{ $order->customer_phone }}</p>
        <p><strong>Адрес:</strong> {{ $order->customer_address }}</p>
        <p><strong>Статус:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Сумма заказа:</strong> {{ $order->total_price }} ₴</p>

        <h4>Товары:</h4>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Сумма</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->price_at_order }} ₴</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price_at_order * $item->quantity }} ₴</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">Изменить статус</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Назад</a>
    </div>
@endsection
