@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <div class="panel panel-default">
                    <div class="body-content-homeP">
                        <div class="content-block">
                            <div class="content-img">
                                <img src="https://images.unsplash.com/photo-1597073695717-deaa8dd612c8?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTYzfHxjbG90aGluZ3xlbnwwfHwwfHx8MA%3D%3D" alt="Минимализм и комфорт" />
                            </div>
                            <div class="content-text">
                                <h3>Минимализм и комфорт в одном образе</h3>
                                <p>
                                    Наша новая коллекция — это вещи, которые легко сочетать и приятно носить.
                                    Современные фасоны, натуральные ткани и спокойные оттенки — для тех, кто выбирает стиль и свободу.
                                </p>
                            </div>
                        </div>
                        <div class="content-block">
                            <div class="content-img">
                                <img src="https://plus.unsplash.com/premium_photo-1675186049366-64a655f8f537?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Летняя капсула" />
                            </div>
                            <div class="content-text">
                                <h3>Лёгкость. Цвет. Настроение.</h3>
                                <p>
                                    Лето — время чувствовать себя живой. Яркие платья, лёгкие блузы и идеальные комплекты для отпуска и города.
                                    Найди своё настроение в новой капсульной коллекции.
                                </p>
                            </div>
                        </div>
                        <div class="content-block">
                            <div class="content-img">
                                <img src="https://images.unsplash.com/photo-1509319117193-57bab727e09d?q=80&w=774&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Летняя капсула" />
                            </div>
                            <div class="content-text">
                                <h3>Будь собой каждый день</h3>
                                <p>
                                    Удобная одежда на каждый день — с характером. Худи, джинсы, футболки и аксессуары, которые говорят за тебя. Уличный стиль с ноткой индивидуальности.
                                </p>
                            </div>
                        </div>
                        <div class="content-block">
                            <div class="content-img">
                                <img src="https://images.unsplash.com/photo-1562157873-818bc0726f68?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Летняя капсула" />
                            </div>
                            <div class="content-text">
                                <h3>Мелочи, которые делают образ</h3>
                                <p>
                                    Добавь немного акцента: сумка, серьги, очки, шляпа — и вот ты уже в центре внимания. У нас ты найдёшь аксессуары на каждый случай — от офиса до вечеринки.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/js/script.js"></script>
@endsection
