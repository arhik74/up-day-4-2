@extends('layouts.app')

@section('title', 'Главная — Конференции.РФ')

@section('content')
<div class="text-center py-5">
    <h1>Добро пожаловать на портал Конференции.РФ</h1>
    <p class="lead">Бронирование помещений для проведения Всероссийских конференций</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Регистрация</a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Войти</a>
    @endguest
</div>
@endsection