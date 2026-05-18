@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Корзина</h1>

        @if(count($cart) > 0)
            <table class="table">
                <thead>
                <tr>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    <tr>
                        <td>
                            @if($item['image'])
                                <img src="{{ asset('storage/product/' . $item['image']) }}" style="height: 50px;">
                            @else
                                <span class="text-muted">Нет фото</span>
                            @endif
                        </td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price'], 2, '.', ' ') }} ₴</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'] * $item['quantity'], 2, '.', ' ') }} ₴</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-end"><strong>Итого:</strong></td>
                    <td><strong>{{ number_format($total, 2, '.', ' ') }} ₴</strong></td>
                    <td></td>
                </tr>
                <a href="{{ route('checkout.create') }}" class="btn btn-success">
                    Оформить заказ
                </a>
                </tbody>
            </table>
        @else
            <p>Ваша корзина пуста</p>
        @endif
    </div>
@endsection
