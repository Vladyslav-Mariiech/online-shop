@extends('layouts.app')

@section('title', 'Спасибо за заказ')

@section('content')
    <div class="container text-center my-5">
        <h1 class="mb-4">Спасибо за ваш заказ!</h1>
        <p>Мы свяжемся с вами в ближайшее время для подтверждения деталей.</p>

        <a href="{{ url('/') }}" class="btn btn-primary mt-3">
            Вернуться на главную
        </a>
    </div>
@endsection
