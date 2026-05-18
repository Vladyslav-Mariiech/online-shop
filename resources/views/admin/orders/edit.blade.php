@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Изменение статуса заказа #{{ $order->id }}</h1>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select name="status" id="status" class="form-select">
                    <option value="waiting" {{ $order->status == 'waiting' ? 'selected' : '' }}>Waiting</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
                    <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Сохранить</button>
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
@endsection
